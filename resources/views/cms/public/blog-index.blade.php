@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">
    <div class="border-b border-slate-200 pb-6">
        <p class="text-xs text-slate-500">ToolNest India Editorial</p>
        <h1 class="font-display text-3xl font-bold text-slate-900 mt-1">Exam Guides, Notifications &amp; Document Help</h1>
        <p class="text-sm text-slate-600 mt-2">Verified instructions for UPSC, SSC, Railway, Banking, NEET, JEE, and State PSC uploads.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <aside class="lg:col-span-3 border border-slate-200 rounded-xl p-4 space-y-3">
            <p class="text-xs font-bold text-slate-900 uppercase">Categories</p>
            <ul class="space-y-1.5 text-sm">
                <li>
                    <a href="{{ route('cms.blog.index') }}" class="block py-1 {{ request('category') ? 'text-slate-600 hover:text-blue-800' : 'text-blue-800 font-semibold' }}">
                        All Articles
                    </a>
                </li>
                @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('cms.blog.index', ['category' => $cat->slug]) }}" class="block py-1 {{ request('category') === $cat->slug ? 'text-blue-800 font-semibold' : 'text-slate-700 hover:text-blue-800' }}">
                            {{ $cat->name }}
                        </a>
                        @if($cat->subcategories->isNotEmpty())
                            <ul class="pl-3 mt-1 space-y-1 border-l border-slate-200 text-xs">
                                @foreach($cat->subcategories as $sub)
                                    <li>
                                        <a href="{{ route('cms.blog.index', ['category' => $sub->slug]) }}" class="block py-0.5 {{ request('category') === $sub->slug ? 'text-blue-800 font-semibold' : 'text-slate-600 hover:text-blue-800' }}">
                                            {{ $sub->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </aside>

        <div class="lg:col-span-9 space-y-6">
            @if($posts->isEmpty())
                <div class="border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-600">
                    No published blog articles match this category yet.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($posts as $post)
                        <article class="border border-slate-200 rounded-xl overflow-hidden bg-white flex flex-col">
                            @if($post->featuredMedia)
                                <img src="{{ asset('storage/' . $post->featuredMedia->file_path) }}" alt="{{ $post->featuredMedia->alt_text ?: $post->title }}" class="w-full h-44 object-cover bg-slate-50 border-b border-slate-100">
                            @endif
                            <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <p class="text-xs text-slate-500">
                                        {{ $post->category?->name ?? 'Guide' }} · {{ $post->published_at?->format('d M Y') }}
                                    </p>
                                    <h2 class="font-display text-lg font-bold text-slate-900">
                                        <a href="{{ route('cms.blog.show', $post->slug) }}" class="hover:text-blue-800">{{ $post->title }}</a>
                                    </h2>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $post->excerpt }}</p>
                                </div>
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                    <span>By {{ $post->author?->name ?? 'ToolNest Editorial' }}</span>
                                    <a href="{{ route('cms.blog.show', $post->slug) }}" class="font-semibold text-blue-800 hover:underline">Read Guide &rarr;</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $posts->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
