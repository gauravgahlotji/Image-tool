@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-slate-900">Dynamic Pages Management</h1>
            <p class="text-xs text-slate-500 mt-1">Create, duplicate, preview, schedule, and order pages. Pages are never auto-added to menus.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.pages.store') }}" class="border border-slate-200 rounded-xl p-5 grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf
        <input type="text" name="title" placeholder="Page Title" class="border border-slate-300 rounded-lg px-3 py-2 text-xs" required>
        <input type="text" name="slug" placeholder="custom-slug (optional)" class="border border-slate-300 rounded-lg px-3 py-2 text-xs font-mono">
        <select name="page_template_id" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
            @foreach($templates as $tpl)<option value="{{ $tpl->id }}">{{ $tpl->name }}</option>@endforeach
        </select>
        <select name="parent_id" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
            <option value="">No Parent (Top-Level Page)</option>
            @foreach($pages as $p)<option value="{{ $p->id }}">Child of: {{ $p->title }}</option>@endforeach
        </select>
        <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="scheduled">Scheduled</option>
        </select>
        <select name="visibility" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
            <option value="public">Public</option>
            <option value="authenticated">Authenticated Only</option>
            <option value="pro_only">Pro Members Only</option>
            <option value="hidden">Hidden</option>
        </select>
        <input type="text" name="meta_title" placeholder="SEO Meta Title" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
        <input type="text" name="meta_description" placeholder="SEO Meta Description" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
        <button type="submit" class="bg-blue-800 text-white text-xs font-semibold rounded-lg py-2 hover:bg-blue-900">Create Page &amp; Open Builder</button>
    </form>

    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr><th class="px-4 py-2.5">Title</th><th class="px-4 py-2.5">Slug</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5">Template</th><th class="px-4 py-2.5 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($pages as $pg)
                    <tr>
                        <td class="px-4 py-2.5 font-semibold">{{ $pg->parent ? '— ' : '' }}{{ $pg->title }}</td>
                        <td class="px-4 py-2.5 font-mono text-slate-600">/p/{{ $pg->slug }}</td>
                        <td class="px-4 py-2.5">{{ $pg->status }} · {{ $pg->visibility }}</td>
                        <td class="px-4 py-2.5">{{ $pg->template?->name ?? 'Default' }}</td>
                        <td class="px-4 py-2.5 text-right space-x-2">
                            <a href="{{ route('admin.pages.builder', $pg) }}" class="text-blue-800 font-semibold hover:underline">Builder</a>
                            <a href="{{ route('admin.pages.preview', $pg) }}" target="_blank" class="text-slate-600 hover:underline">Preview</a>
                            <form method="POST" action="{{ route('admin.pages.duplicate', $pg) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-violet-700 hover:underline">Duplicate</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
