@extends('layouts.app')

@section('content')
<section class="max-w-6xl mx-auto px-6 py-12" x-data="examWorkbench()">
    <div class="max-w-3xl mb-10">
        <h1 class="font-display text-3xl md:text-5xl font-bold tracking-tight text-slate-900" style="text-wrap: balance;">
            Prepare Indian exam photos, signatures, and PDFs without guesswork
        </h1>
        <p class="mt-4 text-base text-slate-600 leading-relaxed">
            Select your exam board, examination session, and document type. Verified official specifications are applied automatically in private temporary storage.
        </p>
    </div>

    <div class="border border-slate-200 rounded-xl bg-white p-6 md:p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">1. Exam Board</label>
                <select x-model="boardId" @change="loadExams()" class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm bg-white">
                    <option value="">Select Board</option>
                    @foreach($boards as $board)
                        <option value="{{ $board->id }}">{{ $board->short_name }} — {{ $board->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">2. Examination</label>
                <select x-model="examId" @change="loadSessions()" :disabled="!exams.length" class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm bg-white">
                    <option value="">Select Exam</option>
                    <template x-for="ex in exams" :key="ex.id">
                        <option :value="ex.id" x-text="ex.name"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">3. Year / Session</label>
                <select x-model="sessionId" @change="resolvePreset()" :disabled="!sessions.length" class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm bg-white">
                    <option value="">Select Session</option>
                    <template x-for="s in sessions" :key="s.id">
                        <option :value="s.id" x-text="s.label"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">4. Document Type</label>
                <select x-model="documentTypeId" @change="resolvePreset()" class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm bg-white">
                    <option value="">Select Document</option>
                    @foreach($documentTypes as $dt)
                        <option value="{{ $dt->id }}">{{ $dt->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <template x-if="preset">
            <div class="border-t border-slate-200 pt-6 mt-4 space-y-5">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <div>
                        <h2 class="font-display text-lg font-bold text-slate-900" x-text="preset.title"></h2>
                        <p class="text-xs text-slate-500 mt-1">
                            <span x-text="preset.code"></span> ·
                            Status: <span class="font-medium text-slate-800" x-text="preset.preset_status"></span> ·
                            Verified: <span class="font-mono" x-text="preset.last_verified_date || 'Pending Review'"></span>
                        </p>
                    </div>
                    <template x-if="preset.official_source">
                        <a :href="preset.official_source.url" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-blue-800 underline">
                            Official Source: <span x-text="preset.official_source.title"></span>
                        </a>
                    </template>
                </div>

                <template x-if="preset.processing_mode === 'live_capture_required'">
                    <div class="border border-amber-200 bg-amber-50 rounded-lg p-5">
                        <p class="text-sm font-semibold text-amber-900">Live Capture Required — Upload Replacement Disabled</p>
                        <p class="text-sm text-amber-800 mt-1" x-text="preset.rule?.live_capture_instructions"></p>
                    </div>
                </template>

                <template x-if="preset.processing_mode !== 'live_capture_required'">
                    <form @submit.prevent="processDocument" class="space-y-4">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-xs border border-slate-200 bg-slate-50 rounded-lg p-4">
                            <div>
                                <span class="text-slate-500 block">Dimensions</span>
                                <span class="font-mono font-medium text-slate-900" x-text="(preset.rule?.min_width_px || '-') + '×' + (preset.rule?.min_height_px || '-') + ' px'"></span>
                            </div>
                            <div>
                                <span class="text-slate-500 block">File Size Range</span>
                                <span class="font-mono font-medium text-slate-900" x-text="(preset.rule?.min_file_size_kb || 0) + ' – ' + (preset.rule?.max_file_size_kb || '-') + ' KB'"></span>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Formats</span>
                                <span class="font-mono font-medium text-slate-900 uppercase" x-text="(preset.rule?.allowed_formats || []).join(', ')"></span>
                            </div>
                            <div>
                                <span class="text-slate-500 block">DPI</span>
                                <span class="font-mono font-medium text-slate-900" x-text="preset.rule?.dpi_required ? preset.rule.dpi_required + ' DPI' : 'Not Specified'"></span>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
                            <input type="file" @change="selectedFile = $event.target.files[0]" class="text-sm text-slate-700" required>
                            <button type="submit" :disabled="processing" class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-800 rounded-lg hover:bg-blue-900 disabled:opacity-50 whitespace-nowrap">
                                <span x-text="processing ? 'Processing...' : 'Process & Validate'"></span>
                            </button>
                        </div>

                        <p class="text-xs text-slate-500">
                            ToolNest India does not alter facial identity or guarantee official acceptance. Files auto-delete within 45 minutes.
                        </p>
                    </form>
                </template>

                <template x-if="result">
                    <div class="border border-slate-200 rounded-lg p-5 bg-slate-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-slate-900">Processed Output Metrics</p>
                            <span class="text-xs font-mono font-semibold" :class="result.validation_status === 'pass' ? 'text-emerald-700' : 'text-amber-700'" x-text="result.validation_status.toUpperCase()"></span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs font-mono">
                            <div>Width×Height: <strong x-text="result.width_px + '×' + result.height_px + ' px'"></strong></div>
                            <div>Size: <strong x-text="result.file_size_kb + ' KB'"></strong></div>
                            <div>Format: <strong x-text="result.format"></strong></div>
                            <div>DPI: <strong x-text="result.dpi || 'Auto'"></strong></div>
                        </div>
                        <template x-if="result.quality_warning">
                            <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded p-2.5" x-text="result.quality_warning"></p>
                        </template>
                        <a :href="result.download_url" class="inline-block px-4 py-2 text-xs font-semibold text-white bg-violet-700 rounded-lg hover:bg-violet-800">
                            Download Prepared File (Expires in 30m)
                        </a>
                    </div>
                </template>
            </div>
        </template>
    </div>

    <div class="mt-14">
        <div class="flex items-baseline justify-between mb-6">
            <h2 class="font-display text-xl font-bold text-slate-900">Priority Indian Exam & Utility Tools</h2>
            <a href="{{ route('tools.index') }}" class="text-sm font-medium text-blue-800 hover:underline">View all 25 tools</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($priorityTools as $tool)
                <a href="{{ route('tools.show', $tool->slug) }}" class="border border-slate-200 rounded-xl p-5 hover:border-blue-700 transition-colors block">
                    <p class="text-xs text-slate-500">{{ $tool->category->name }}</p>
                    <h3 class="font-display text-base font-bold text-slate-900 mt-1">{{ $tool->name }}</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $tool->short_description }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<script>
function examWorkbench() {
    return {
        boardId: '', examId: '', sessionId: '', documentTypeId: '',
        exams: [], sessions: [], preset: null, selectedFile: null, processing: false, result: null,
        async loadExams() {
            this.examId = ''; this.sessionId = ''; this.sessions = []; this.preset = null;
            if (!this.boardId) return;
            const res = await fetch(`/exams/api/board/${this.boardId}/exams`);
            const data = await res.json();
            this.exams = data.exams || [];
        },
        async loadSessions() {
            this.sessionId = ''; this.preset = null;
            if (!this.examId) return;
            const res = await fetch(`/exams/api/exam/${this.examId}/sessions`);
            const data = await res.json();
            this.sessions = data.sessions || [];
        },
        async resolvePreset() {
            this.preset = null; this.result = null;
            if (!this.sessionId || !this.documentTypeId) return;
            const res = await fetch(`/exams/api/preset/${this.sessionId}/${this.documentTypeId}`);
            const data = await res.json();
            if (data.found) this.preset = data.preset;
        },
        async processDocument() {
            if (!this.selectedFile || !this.preset) return;
            this.processing = true;
            const form = new FormData();
            form.append('preset_id', this.preset.id);
            form.append('document', this.selectedFile);
            const res = await fetch('/exams/process', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: form
            });
            this.result = await res.json();
            this.processing = false;
        }
    }
}
</script>
@endsection
