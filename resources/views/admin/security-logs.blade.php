@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-6">
    <h1 class="font-display text-2xl font-bold text-slate-900">Security & Audit Logs</h1>
    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr><th class="px-4 py-2.5">Event</th><th class="px-4 py-2.5">Description</th><th class="px-4 py-2.5">IP</th><th class="px-4 py-2.5 text-right">Time</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($logs as $log)
                    <tr>
                        <td class="px-4 py-2.5 font-mono">{{ $log->event_type }}</td>
                        <td class="px-4 py-2.5">{{ $log->description }}</td>
                        <td class="px-4 py-2.5 font-mono">{{ $log->ip_address }}</td>
                        <td class="px-4 py-2.5 text-right font-mono">{{ $log->created_at?->toDateTimeString() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
