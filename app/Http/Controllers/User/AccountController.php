<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PaymentOrder;
use App\Models\ProcessingJob;
use App\Models\SupportTicket;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        return view('user.account', [
            'user' => $user,
            'savedExams' => DB::table('user_saved_exams')
                ->join('exams', 'exams.id', '=', 'user_saved_exams.exam_id')
                ->where('user_saved_exams.user_id', $user->id)
                ->select('exams.id', 'exams.name', 'exams.short_name', 'exams.slug')
                ->get(),
            'favorites' => DB::table('user_favorites')
                ->join('tools', 'tools.id', '=', 'user_favorites.tool_id')
                ->where('user_favorites.user_id', $user->id)
                ->select('tools.id', 'tools.name', 'tools.slug')
                ->get(),
            'jobs' => ProcessingJob::with('examPreset')->where('user_id', $user->id)->orderByDesc('id')->limit(20)->get(),
            'orders' => PaymentOrder::with('plan')->where('user_id', $user->id)->orderByDesc('id')->limit(15)->get(),
            'tickets' => SupportTicket::where('user_id', $user->id)->orderByDesc('id')->get(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'consent_save_documents' => ['nullable', 'boolean'],
        ]);

        $request->user()->update([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'consent_save_documents' => (bool) ($data['consent_save_documents'] ?? false),
        ]);

        return back()->with('status', 'Account profile updated.');
    }

    public function saveExam(Request $request): RedirectResponse
    {
        $data = $request->validate(['exam_id' => ['required', 'exists:exams,id']]);
        DB::table('user_saved_exams')->updateOrInsert(
            ['user_id' => $request->user()->id, 'exam_id' => $data['exam_id']],
            ['updated_at' => now(), 'created_at' => now()]
        );
        return back()->with('status', 'Exam saved to your dashboard.');
    }

    public function toggleFavorite(Tool $tool, Request $request): RedirectResponse
    {
        $exists = DB::table('user_favorites')->where('user_id', $request->user()->id)->where('tool_id', $tool->id)->exists();
        if ($exists) {
            DB::table('user_favorites')->where('user_id', $request->user()->id)->where('tool_id', $tool->id)->delete();
        } else {
            DB::table('user_favorites')->insert([
                'user_id' => $request->user()->id,
                'tool_id' => $tool->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        return back()->with('status', 'Favorites updated.');
    }

    public function createTicket(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'category' => ['required', 'in:exam_preset,payment,tool_issue,privacy,general'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        SupportTicket::create([
            'ticket_number' => 'TN-' . strtoupper(Str::random(8)),
            'user_id' => $request->user()->id,
            'email' => $request->user()->email,
            'subject' => $data['subject'],
            'category' => $data['category'],
            'message' => $data['message'],
            'status' => 'open',
        ]);

        return back()->with('status', 'Support ticket submitted.');
    }

    public function requestDeletion(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->update(['deletion_requested_at' => now(), 'is_active' => false]);
        $user->delete();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Your account and stored metadata have been scheduled for deletion.');
    }
}
