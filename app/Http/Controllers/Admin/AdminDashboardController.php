<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdPlacement;
use App\Models\ContentArticle;
use App\Models\Exam;
use App\Models\ExamBoard;
use App\Models\ExamCategory;
use App\Models\ExamPreset;
use App\Models\OfficialSource;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\SupportTicket;
use App\Models\Tool;
use App\Models\User;
use App\Services\Content\EditorialCmsService;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\Preset\PresetEngineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly PresetEngineService $presetEngine,
        private readonly EditorialCmsService $cms,
        private readonly PaymentGatewayManager $payments
    ) {
    }

    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'exams' => Exam::count(),
                'published_presets' => ExamPreset::where('preset_status', 'published')->count(),
                'pending_verification' => ExamPreset::where('preset_status', 'manual_verification_required')->count(),
                'tools_active' => Tool::where('is_active', true)->count(),
                'articles_published' => ContentArticle::where('status', 'published')->count(),
                'open_tickets' => SupportTicket::where('status', 'open')->count(),
                'users_total' => User::count(),
                'payments_captured' => Payment::where('status', 'captured')->count(),
            ],
            'recentLogs' => ActivityLog::with('user')->orderByDesc('created_at')->limit(10)->get(),
        ]);
    }

    public function exams(): View
    {
        return view('admin.exams', [
            'boards' => ExamBoard::orderBy('sort_order')->get(),
            'categories' => ExamCategory::orderBy('sort_order')->get(),
            'exams' => Exam::with(['board', 'category'])->orderByDesc('id')->get(),
        ]);
    }

    public function storeExam(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('exams.manage'), 403);

        $data = $request->validate([
            'exam_board_id' => ['required', 'exists:exam_boards,id'],
            'exam_category_id' => ['required', 'exists:exam_categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'short_name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:120', 'unique:exams,slug'],
            'official_portal_url' => ['nullable', 'url', 'max:255'],
        ]);

        Exam::create($data + ['is_active' => true]);
        return back()->with('status', 'Examination created successfully.');
    }

    public function presets(): View
    {
        return view('admin.presets', [
            'presets' => ExamPreset::with(['exam.board', 'session', 'documentType', 'currentVersion.officialSource'])->orderByDesc('id')->get(),
            'sources' => OfficialSource::orderByDesc('id')->get(),
        ]);
    }

    public function createPresetVersion(ExamPreset $preset, Request $request): RedirectResponse
    {
        $this->authorize('update', $preset);

        $data = $request->validate([
            'official_source_id' => ['nullable', 'exists:official_sources,id'],
            'min_width_px' => ['nullable', 'integer', 'min:10'],
            'max_width_px' => ['nullable', 'integer', 'min:10'],
            'min_height_px' => ['nullable', 'integer', 'min:10'],
            'max_height_px' => ['nullable', 'integer', 'min:10'],
            'min_file_size_kb' => ['nullable', 'integer', 'min:1'],
            'max_file_size_kb' => ['nullable', 'integer', 'min:1'],
            'allowed_formats' => ['required', 'array'],
            'dpi_required' => ['nullable', 'integer', 'min:72', 'max:600'],
            'change_summary' => ['required', 'string', 'max:500'],
        ]);

        $source = isset($data['official_source_id']) ? OfficialSource::find($data['official_source_id']) : null;
        $this->presetEngine->createNewVersion($preset, $data, $source, $request->user(), $data['change_summary'], (string) $request->ip());

        return back()->with('status', 'New preset version saved.');
    }

    public function verifyAndPublishPreset(ExamPreset $preset, Request $request): RedirectResponse
    {
        $this->authorize('publish', $preset);

        $data = $request->validate([
            'verification_notes' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $this->presetEngine->verifyAndPublish($preset, $request->user(), $data['verification_notes'], (string) $request->ip());

        return back()->with('status', "Preset [{$preset->preset_code}] verified and published.");
    }

    public function tools(): View
    {
        return view('admin.tools', [
            'tools' => Tool::with('category')->orderBy('sort_order')->get(),
        ]);
    }

    public function toggleTool(Tool $tool, Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('tools.manage'), 403);
        $tool->update(['is_active' => !$tool->is_active]);
        return back()->with('status', "Tool [{$tool->name}] updated.");
    }

    public function cms(): View
    {
        return view('admin.cms', [
            'articles' => ContentArticle::with('tool')->orderByDesc('updated_at')->get(),
        ]);
    }

    public function publishArticle(ContentArticle $article, Request $request): RedirectResponse
    {
        $this->authorize('publish', $article);
        $data = $request->validate(['review_notes' => ['required', 'string', 'min:5']]);
        $this->cms->approveAndPublish($article, $request->user(), $data['review_notes']);
        return back()->with('status', "Article [{$article->content_uid}] approved and published.");
    }

    public function payments(): View
    {
        return view('admin.payments', [
            'gateways' => PaymentGateway::orderBy('display_priority')->get(),
            'transactions' => Payment::with(['order', 'user'])->orderByDesc('id')->limit(30)->get(),
        ]);
    }

    public function updateGateway(PaymentGateway $gateway, Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('payments.manage'), 403);

        $data = $request->validate([
            'is_enabled' => ['required', 'boolean'],
            'mode' => ['required', 'in:sandbox,live'],
            'display_priority' => ['required', 'integer', 'min:1', 'max:100'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'api_secret' => ['nullable', 'string', 'max:255'],
            'webhook_secret' => ['nullable', 'string', 'max:255'],
        ]);

        $gateway->fill([
            'is_enabled' => $data['is_enabled'],
            'mode' => $data['mode'],
            'display_priority' => $data['display_priority'],
        ]);

        if (!empty($data['api_key']) && !empty($data['api_secret'])) {
            $gateway->setCredentials([
                'api_key' => $data['api_key'],
                'api_secret' => $data['api_secret'],
                'webhook_secret' => $data['webhook_secret'] ?? '',
            ]);
        }

        $gateway->save();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'event_type' => 'payment_gateway_updated',
            'subject_type' => PaymentGateway::class,
            'subject_id' => $gateway->id,
            'description' => "Updated gateway [{$gateway->code}] mode to {$gateway->mode}.",
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('status', "{$gateway->display_name} settings encrypted and saved.");
    }

    public function issueRefund(Payment $payment, Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('payments.manage'), 403);

        $data = $request->validate([
            'amount_paise' => ['required', 'integer', 'min:100', 'max:' . $payment->amount_paise],
            'reason' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $this->payments->refund($payment, (int) $data['amount_paise'], $data['reason'], $request->user());
        return back()->with('status', 'Refund initiated and recorded.');
    }

    public function monetization(): View
    {
        return view('admin.monetization', [
            'adPlacements' => AdPlacement::all(),
        ]);
    }

    public function toggleAdPlacement(AdPlacement $placement, Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('monetization.manage'), 403);
        $placement->update(['is_enabled' => !$placement->is_enabled]);
        return back()->with('status', "Ad placement [{$placement->slot_key}] toggled.");
    }

    public function securityLogs(): View
    {
        return view('admin.security-logs', [
            'logs' => ActivityLog::with('user')->orderByDesc('created_at')->limit(100)->get(),
        ]);
    }
}
