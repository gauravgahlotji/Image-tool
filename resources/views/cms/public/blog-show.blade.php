@extends('layouts.app')

@section('content')
<article class="max-w-5xl mx-auto px-6 py-10 space-y-10">
    <header class="space-y-4 border-b border-slate-200 pb-6">
        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
            <a href="{{ route('cms.blog.index') }}" class="hover:text-blue-800">Blog</a>
            @if($post->category)
                <span>/</span>
                <a href="{{ route('cms.blog.index', ['category' => $post->category->slug]) }}" class="hover:text-blue-800">{{ $post->category->name }}</a>
            @endif
            <span>·</span>
            <span>{{ $post->published_at?->format('d M Y') }}</span>
            <span>·</span>
            <span class="font-mono">{{ number_format($post->view_count) }} views</span>
        </div>

        <h1 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-slate-900">{{ $post->title }}</h1>

        @if($post->author)
            <div class="flex items-center gap-3 pt-1">
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $post->author->name }}</p>
                    <p class="text-xs text-slate-500">{{ $post->author->designation ?? 'Exam & Document Specialist' }}</p>
                </div>
            </div>
        @endif
    </header>

    @if($post->featuredMedia)
        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
            <img src="{{ asset('storage/' . $post->featuredMedia->file_path) }}" alt="{{ $post->featuredMedia->alt_text ?: $post->title }}" class="w-full max-h-96 object-cover">
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8 space-y-8">
            @if(!empty($post->table_of_contents))
                <nav class="border border-slate-200 rounded-xl p-5 bg-slate-50 space-y-2">
                    <p class="font-display font-bold text-sm text-slate-900">Table of Contents</p>
                    <ul class="space-y-1.5 text-xs text-blue-800">
                        @foreach($post->table_of_contents as $toc)
                            <li><a href="#{{ $toc['id'] ?? '' }}" class="hover:underline">{{ $toc['title'] ?? '' }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div class="prose prose-slate max-w-none text-sm md:text-base text-slate-700 leading-relaxed space-y-4">
                {!! $post->content_html !!}
            </div>

            @if(!empty($post->faqs))
                <section class="space-y-3 pt-4 border-t border-slate-200">
                    <h2 class="font-display text-xl font-bold text-slate-900">Frequently Asked Questions</h2>
                    <div class="border border-slate-200 rounded-xl divide-y divide-slate-200">
                        @foreach($post->faqs as $faq)
                            <details class="p-4">
                                <summary class="font-semibold text-sm text-slate-900 cursor-pointer">{{ $faq['question'] ?? '' }}</summary>
                                <p class="mt-2 text-xs md:text-sm text-slate-600">{{ $faq['answer'] ?? '' }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif

            @if($post->tags->isNotEmpty())
                <div class="flex flex-wrap gap-2 pt-2">
                    @foreach($post->tags as $tag)
                        <span class="px-2.5 py-1 border border-slate-200 rounded-md text-xs text-slate-600">#{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif

            @if($post->enable_social_sharing)
                @php $shareUrl = urlencode(url('/blog/' . $post->slug)); $shareTitle = urlencode($post->title); @endphp
                <div class="border border-slate-200 rounded-xl p-4 bg-slate-50 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <span class="font-semibold text-slate-800">Share this guide:</span>
                    <div class="flex gap-3">
                        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="text-blue-800 font-semibold hover:underline">WhatsApp</a>
                        <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" class="text-blue-800 font-semibold hover:underline">Telegram</a>
                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" class="text-blue-800 font-semibold hover:underline">X / Twitter</a>
                    </div>
                </div>
            @endif

            @if($post->allow_comments)
                <section class="space-y-6 pt-6 border-t border-slate-200">
                    <h2 class="font-display text-xl font-bold text-slate-900">Reader Questions &amp; Comments ({{ $post->approvedComments->count() }})</h2>

                    <div class="space-y-4">
                        @forelse($post->approvedComments as $comment)
                            <div class="border border-slate-200 rounded-xl p-4 space-y-2">
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <span class="font-semibold text-slate-900">{{ $comment->author_name }}</span>
                                    <span>{{ $comment->created_at?->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-slate-700">{{ $comment->comment_body }}</p>
                                @foreach($comment->replies as $reply)
                                    <div class="ml-5 mt-2 pl-3 border-l border-slate-200 text-xs text-slate-700 space-y-1">
                                        <p class="font-semibold text-slate-900">{{ $reply->author_name }}</p>
                                        <p>{{ $reply->comment_body }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">No approved comments yet.</p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('cms.blog.comments.store', $post) }}" class="border border-slate-200 rounded-xl p-5 bg-slate-50 space-y-3">
                        @csrf
                        <p class="font-display font-bold text-sm text-slate-900">Leave a Comment (Moderated)</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" name="author_name" required placeholder="Your Name" class="border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                            <input type="email" name="author_email" required placeholder="Email (never displayed publicly)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                        </div>
                        <textarea name="comment_body" rows="3" required placeholder="Ask a question about this exam guide..." class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white"></textarea>
                        <button type="submit" class="px-4 py-2 bg-blue-800 text-white rounded-lg text-xs font-semibold hover:bg-blue-900">
                            Submit for Moderation
                        </button>
                    </form>
                </section>
            @endif
        </div>

        <aside class="lg:col-span-4 space-y-6">
            @if($post->linkedExams->isNotEmpty())
                <div class="border border-slate-200 rounded-xl p-5 space-y-3 bg-white">
                    <p class="font-display font-bold text-sm text-slate-900">Linked Examinations</p>
                    <div class="space-y-2">
                        @foreach($post->linkedExams as $exam)
                            <a href="{{ route('exams.show', $exam->slug) }}" class="block p-3 border border-slate-200 rounded-lg hover:border-blue-800 text-xs">
                                <p class="font-semibold text-slate-900">{{ $exam->name }}</p>
                                <p class="text-slate-500 mt-0.5">View official presets &amp; tools &rarr;</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($relatedPosts->isNotEmpty())
                <div class="border border-slate-200 rounded-xl p-5 space-y-3 bg-white">
                    <p class="font-display font-bold text-sm text-slate-900">Related Articles</p>
                    <div class="space-y-3">
                        @foreach($relatedPosts as $rel)
                            <a href="{{ route('cms.blog.show', $rel->slug) }}" class="block border-b border-slate-100 pb-2 last:border-b-0 last:pb-0">
                                <p class="font-semibold text-xs text-slate-900 hover:text-blue-800">{{ $rel->title }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $rel->published_at?->format('d M Y') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
</article>
@endsection
