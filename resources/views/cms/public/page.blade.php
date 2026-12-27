@extends('layouts.app')

@section('content')
@inject('adSafety', 'App\Services\Ad\AdSafetyService')
@php
    $toolsListing = $toolsListing ?? collect();
    $examsListing = $examsListing ?? collect();
    $blogsListing = $blogsListing ?? collect();
@endphp

@if(!empty($isPreview))
    <div class="bg-amber-50 border-b border-amber-200 px-6 py-2.5 text-xs text-amber-900">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <span><strong>Builder Preview Mode</strong> — Status: {{ ucfirst($page->status) }} · Visibility: {{ ucfirst($page->visibility) }}</span>
            <a href="{{ route('admin.pages.builder', $page) }}" class="font-semibold underline">Return to Page Builder</a>
        </div>
    </div>
@endif

<div class="max-w-6xl mx-auto px-6 py-10 space-y-10">
    @if($page->parent)
        <nav class="text-xs text-slate-500 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-blue-800">Home</a>
            <span>/</span>
            <a href="{{ route('cms.page.show', $page->parent->slug) }}" class="hover:text-blue-800">{{ $page->parent->title }}</a>
            <span>/</span>
            <span class="text-slate-900 font-medium">{{ $page->title }}</span>
        </nav>
    @endif

    @if($page->featuredMedia)
        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
            <img src="{{ asset('storage/' . $page->featuredMedia->file_path) }}" alt="{{ $page->featuredMedia->alt_text ?: $page->title }}" class="w-full max-h-80 object-cover">
        </div>
    @endif

    @forelse($page->sections as $section)
        @php
            $d = is_array($section->block_data) ? $section->block_data : [];
            $resp = is_array($section->responsive_config) ? $section->responsive_config : [];
            $visClass = '';
            if (!empty($resp['hide_mobile'])) {
                $visClass .= ' hidden md:block';
            }
            if (!empty($resp['hide_desktop'])) {
                $visClass .= ' block md:hidden';
            }
        @endphp

        <section class="{{ trim($visClass) }}">
            @switch($section->block_type)
                @case('hero')
                    <div class="border border-slate-200 rounded-xl p-8 md:p-10 bg-slate-50 space-y-4">
                        <h1 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-slate-900">{{ $d['heading'] ?? $page->title }}</h1>
                        @if(!empty($d['subheading']))
                            <p class="text-sm md:text-base text-slate-600 max-w-2xl leading-relaxed">{{ $d['subheading'] }}</p>
                        @endif
                        @if(!empty($d['cta_label']) && !empty($d['cta_url']))
                            <div class="pt-2">
                                <a href="{{ $d['cta_url'] }}" class="inline-block px-5 py-2.5 bg-blue-800 text-white text-sm font-semibold rounded-lg hover:bg-blue-900">
                                    {{ $d['cta_label'] }}
                                </a>
                            </div>
                        @endif
                    </div>
                    @break

                @case('heading')
                    @php
                        $lvl = in_array($d['level'] ?? 'h2', ['h1', 'h2', 'h3', 'h4'], true) ? $d['level'] : 'h2';
                        $align = match($d['align'] ?? 'left') { 'center' => 'text-center', 'right' => 'text-right', default => 'text-left' };
                        $size = match($lvl) { 'h1' => 'text-3xl', 'h2' => 'text-2xl', 'h3' => 'text-xl', default => 'text-lg' };
                    @endphp
                    <{{ $lvl }} class="font-display font-bold text-slate-900 {{ $size }} {{ $align }}">{{ $d['text'] ?? '' }}</{{ $lvl }}>
                    @break

                @case('text')
                    <div class="prose prose-slate max-w-none text-sm md:text-base text-slate-700 leading-relaxed space-y-3">
                        {!! $d['html'] ?? '' !!}
                    </div>
                    @break

                @case('image')
                    <figure class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                        @if(!empty($d['src']))
                            <img src="{{ $d['src'] }}" alt="{{ $d['alt'] ?? '' }}" class="w-full max-h-96 object-contain bg-slate-50">
                        @endif
                        @if(!empty($d['caption']))
                            <figcaption class="px-4 py-2.5 text-xs text-slate-600 border-t border-slate-100">{{ $d['caption'] }}</figcaption>
                        @endif
                    </figure>
                    @break

                @case('button')
                    @php
                        $btnVariant = match($d['variant'] ?? 'primary') {
                            'secondary' => 'bg-violet-700 text-white hover:bg-violet-800',
                            'outline' => 'border border-slate-300 text-slate-800 hover:border-blue-800',
                            default => 'bg-blue-800 text-white hover:bg-blue-900',
                        };
                    @endphp
                    <div>
                        <a href="{{ $d['url'] ?? '/' }}" @if(!empty($d['new_tab'])) target="_blank" rel="noopener noreferrer" @endif class="inline-block px-5 py-2.5 rounded-lg text-sm font-semibold {{ $btnVariant }}">
                            {{ $d['label'] ?? 'Continue' }}
                        </a>
                    </div>
                    @break

                @case('cards')
                    @php
                        $cols = (int) ($d['columns'] ?? 3);
                        $gridClass = match($cols) { 1 => 'grid-cols-1', 2 => 'md:grid-cols-2', 4 => 'md:grid-cols-4', default => 'md:grid-cols-3' };
                    @endphp
                    <div class="grid grid-cols-1 {{ $gridClass }} gap-4">
                        @foreach(($d['items'] ?? []) as $card)
                            <div class="border border-slate-200 rounded-xl p-5 bg-white space-y-2">
                                <h3 class="font-display font-bold text-base text-slate-900">{{ $card['title'] ?? '' }}</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $card['body'] ?? '' }}</p>
                                @if(!empty($card['url']))
                                    <a href="{{ $card['url'] }}" class="inline-block text-xs font-semibold text-blue-800 hover:underline">Open &rarr;</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @break

                @case('tool_listing')
                    @php
                        $toolFilterSlug = $d['category_slug'] ?? '';
                        $toolLimit = (int) ($d['limit'] ?? 8);
                        $filteredTools = $toolsListing
                            ->when($toolFilterSlug !== '', fn ($c) => $c->filter(fn ($t) => ($t->category?->slug ?? '') === $toolFilterSlug))
                            ->take($toolLimit);
                    @endphp
                    <div class="space-y-3">
                        <h2 class="font-display text-xl font-bold text-slate-900">Document &amp; Utility Tools</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($filteredTools as $tool)
                                <a href="{{ route('tools.show', $tool->slug) }}" class="border border-slate-200 rounded-xl p-4 hover:border-blue-800 bg-white block">
                                    <p class="text-xs text-slate-500">{{ $tool->category?->name ?? 'Tool' }}</p>
                                    <p class="font-display font-bold text-sm text-slate-900 mt-1">{{ $tool->name }}</p>
                                    <p class="text-xs text-slate-600 mt-1">{{ $tool->short_description }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @break

                @case('exam_listing')
                    @php
                        $examFilterSlug = $d['category_slug'] ?? '';
                        $examLimit = (int) ($d['limit'] ?? 6);
                        $filteredExams = $examsListing
                            ->when($examFilterSlug !== '', fn ($c) => $c->filter(fn ($e) => ($e->category?->slug ?? '') === $examFilterSlug))
                            ->take($examLimit);
                    @endphp
                    <div class="space-y-3">
                        <h2 class="font-display text-xl font-bold text-slate-900">Indian Examination Presets</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($filteredExams as $exam)
                                <a href="{{ route('exams.show', $exam->slug) }}" class="border border-slate-200 rounded-xl p-4 hover:border-blue-800 bg-white block">
                                    <p class="text-xs text-slate-500">{{ $exam->board?->name }} · {{ $exam->category?->name }}</p>
                                    <p class="font-display font-bold text-sm text-slate-900 mt-1">{{ $exam->name }}</p>
                                    <p class="text-xs text-slate-600 mt-1">{{ $exam->summary }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @break

                @case('blog_listing')
                    @php
                        $blogFilterSlug = $d['category_slug'] ?? '';
                        $blogLimit = (int) ($d['limit'] ?? 4);
                        $filteredBlogs = $blogsListing
                            ->when($blogFilterSlug !== '', fn ($c) => $c->filter(fn ($b) => ($b->category?->slug ?? '') === $blogFilterSlug))
                            ->take($blogLimit);
                    @endphp
                    <div class="space-y-3">
                        <h2 class="font-display text-xl font-bold text-slate-900">Latest Exam Guides &amp; Articles</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($filteredBlogs as $post)
                                <a href="{{ route('cms.blog.show', $post->slug) }}" class="border border-slate-200 rounded-xl p-5 hover:border-blue-800 bg-white block">
                                    <p class="text-xs text-slate-500">{{ $post->category?->name }} · {{ $post->author?->name }}</p>
                                    <p class="font-display font-bold text-base text-slate-900 mt-1">{{ $post->title }}</p>
                                    <p class="text-xs text-slate-600 mt-1.5">{{ $post->excerpt }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @break

                @case('faq')
                    <div class="border border-slate-200 rounded-xl divide-y divide-slate-200 bg-white">
                        @foreach(($d['items'] ?? []) as $faq)
                            <details class="p-4 group">
                                <summary class="font-display font-semibold text-sm text-slate-900 cursor-pointer">{{ $faq['question'] ?? '' }}</summary>
                                <div class="mt-2 text-xs md:text-sm text-slate-600 leading-relaxed">{!! $faq['answer'] ?? '' !!}</div>
                            </details>
                        @endforeach
                    </div>
                    @break

                @case('tables')
                    <div class="overflow-x-auto border border-slate-200 rounded-xl bg-white">
                        <table class="w-full text-left text-xs md:text-sm">
                            @if(!empty($d['headers']))
                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr>
                                        @foreach($d['headers'] as $th)
                                            <th class="px-4 py-3 font-semibold text-slate-900">{{ $th }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                            @endif
                            <tbody class="divide-y divide-slate-100">
                                @foreach(($d['rows'] ?? []) as $row)
                                    <tr>
                                        @foreach($row as $cell)
                                            <td class="px-4 py-3 text-slate-700">{{ $cell }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @break

                @case('advertisement')
                    @php
                        $adSlot = $adSafety->getEnabledSlot((string) ($d['slot_key'] ?? 'tool_editorial_mid'), (string) ($d['context'] ?? 'cms_page_editorial'));
                    @endphp
                    @if($adSlot)
                        <div class="border border-slate-200 rounded-xl p-4 bg-slate-50 text-center text-xs text-slate-500">
                            <p class="uppercase tracking-wider text-[10px] mb-2">Advertisement</p>
                            {!! $adSlot->render_snippet !!}
                        </div>
                    @endif
                    @break

                @case('custom_html')
                    <div class="cms-custom-html">
                        {!! $d['html'] ?? '' !!}
                    </div>
                    @break
            @endswitch
        </section>
    @empty
        <div class="border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-600">
            <h1 class="font-display text-2xl font-bold text-slate-900 mb-2">{{ $page->title }}</h1>
            <p>This page has no visible sections yet. Add blocks in the Visual Page Builder.</p>
        </div>
    @endforelse
</div>
@endsection
