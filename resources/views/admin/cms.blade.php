@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-6">
    <h1 class="font-display text-2xl font-bold text-slate-900">Editorial CMS & Similarity Governance</h1>
    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr><th class="px-4 py-2.5">Content ID</th><th class="px-4 py-2.5">Title</th><th class="px-4 py-2.5">Words</th><th class="px-4 py-2.5">Similarity</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($articles as $art)
                    <tr>
                        <td class="px-4 py-2.5 font-mono">{{ $art->content_uid }}</td>
                        <td class="px-4 py-2.5 font-semibold">{{ $art->title }}</td>
                        <td class="px-4 py-2.5 font-mono">{{ $art->word_count }}</td>
                        <td class="px-4 py-2.5 font-mono">{{ $art->similarity_score }}%</td>
                        <td class="px-4 py-2.5">{{ $art->status }}</td>
                        <td class="px-4 py-2.5 text-right">
                            @if($art->status !== 'published')
                                <form method="POST" action="{{ route('admin.cms.publish', $art) }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="review_notes" value="Human editorial check complete.">
                                    <button type="submit" class="px-3 py-1 bg-blue-800 text-white rounded">Approve & Publish</button>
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
