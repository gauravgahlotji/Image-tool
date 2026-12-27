@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-6">
    <h1 class="font-display text-2xl font-bold text-slate-900">Global Design Builder (Header, Footer, Sidebar &amp; Homepage)</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($sections as $sec)
            <form method="POST" action="{{ route('admin.design.update', $sec) }}" class="border border-slate-200 rounded-xl p-5 space-y-4">
                @csrf @method('PUT')
                <div class="flex items-center justify-between">
                    <span class="font-mono text-xs text-slate-500 uppercase">{{ $sec->zone }}</span>
                    <input type="text" name="name" value="{{ $sec->name }}" class="font-display font-bold text-sm border border-slate-200 rounded px-2 py-1">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Desktop Layout Settings (JSON)</label>
                    <textarea name="desktop_settings" rows="4" class="w-full border border-slate-300 rounded-lg p-2.5 text-xs font-mono">{{ json_encode($sec->desktop_settings, JSON_PRETTY_PRINT) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Mobile Layout Settings (JSON)</label>
                    <textarea name="mobile_settings" rows="4" class="w-full border border-slate-300 rounded-lg p-2.5 text-xs font-mono">{{ json_encode($sec->mobile_settings, JSON_PRETTY_PRINT) }}</textarea>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-800 text-white text-xs font-semibold rounded-lg">Save Desktop &amp; Mobile Config</button>
            </form>
        @endforeach
    </div>
</div>
@endsection
