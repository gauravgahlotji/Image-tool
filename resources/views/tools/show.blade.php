@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10 space-y-10">
    <div>
        <p class="text-xs text-slate-500">{{ $tool->category->name }} · {{ $tool->module_name }}</p>
        <h1 class="font-display text-3xl font-bold text-slate-900 mt-1">{{ $tool->name }}</h1>
        <p class="text-sm text-slate-600 mt-2">{{ $tool->short_description }}</p>
    </div>

    <div class="border border-slate-200 rounded-xl p-6 bg-white" x-data="{ output: null, loading: false, payload: '' }">
        <form @submit.prevent="
            loading = true;
            const fd = new FormData($el);
            fetch('{{ route('tools.run', $tool->slug) }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: fd
            }).then(r => r.json()).then(d => { output = d; loading = false; });
        " class="space-y-4">
            @if(in_array($tool->category->slug, ['image', 'pdf']))
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1.5">Upload File (Private Temporary Storage · Auto-deleted in 45 mins)</label>
                    <input type="file" name="{{ in_array($tool->slug, ['pdf-merger', 'image-to-pdf']) ? 'files[]' : 'file' }}" {{ in_array($tool->slug, ['pdf-merger', 'image-to-pdf']) ? 'multiple' : '' }} class="text-sm" required>
                </div>
            @else
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1.5">Input Text / Payload</label>
                    <textarea name="content" rows="6" class="w-full border border-slate-300 rounded-lg p-3 text-sm font-mono" placeholder="Paste text, JSON, HTML, or URLs..."></textarea>
                </div>
            @endif
            <button type="submit" :disabled="loading" class="px-5 py-2.5 bg-blue-800 text-white text-sm font-semibold rounded-lg hover:bg-blue-900">
                <span x-text="loading ? 'Running...' : 'Run {{ $tool->name }}'"></span>
            </button>
        </form>

        <template x-if="output">
            <div class="mt-6 border-t border-slate-200 pt-4 space-y-3">
                <pre class="bg-slate-50 border border-slate-200 rounded-lg p-4 text-xs font-mono overflow-x-auto" x-text="JSON.stringify(output, null, 2)"></pre>
                <template x-if="output.download_url">
                    <a :href="output.download_url" class="inline-block px-4 py-2 bg-violet-700 text-white text-xs font-semibold rounded-lg">Download Result</a>
                </template>
            </div>
        </template>
    </div>

    @if($guide)
        <article class="border-t border-slate-200 pt-8 space-y-6 text-slate-700 leading-relaxed max-w-3xl">
            <div class="text-xs text-slate-500">
                Guide ID: <span class="font-mono">{{ $guide->content_uid }}</span> ·
                Last Verified: <span class="font-mono">{{ $guide->last_verified_date?->toDateString() }}</span>
            </div>
            <h2 class="font-display text-2xl font-bold text-slate-900">{{ $guide->title }}</h2>
            <p>{{ $guide->introduction }}</p>
            <div><h3 class="font-display font-bold text-slate-900 mb-1">Purpose & Benefits</h3><p>{{ $guide->purpose_benefits }}</p></div>
            <div><h3 class="font-display font-bold text-slate-900 mb-1">Indian Examination Use Cases</h3><p>{{ $guide->indian_exam_use_cases }}</p></div>
            <div><h3 class="font-display font-bold text-slate-900 mb-1">Step-by-Step Guide</h3><p>{{ $guide->step_by_step_guide }}</p></div>
            <div><h3 class="font-display font-bold text-slate-900 mb-1">Common Mistakes & Troubleshooting</h3><p>{{ $guide->common_mistakes }} {{ $guide->troubleshooting }}</p></div>
            <div><h3 class="font-display font-bold text-slate-900 mb-1">Privacy & File Retention</h3><p>{{ $guide->privacy_information }}</p></div>
        </article>
    @endif
</div>
@endsection
