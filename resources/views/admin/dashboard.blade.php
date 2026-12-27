@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-slate-900">ToolNest Admin Console</h1>
            <p class="text-xs text-slate-500 mt-1">Role: {{ auth()->user()->role?->name }} · Modular Monolith Governance</p>
        </div>
        <nav class="flex flex-wrap gap-3 text-xs font-medium">
            <a href="{{ route('admin.exams') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Exams</a>
            <a href="{{ route('admin.presets') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Presets & Verification</a>
            <a href="{{ route('admin.tools') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">25 Tools</a>
            <a href="{{ route('admin.cms') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Tool Guides</a>
            <a href="{{ route('admin.pages.index') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Pages &amp; Builder</a>
            <a href="{{ route('admin.menus.index') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Menus</a>
            <a href="{{ route('admin.design.index') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Design</a>
            <a href="{{ route('admin.blog.index') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Blog CMS</a>
            <a href="{{ route('admin.media.index') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Media Library</a>
            <a href="{{ route('admin.payments') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Payments</a>
            <a href="{{ route('admin.monetization') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Ads & Affiliates</a>
            <a href="{{ route('admin.security.logs') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Security Logs</a>
        </nav>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($stats as $label => $value)
            <div class="border border-slate-200 rounded-xl p-4">
                <span class="text-xs text-slate-500 capitalize">{{ str_replace('_', ' ', $label) }}</span>
                <p class="font-mono text-2xl font-bold text-slate-900 mt-1">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-700">Recent Audit & Security Activity</div>
        <table class="w-full text-left text-xs">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-5 py-2.5">Event</th>
                    <th class="px-5 py-2.5">Description</th>
                    <th class="px-5 py-2.5">Actor</th>
                    <th class="px-5 py-2.5 text-right">Timestamp</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentLogs as $log)
                    <tr>
                        <td class="px-5 py-2.5 font-mono text-slate-700">{{ $log->event_type }}</td>
                        <td class="px-5 py-2.5 text-slate-900">{{ $log->description }}</td>
                        <td class="px-5 py-2.5 text-slate-600">{{ $log->user?->email ?? 'System' }}</td>
                        <td class="px-5 py-2.5 text-right font-mono text-slate-500">{{ $log->created_at?->toDateTimeString() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-slate-500">No audit entries recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
