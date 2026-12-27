@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-6" x-data='pageBuilderApp(@json($page->sections), @json($supportedBlocks))'>
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-slate-900">Visual Page Builder: {{ $page->title }}</h1>
            <p class="text-xs text-slate-500 font-mono">/p/{{ $page->slug }} · Revision v{{ $page->current_revision }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.pages.preview', $page) }}" target="_blank" class="px-3 py-2 border border-slate-300 rounded-lg text-xs font-semibold">Preview</a>
            <button type="button" @click="saveSections()" class="px-4 py-2 bg-blue-800 text-white rounded-lg text-xs font-semibold">Save Builder Sections</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-3 border border-slate-200 rounded-xl p-4 space-y-2 h-fit">
            <p class="text-xs font-bold text-slate-900 uppercase">Add Block</p>
            @foreach($supportedBlocks as $blk)
                @if($blk !== 'custom_html' || auth()->user()->hasRole('super_admin'))
                    <button type="button" @click="addBlock('{{ $blk }}')" class="w-full text-left px-3 py-2 border border-slate-200 rounded-lg text-xs hover:border-blue-800 capitalize">
                        + {{ str_replace('_', ' ', $blk) }}
                    </button>
                @endif
            @endforeach
        </div>

        <div class="lg:col-span-9 space-y-4">
            <template x-for="(sec, idx) in sections" :key="sec.section_key || idx">
                <div draggable="true" @dragstart="dragIdx = idx" @dragover.prevent @drop="dropAt(idx)" class="border border-slate-200 rounded-xl p-4 bg-white space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <span class="text-xs font-mono font-semibold text-slate-800" x-text="(idx + 1) + '. ' + sec.block_type.toUpperCase()"></span>
                        <div class="flex gap-2 text-xs">
                            <button type="button" @click="sec.is_visible = !sec.is_visible" class="text-slate-600 hover:underline" x-text="sec.is_visible ? 'Hide' : 'Show'"></button>
                            <button type="button" @click="duplicateBlock(idx)" class="text-blue-800 hover:underline">Duplicate</button>
                            <button type="button" @click="sections.splice(idx, 1)" class="text-red-700 hover:underline">Delete</button>
                        </div>
                    </div>
                    <textarea rows="3" x-model="sec.jsonText" @input="syncBlockData(sec)" class="w-full border border-slate-200 rounded-lg p-2.5 text-xs font-mono"></textarea>
                </div>
            </template>

            <div class="border border-slate-200 rounded-xl p-4 space-y-3">
                <p class="text-xs font-bold text-slate-900">Revision History &amp; Restore</p>
                @foreach($page->revisions as $rev)
                    <div class="flex items-center justify-between text-xs border-b border-slate-100 pb-2">
                        <span class="font-mono">v{{ $rev->revision_number }} — {{ $rev->note }} ({{ $rev->created_at?->toDateTimeString() }})</span>
                        <form method="POST" action="{{ route('admin.pages.revisions.restore', [$page, $rev]) }}">
                            @csrf
                            <button type="submit" class="text-blue-800 hover:underline">Restore</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
function pageBuilderApp(initialSections) {
    return {
        dragIdx: null,
        sections: (initialSections || []).map(s => ({
            ...s,
            jsonText: JSON.stringify(s.block_data || {}, null, 2)
        })),
        addBlock(type) {
            const defaults = { heading: 'New Section', text: '', html: '' };
            this.sections.push({
                section_key: 'sec-' + Math.random().toString(36).slice(2, 10),
                block_type: type,
                title: type,
                is_visible: true,
                block_data: defaults,
                jsonText: JSON.stringify(defaults, null, 2)
            });
        },
        duplicateBlock(idx) {
            const copy = JSON.parse(JSON.stringify(this.sections[idx]));
            delete copy.id;
            copy.section_key = 'sec-' + Math.random().toString(36).slice(2, 10);
            this.sections.splice(idx + 1, 0, copy);
        },
        dropAt(targetIdx) {
            if (this.dragIdx === null || this.dragIdx === targetIdx) return;
            const moved = this.sections.splice(this.dragIdx, 1)[0];
            this.sections.splice(targetIdx, 0, moved);
            this.dragIdx = null;
        },
        syncBlockData(sec) {
            try { sec.block_data = JSON.parse(sec.jsonText); } catch (e) {}
        },
        async saveSections() {
            const res = await fetch('{{ route('admin.pages.sections.save', $page) }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ sections: this.sections })
            });
            if (res.ok) alert('Builder sections saved securely.');
        }
    }
}
</script>
@endsection
