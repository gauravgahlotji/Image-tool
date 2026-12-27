<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AffiliatePlacement;
use App\Models\ContentArticle;
use App\Models\DocumentType;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Plan;
use App\Models\SupportTicket;
use App\Models\Tool;
use App\Services\Affiliate\AffiliateService;
use App\Services\Exam\ExamCatalogService;
use App\Services\SEO\SeoMetaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ExamCatalogService $examCatalog,
        private readonly SeoMetaService $seo,
        private readonly AffiliateService $affiliates
    ) {
    }

    public function index(): View
    {
        $boards = $this->examCatalog->activeBoards();
        $documentTypes = DocumentType::where('is_active', true)->orderBy('sort_order')->get();
        $featuredExams = Exam::with(['board', 'category'])->where('is_active', true)->where('is_featured', true)->limit(6)->get();
        $examCategories = ExamCategory::where('is_active', true)->orderBy('sort_order')->get();
        $priorityTools = Tool::with('category')->where('is_active', true)->orderByDesc('is_exam_priority')->orderBy('sort_order')->limit(8)->get();

        return view('frontend.home', [
            'boards' => $boards,
            'documentTypes' => $documentTypes,
            'featuredExams' => $featuredExams,
            'examCategories' => $examCategories,
            'priorityTools' => $priorityTools,
            'seoMeta' => $this->seo->buildPageMeta(
                'ToolNest India — Indian Exam Photo, Signature & PDF Preparation',
                'Select your exam, upload your photograph, signature, or certificate, and automatically format it to verified official notification limits.',
                url('/')
            ),
        ]);
    }

    public function guide(string $slug): View
    {
        $article = ContentArticle::with(['sources', 'tool'])->where('slug', $slug)->where('status', 'published')->firstOrFail();

        return view('frontend.guide', [
            'article' => $article,
            'seoMeta' => $this->seo->buildPageMeta(
                $article->meta_title ?: $article->title,
                $article->meta_description ?: Str::limit($article->introduction, 155),
                $article->canonical_url ?: url('/guides/' . $article->slug),
                'article',
                $article->schema_json_ld ?? []
            ),
        ]);
    }

    public function legal(string $slug): View
    {
        $article = ContentArticle::where('slug', $slug)->where('article_type', 'legal_page')->firstOrFail();
        return view('frontend.legal', [
            'article' => $article,
            'seoMeta' => $this->seo->buildPageMeta($article->title . ' | ToolNest India', $article->meta_description ?: $article->title, url('/' . $slug)),
        ]);
    }

    public function pricing(): View
    {
        $plans = Plan::where('is_active', true)->orderBy('price_paise')->get();
        return view('frontend.pricing', [
            'plans' => $plans,
            'seoMeta' => $this->seo->buildPageMeta('Plans & Pricing | ToolNest India', 'Affordable Student Pass and Aspirant Pro memberships.', url('/pricing')),
        ]);
    }

    public function submitSupportTicket(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:200'],
            'category' => ['required', 'in:exam_preset,payment,tool_issue,privacy,general'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        SupportTicket::create([
            'ticket_number' => 'TN-' . strtoupper(Str::random(8)),
            'user_id' => $request->user()?->id,
            'email' => $data['email'],
            'subject' => $data['subject'],
            'category' => $data['category'],
            'message' => $data['message'],
            'status' => 'open',
        ]);

        return back()->with('status', 'Your support ticket has been logged. Our verification team will respond shortly.');
    }

    public function sitemap(): Response
    {
        $xml = $this->seo->generateSitemapXml(config('app.url'));
        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function affiliateRedirect(AffiliatePlacement $placement, Request $request): RedirectResponse
    {
        $targetUrl = $this->affiliates->recordClick($placement, $request);
        return redirect()->away($targetUrl);
    }
}
