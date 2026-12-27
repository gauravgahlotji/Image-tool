@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">
    <h1 class="font-display text-2xl font-bold text-slate-900">Blog CMS &amp; Comment Moderation</h1>

    <form method="POST" action="{{ route('admin.blog.posts.store') }}" class="border border-slate-200 rounded-xl p-5 space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="title" placeholder="Blog Post Title" class="border border-slate-300 rounded-lg px-3 py-2 text-xs" required>
            <select name="blog_category_id" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
                @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->parent ? $cat->parent->name . ' → ' : '' }}{{ $cat->name }}</option>@endforeach
            </select>
            <select name="blog_author_id" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
                @foreach($authors as $au)<option value="{{ $au->id }}">{{ $au->display_name }}</option>@endforeach
            </select>
        </div>
        <textarea name="content_html" rows="5" placeholder="Rich HTML / Headings (auto-generates Table of Contents)..." class="w-full border border-slate-300 rounded-lg p-3 text-xs font-mono" required></textarea>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <select name="exam_ids[]" multiple class="border border-slate-300 rounded-lg p-2 text-xs">
                @foreach($exams as $ex)<option value="{{ $ex->id }}">Link Exam: {{ $ex->short_name }}</option>@endforeach
            </select>
            <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="scheduled">Scheduled</option>
            </select>
            <button type="submit" class="bg-blue-800 text-white text-xs font-semibold rounded-lg py-2">Publish / Save Post</button>
        </div>
    </form>

    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 text-xs font-semibold">Pending Comments Moderation ({{ $pendingComments->count() }})</div>
        <div class="divide-y divide-slate-100 text-xs p-4 space-y-3">
            @forelse($pendingComments as $cmt)
                <div class="flex items-center justify-between pt-2">
                    <div>
                        <p><strong>{{ $cmt->author_name }}</strong> on <em>{{ $cmt->post->title }}</em></p>
                        <p class="text-slate-600">{{ $cmt->comment_body }}</p>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('admin.blog.comments.moderate', $cmt) }}">@csrf<input type="hidden" name="decision" value="approved"><button class="text-emerald-700 font-semibold">Approve</button></form>
                        <form method="POST" action="{{ route('admin.blog.comments.moderate', $cmt) }}">@csrf<input type="hidden" name="decision" value="spam"><button class="text-red-700">Spam</button></form>
                    </div>
                </div>
            @empty
                <p class="text-slate-500">No comments awaiting moderation.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
