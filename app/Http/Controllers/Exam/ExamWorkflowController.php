<?php

namespace App\Http\Controllers\Exam;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use App\Models\Exam;
use App\Models\ExamBoard;
use App\Models\ExamPreset;
use App\Models\ProcessingJob;
use App\Modules\ImageTools\Services\ImageProcessingService;
use App\Modules\PDFTools\Services\PdfProcessingService;
use App\Services\Exam\ExamCatalogService;
use App\Services\Files\SecureFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExamWorkflowController extends Controller
{
    public function __construct(
        private readonly ExamCatalogService $catalog,
        private readonly SecureFileService $files,
        private readonly ImageProcessingService $imageProcessor,
        private readonly PdfProcessingService $pdfProcessor
    ) {
    }

    public function index(): View
    {
        return view('exams.index', [
            'boards' => $this->catalog->activeBoards(),
            'documentTypes' => DocumentType::where('is_active', true)->orderBy('sort_order')->get(),
            'exams' => $this->catalog->searchExams(''),
        ]);
    }

    public function show(string $slug): View
    {
        $exam = Exam::with(['board', 'category', 'sessions.presets.documentType', 'sessions.presets.currentVersion.rule', 'officialSources'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $linkedPosts = \App\Models\BlogPost::where('status', 'published')
            ->whereHas('linkedExams', fn ($q) => $q->where('exams.id', $exam->id))
            ->get();

        $linkedPages = \App\Models\Page::where('status', 'published')
            ->whereHas('linkedExams', fn ($q) => $q->where('exams.id', $exam->id))
            ->get();

        $examTools = \App\Models\Tool::where('is_active', true)
            ->where('is_exam_priority', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        return view('exams.show', [
            'exam' => $exam,
            'linkedPosts' => $linkedPosts,
            'linkedPages' => $linkedPages,
            'examTools' => $examTools,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        return response()->json(['exams' => $this->catalog->searchExams($q)]);
    }

    public function examsByBoard(ExamBoard $board): JsonResponse
    {
        $exams = $board->exams()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'short_name', 'slug']);
        return response()->json(['exams' => $exams]);
    }

    public function sessionsByExam(Exam $exam): JsonResponse
    {
        $sessions = $exam->sessions()->where('is_active', true)->orderByDesc('exam_year')->get(['id', 'label', 'session_code', 'exam_year']);
        return response()->json(['sessions' => $sessions]);
    }

    public function resolvePreset(int $session, int $documentType): JsonResponse
    {
        $preset = $this->catalog->resolvePreset($session, $documentType);
        if (!$preset) {
            return response()->json(['found' => false, 'message' => 'No verified preset exists for this session and document combination yet.'], 404);
        }

        $version = $preset->currentVersion;
        return response()->json([
            'found' => true,
            'preset' => [
                'id' => $preset->id,
                'code' => $preset->preset_code,
                'title' => $preset->title,
                'processing_mode' => $preset->processing_mode,
                'preset_status' => $preset->preset_status,
                'last_verified_date' => $preset->last_verified_date?->toDateString(),
                'version_number' => $preset->current_version_number,
                'official_source' => $version?->officialSource ? [
                    'title' => $version->officialSource->title,
                    'url' => $version->officialSource->official_url,
                    'published_date' => $version->officialSource->published_date?->toDateString(),
                ] : null,
                'rule' => $version?->rule,
            ],
        ]);
    }

    public function processUpload(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'preset_id' => ['required', 'integer', 'exists:exam_presets,id'],
            'document' => ['required', 'file', 'max:15360'],
            'crop_x' => ['nullable', 'integer', 'min:0'],
            'crop_y' => ['nullable', 'integer', 'min:0'],
            'crop_w' => ['nullable', 'integer', 'min:1'],
            'crop_h' => ['nullable', 'integer', 'min:1'],
        ]);

        $preset = ExamPreset::with(['documentType', 'currentVersion.rule'])->findOrFail($validated['preset_id']);

        if ($preset->processing_mode === 'live_capture_required') {
            return response()->json([
                'valid' => false,
                'live_capture_required' => true,
                'instructions' => $preset->currentVersion?->rule?->live_capture_instructions,
            ], 422);
        }

        $isPdf = $preset->documentType->media_kind === 'pdf';
        $allowedMimes = $isPdf ? ['application/pdf'] : ['image/jpeg', 'image/png', 'image/webp'];
        $maxMb = $isPdf ? (int) config('tools.default_limits.pdf_max_mb', 15) : (int) config('tools.default_limits.image_max_mb', 10);

        $tempFile = $this->files->storeTemporaryUpload(
            $request->file('document'),
            'exam_preset_upload',
            $allowedMimes,
            $maxMb,
            $request->user()?->id
        );

        $result = $isPdf
            ? $this->pdfProcessor->buildOrTransformPdf([$tempFile], ['purpose' => 'exam_pdf_output', 'output_filename' => $preset->preset_code . '.pdf'])
            : $this->imageProcessor->process($tempFile, $validated, $preset);

        ProcessingJob::create([
            'job_uuid' => Str::uuid()->toString(),
            'user_id' => $request->user()?->id,
            'exam_preset_id' => $preset->id,
            'input_file_id' => $tempFile->id,
            'status' => $result['validation_status'] ?? 'completed',
            'output_metrics' => $result,
        ]);

        $result['download_url'] = route('files.download', ['token' => $result['output_token']]);

        return response()->json($result);
    }
}
