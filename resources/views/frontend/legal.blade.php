@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12 space-y-6">
    <div class="text-xs text-slate-500 font-mono">{{ $article->content_uid }} · Verified {{ $article->last_verified_date?->toDateString() }}</div>
    <h1 class="font-display text-3xl font-bold text-slate-900">{{ $article->title }}</h1>
    <p class="text-base text-slate-700 leading-relaxed">{{ $article->introduction }}</p>
    <p class="text-base text-slate-700 leading-relaxed">{{ $article->privacy_information }}</p>
</div>
@endsection
