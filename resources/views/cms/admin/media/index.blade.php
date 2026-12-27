@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">
    <div>
        <h1 class="font-display text-2xl font-bold text-slate-900">Central Media Library &amp; Redirects</h1>
        <p class="text-xs text-slate-500 mt-1">Public CMS media only. Candidate photographs and certificates remain isolated in private non-public storage.</p>
    </div>

    <form method="POST" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" class="border border-slate-200 rounded-xl p-5 flex flex-wrap items-center gap-4">
        @csrf
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="text-xs" required>
        <input type="text" name="category" placeholder="Category (e.g. banners)" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
        <input type="text" name="alt_text" placeholder="Descriptive Alt Text" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
        <button type="submit" class="px-4 py-2 bg-blue-800 text-white text-xs font-semibold rounded-lg">Upload Public Image</button>
    </form>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($items as $m)
            <div class="border border-slate-200 rounded-xl p-3 space-y-2 text-xs">
                <p class="font-semibold truncate">{{ $m->original_name }}</p>
                <p class="font-mono text-slate-500">{{ $m->width_px }}×{{ $m->height_px }} · {{ round($m->file_size_bytes / 1024) }} KB</p>
                <p class="text-slate-600 truncate">Alt: {{ $m->alt_text }}</p>
            </div>
        @endforeach
    </div>

    <div class="border border-slate-200 rounded-xl p-5 space-y-3">
        <h2 class="font-display font-bold text-sm text-slate-900">Unused Media Detection ({{ $unusedItems->count() }})</h2>
        <p class="text-xs text-slate-600">Media items not referenced by any Page, Section, Blog Post, Author, or SEO record are flagged safely above.</p>
    </div>
</div>
@endsection
