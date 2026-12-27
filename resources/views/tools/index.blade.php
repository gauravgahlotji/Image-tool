@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12 space-y-8">
    <div>
        <h1 class="font-display text-3xl font-bold text-slate-900">All 25 Indian Exam & Utility Tools</h1>
        <p class="text-sm text-slate-600 mt-2">Indian exam photo, signature, and PDF tools are prioritized first. No login required for core utilities.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($tools as $tool)
            <a href="{{ route('tools.show', $tool->slug) }}" class="border border-slate-200 rounded-xl p-5 hover:border-blue-700 transition-colors block">
                <p class="text-xs text-slate-500">{{ $tool->category->name }}</p>
                <h2 class="font-display text-base font-bold text-slate-900 mt-1">{{ $tool->name }}</h2>
                <p class="text-xs text-slate-600 mt-2">{{ $tool->short_description }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
