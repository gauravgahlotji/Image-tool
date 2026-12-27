<?php

namespace App\Http\Controllers\Tools;

use App\Core\ToolManager;
use App\Http\Controllers\Controller;
use App\Models\ContentArticle;
use App\Models\TemporaryFile;
use App\Models\Tool;
use App\Services\Files\SecureFileService;
use App\Services\SEO\SeoMetaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ToolExecutionController extends Controller
{
    public function __construct(
        private readonly ToolManager $toolManager,
        private readonly SecureFileService $files,
        private readonly SeoMetaService $seo
    ) {
    }

    public function index(): View
    {
        $tools = Tool::with('category')->where('is_active', true)->orderByDesc('is_exam_priority')->orderBy('sort_order')->get();
        return view('tools.index', [
            'tools' => $tools,
            'seoMeta' => $this->seo->buildPageMeta('All 25 Indian Exam & Utility Tools | ToolNest India', 'Photo resizers, signature compressors, Indian PDF tools, calculators, developer and SEO utilities.', url('/tools')),
        ]);
    }

    public function show(string $slug): View
    {
        $tool = Tool::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $guide = ContentArticle::with('sources')->where('tool_id', $tool->id)->where('status', 'published')->first();
        $related = Tool::where('category_id', $tool->category_id)->where('id', '!=', $tool->id)->where('is_active', true)->limit(4)->get();

        return view('tools.show', [
            'tool' => $tool,
            'guide' => $guide,
            'relatedTools' => $related,
            'seoMeta' => $this->seo->buildPageMeta(
                "{$tool->name} | ToolNest India",
                $tool->short_description,
                url('/tools/' . $tool->slug)
            ),
        ]);
    }

    public function execute(string $slug, Request $request): JsonResponse
    {
        $payload = $request->all();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $isPdfTool = str_contains($slug, 'pdf');
            $allowed = $isPdfTool ? ['application/pdf', 'image/jpeg', 'image/png'] : ['image/jpeg', 'image/png', 'image/webp'];
            $maxMb = $isPdfTool ? (int) config('tools.default_limits.pdf_max_mb', 15) : (int) config('tools.default_limits.image_max_mb', 10);

            $temp = $this->files->storeTemporaryUpload($file, 'tool_' . $slug, $allowed, $maxMb, $request->user()?->id);
            $payload['temporary_file'] = $temp;
            $payload['temporary_files'] = [$temp];
        } elseif ($request->hasFile('files')) {
            $stored = [];
            foreach ($request->file('files') as $uploaded) {
                $stored[] = $this->files->storeTemporaryUpload(
                    $uploaded,
                    'tool_' . $slug,
                    ['application/pdf', 'image/jpeg', 'image/png'],
                    (int) config('tools.default_limits.pdf_max_mb', 15),
                    $request->user()?->id
                );
            }
            $payload['temporary_files'] = $stored;
        }

        $result = $this->toolManager->run($slug, $payload);

        if (isset($result['output_token'])) {
            $result['download_url'] = route('files.download', ['token' => $result['output_token']]);
        }

        return response()->json($result);
    }

    public function download(string $token): StreamedResponse
    {
        $record = TemporaryFile::where('token', $token)->firstOrFail();

        if ($record->isExpired() || !Storage::disk($record->disk)->exists($record->stored_path)) {
            abort(410, 'This temporary download link has expired and the document was purged for your privacy.');
        }

        return Storage::disk($record->disk)->download($record->stored_path, $record->original_filename, [
            'Content-Type' => $record->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
