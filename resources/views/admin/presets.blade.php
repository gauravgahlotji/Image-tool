@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-6">
    <h1 class="font-display text-2xl font-bold text-slate-900">Exam Preset Engine & Verification Queue</h1>
    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-4 py-2.5">Code</th>
                    <th class="px-4 py-2.5">Preset</th>
                    <th class="px-4 py-2.5">Version</th>
                    <th class="px-4 py-2.5">Status</th>
                    <th class="px-4 py-2.5">Official Source</th>
                    <th class="px-4 py-2.5 text-right">Verify</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($presets as $preset)
                    <tr>
                        <td class="px-4 py-2.5 font-mono">{{ $preset->preset_code }}</td>
                        <td class="px-4 py-2.5 font-semibold">{{ $preset->title }}</td>
                        <td class="px-4 py-2.5 font-mono">v{{ $preset->current_version_number }}</td>
                        <td class="px-4 py-2.5">{{ $preset->preset_status }}</td>
                        <td class="px-4 py-2.5">{{ $preset->currentVersion?->officialSource?->title ?? 'Missing Source' }}</td>
                        <td class="px-4 py-2.5 text-right">
                            @if($preset->preset_status !== 'published' && $preset->currentVersion?->official_source_id)
                                <form method="POST" action="{{ route('admin.presets.verify', $preset) }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="verification_notes" value="Verified against official notification source.">
                                    <button type="submit" class="px-3 py-1 bg-blue-800 text-white rounded text-xs">Verify & Publish</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
