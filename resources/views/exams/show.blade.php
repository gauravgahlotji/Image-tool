@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12 space-y-10">
    <div>
        <p class="text-xs text-slate-500">{{ $exam->board->name }} · {{ $exam->category->name }}</p>
        <h1 class="font-display text-3xl font-bold text-slate-900 mt-1">{{ $exam->name }}</h1>
        <p class="text-sm text-slate-600 mt-2">{{ $exam->summary }}</p>
    </div>

    <div class="space-y-4">
        <h2 class="font-display text-xl font-bold text-slate-900">Document Requirements &amp; Application Instructions</h2>
        @foreach($exam->sessions as $session)
            <div class="border border-slate-200 rounded-xl p-6 space-y-4">
                <h3 class="font-display text-lg font-bold text-slate-900">{{ $session->label }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($session->presets as $preset)
                        <div class="border border-slate-200 rounded-lg p-4 space-y-1">
                            <p class="text-xs font-mono text-slate-500">{{ $preset->preset_code }} · {{ $preset->preset_status }}</p>
                            <p class="font-semibold text-slate-900">{{ $preset->title }}</p>
                            <p class="text-xs text-slate-600">Mode: {{ str_replace('_', ' ', $preset->processing_mode) }}</p>
                            @if($preset->currentVersion?->rule?->background_instructions)
                                <p class="text-xs text-slate-700 pt-1">{{ $preset->currentVersion->rule->background_instructions }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    @if($exam->officialSources->isNotEmpty())
        <div class="space-y-3">
            <h2 class="font-display text-xl font-bold text-slate-900">Official Notifications &amp; Sources</h2>
            <div class="border border-slate-200 rounded-xl divide-y divide-slate-100">
                @foreach($exam->officialSources as $src)
                    <div class="p-4 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $src->title }}</p>
                            <p class="text-xs text-slate-500 font-mono">{{ $src->reference_number }} · {{ $src->published_date?->toDateString() }}</p>
                        </div>
                        <a href="{{ $src->official_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-blue-800 hover:underline">Official Link</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($examTools->isNotEmpty())
        <div class="space-y-3">
            <h2 class="font-display text-xl font-bold text-slate-900">Recommended Document Preparation Tools</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($examTools as $tool)
                    <a href="{{ route('tools.show', $tool->slug) }}" class="border border-slate-200 rounded-xl p-4 hover:border-blue-800 block">
                        <p class="font-display font-bold text-sm text-slate-900">{{ $tool->name }}</p>
                        <p class="text-xs text-slate-600 mt-1">{{ $tool->short_description }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if($linkedPages->isNotEmpty() || $linkedPosts->isNotEmpty())
        <div class="space-y-3">
            <h2 class="font-display text-xl font-bold text-slate-900">Guides, FAQs &amp; Related Articles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($linkedPages as $pg)
                    <a href="{{ route('cms.page.show', $pg->slug) }}" class="border border-slate-200 rounded-xl p-4 hover:border-blue-800 block">
                        <p class="text-xs text-slate-500">Instruction Page</p>
                        <p class="font-display font-bold text-sm text-slate-900 mt-1">{{ $pg->title }}</p>
                    </a>
                @endforeach
                @foreach($linkedPosts as $post)
                    <a href="{{ route('cms.blog.show', $post->slug) }}" class="border border-slate-200 rounded-xl p-4 hover:border-blue-800 block">
                        <p class="text-xs text-slate-500">Exam Guide Article</p>
                        <p class="font-display font-bold text-sm text-slate-900 mt-1">{{ $post->title }}</p>
                        <p class="text-xs text-slate-600 mt-1">{{ $post->excerpt }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
