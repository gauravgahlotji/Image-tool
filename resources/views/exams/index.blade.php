@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12 space-y-8">
    <div>
        <h1 class="font-display text-3xl font-bold text-slate-900">Indian Examination Presets Directory</h1>
        <p class="text-sm text-slate-600 mt-2">Every published preset links directly to an official notification or application instruction.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($exams as $exam)
            <a href="{{ route('exams.show', $exam->slug) }}" class="border border-slate-200 rounded-xl p-5 hover:border-blue-700 block">
                <p class="text-xs text-slate-500">{{ $exam->board->short_name }} · {{ $exam->category->name }}</p>
                <h2 class="font-display text-lg font-bold text-slate-900 mt-1">{{ $exam->name }}</h2>
                <p class="text-xs text-slate-600 mt-2">{{ $exam->summary }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
