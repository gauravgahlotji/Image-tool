@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">
    <h1 class="font-display text-2xl font-bold text-slate-900">Dynamic Navigation Manager</h1>

    <form method="POST" action="{{ route('admin.menus.store') }}" class="border border-slate-200 rounded-xl p-5 flex flex-wrap gap-3">
        @csrf
        <input type="text" name="name" placeholder="New Menu Name" class="border border-slate-300 rounded-lg px-3 py-2 text-xs" required>
        <select name="location" class="border border-slate-300 rounded-lg px-3 py-2 text-xs">
            @foreach($locations as $loc)<option value="{{ $loc }}">{{ ucfirst($loc) }}</option>@endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-blue-800 text-white text-xs font-semibold rounded-lg">Create Menu</button>
    </form>

    <div class="space-y-6">
        @foreach($menus as $menu)
            <div class="border border-slate-200 rounded-xl p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-bold text-slate-900">{{ $menu->name }} <span class="font-mono text-xs text-slate-500">({{ $menu->location }})</span></h2>
                </div>
                <form method="POST" action="{{ route('admin.menus.items.store', $menu) }}" class="grid grid-cols-1 md:grid-cols-6 gap-2">
                    @csrf
                    <input type="text" name="label" placeholder="Label" class="border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs" required>
                    <select name="link_type" class="border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <option value="internal_route">Internal Route</option>
                        <option value="internal_page">Internal Page</option>
                        <option value="external_url">External URL</option>
                    </select>
                    <select name="page_id" class="border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <option value="">Select Page (optional)</option>
                        @foreach($pages as $pg)<option value="{{ $pg->id }}">{{ $pg->title }}</option>@endforeach
                    </select>
                    <input type="text" name="url" placeholder="/path or https://..." class="border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs">
                    <select name="visibility_condition" class="border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <option value="all">All Users</option>
                        <option value="guest">Guests Only</option>
                        <option value="authenticated">Logged In</option>
                        <option value="pro">Pro Members</option>
                    </select>
                    <button type="submit" class="bg-blue-800 text-white text-xs font-semibold rounded-lg py-1.5">Add Item</button>
                </form>

                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($menu->items as $item)
                        <div class="py-2 flex items-center justify-between">
                            <span>{{ $item->parent_id ? '↳ ' : '' }}<strong>{{ $item->label }}</strong> · <span class="font-mono text-slate-500">{{ $item->resolvedUrl() }}</span> · {{ $item->visibility_condition }}</span>
                            <form method="POST" action="{{ route('admin.menus.items.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-700 hover:underline">Remove</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
