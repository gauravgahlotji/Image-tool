@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10 space-y-8">
    <div>
        <h1 class="font-display text-2xl font-bold text-slate-900">Candidate Account Dashboard</h1>
        <p class="text-xs text-slate-500 mt-1">{{ $user->name }} · {{ $user->email }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <form method="POST" action="{{ route('account.profile.update') }}" class="border border-slate-200 rounded-xl p-5 space-y-4">
            @csrf
            <h2 class="font-display font-bold text-slate-900">Profile & Document Retention Consent</h2>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ $user->name }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" required>
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Phone (Optional)</label>
                <input type="text" name="phone" value="{{ $user->phone }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <label class="flex items-start gap-2 text-xs text-slate-700">
                <input type="checkbox" name="consent_save_documents" value="1" @checked($user->consent_save_documents) class="mt-0.5">
                <span>Explicitly opt-in to retain processed history metadata (uploads are never kept permanently without consent).</span>
            </label>
            <button type="submit" class="px-4 py-2 bg-blue-800 text-white text-xs font-semibold rounded-lg">Save Preferences</button>
        </form>

        <div class="border border-slate-200 rounded-xl p-5 space-y-3">
            <h2 class="font-display font-bold text-slate-900">Saved Exams & Favorite Tools</h2>
            <p class="text-xs text-slate-500">Saved Exams: {{ $savedExams->count() }} · Favorite Tools: {{ $favorites->count() }}</p>
            <div class="space-y-1 text-sm">
                @foreach($savedExams as $se)
                    <a href="{{ route('exams.show', $se->slug) }}" class="block text-blue-800 hover:underline">{{ $se->name }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="border border-slate-200 rounded-xl p-5">
        <h2 class="font-display font-bold text-slate-900 mb-3">Recent Processing Jobs</h2>
        <div class="space-y-2 text-xs">
            @forelse($jobs as $job)
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="font-mono">{{ $job->job_uuid }}</span>
                    <span>{{ $job->examPreset?->title ?? 'Utility Tool' }}</span>
                    <span class="font-mono">{{ $job->status }}</span>
                </div>
            @empty
                <p class="text-slate-500">No recent processing jobs.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
