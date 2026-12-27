@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10 space-y-6">
    <h1 class="font-display text-2xl font-bold text-slate-900">AdSense Safe Placements & Affiliate Governance</h1>
    <p class="text-xs text-slate-600">Ads are strictly blocked inside upload/processing controls, download button zones, error pages, empty search results, and private user documents.</p>
    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr><th class="px-4 py-2.5">Slot Key</th><th class="px-4 py-2.5">Zone</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5 text-right">Toggle</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($adPlacements as $slot)
                    <tr>
                        <td class="px-4 py-2.5 font-mono">{{ $slot->slot_key }}</td>
                        <td class="px-4 py-2.5">{{ $slot->page_zone }}</td>
                        <td class="px-4 py-2.5">{{ $slot->is_enabled ? 'Enabled' : 'Paused' }}</td>
                        <td class="px-4 py-2.5 text-right">
                            <form method="POST" action="{{ route('admin.ads.toggle', $slot) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-blue-800 hover:underline">{{ $slot->is_enabled ? 'Disable' : 'Enable' }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
