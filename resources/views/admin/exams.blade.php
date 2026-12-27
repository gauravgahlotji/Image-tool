@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">
    <h1 class="font-display text-2xl font-bold text-slate-900">Manage Exam Boards & Examinations</h1>
    <form method="POST" action="{{ route('admin.exams.store') }}" class="border border-slate-200 rounded-xl p-5 grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf
        <select name="exam_board_id" class="border border-slate-300 rounded-lg px-3 py-2 text-xs" required>
            @foreach($boards as $board)<option value="{{ $board->id }}">{{ $board->short_name }}</option>@endforeach
        </select>
        <select name="exam_category_id" class="border border-slate-300 rounded-lg px-3 py-2 text-xs" required>
            @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
        </select>
        <input type="text" name="name" placeholder="Full Exam Name" class="border border-slate-300 rounded-lg px-3 py-2 text-xs" required>
        <input type="text" name="short_name" placeholder="Short Name (e.g. RRB NTPC)" class="border border-slate-300 rounded-lg px-3 py-2 text-xs" required>
        <input type="text" name="slug" placeholder="url-slug" class="border border-slate-300 rounded-lg px-3 py-2 text-xs" required>
        <button type="submit" class="bg-blue-800 text-white text-xs font-semibold rounded-lg py-2">Add Examination</button>
    </form>

    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr><th class="px-4 py-2.5">Board</th><th class="px-4 py-2.5">Category</th><th class="px-4 py-2.5">Exam</th><th class="px-4 py-2.5">Slug</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($exams as $ex)
                    <tr>
                        <td class="px-4 py-2.5 font-mono">{{ $ex->board->short_name }}</td>
                        <td class="px-4 py-2.5">{{ $ex->category->name }}</td>
                        <td class="px-4 py-2.5 font-semibold">{{ $ex->name }}</td>
                        <td class="px-4 py-2.5 font-mono text-slate-500">{{ $ex->slug }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
