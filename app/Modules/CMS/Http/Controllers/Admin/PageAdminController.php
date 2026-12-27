<?php

namespace App\Modules\CMS\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\MediaLibrary;
use App\Models\Page;
use App\Models\PageRevision;
use App\Models\PageTemplate;
use App\Modules\CMS\Services\BlockSchemaValidator;
use App\Modules\CMS\Services\PageBuilderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageAdminController extends Controller
{
    public function __construct(private readonly PageBuilderService $builderService)
    {
    }

    public function index(): View
    {
        return view('cms.admin.pages.index', [
            'pages' => Page::with(['parent', 'template', 'seo'])->orderBy('sort_order')->get(),
            'templates' => PageTemplate::where('is_active', true)->get(),
            'media' => MediaLibrary::orderByDesc('id')->limit(30)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage', Page::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:160'],
            'parent_id' => ['nullable', 'exists:pages,id'],
            'page_template_id' => ['nullable', 'exists:page_templates,id'],
            'featured_media_id' => ['nullable', 'exists:media_library,id'],
            'status' => ['required', 'in:draft,published,scheduled'],
            'visibility' => ['required', 'in:public,authenticated,pro_only,hidden'],
            'scheduled_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
        ]);

        $page = $this->builderService->createPage($data, $request->user());
        return redirect()->route('admin.pages.builder', $page)->with('status', 'Page created cleanly without modifying navigation menus.');
    }

    public function builder(Page $page): View
    {
        $page->load(['sections', 'revisions', 'seo', 'template', 'linkedExams']);
        return view('cms.admin.pages.builder', [
            'page' => $page,
            'templates' => PageTemplate::where('is_active', true)->get(),
            'supportedBlocks' => BlockSchemaValidator::SUPPORTED_BLOCKS,
            'exams' => Exam::where('is_active', true)->orderBy('name')->get(),
            'media' => MediaLibrary::orderByDesc('id')->limit(40)->get(),
        ]);
    }

    public function update(Page $page, Request $request): RedirectResponse
    {
        $this->authorize('manage', Page::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:160'],
            'parent_id' => ['nullable', 'exists:pages,id'],
            'page_template_id' => ['nullable', 'exists:page_templates,id'],
            'featured_media_id' => ['nullable', 'exists:media_library,id'],
            'status' => ['required', 'in:draft,published,scheduled'],
            'visibility' => ['required', 'in:public,authenticated,pro_only,hidden'],
            'scheduled_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
        ]);

        if (isset($data['parent_id']) && (int) $data['parent_id'] === $page->id) {
            return back()->withErrors(['parent_id' => 'A page cannot be its own parent.']);
        }

        $this->builderService->updatePage($page, $data, $request->user());
        return back()->with('status', 'Page settings and revision saved.');
    }

    public function saveSections(Page $page, Request $request): JsonResponse
    {
        $this->authorize('manage', Page::class);

        $data = $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.id' => ['nullable', 'integer'],
            'sections.*.block_type' => ['required', 'string'],
            'sections.*.title' => ['nullable', 'string', 'max:160'],
            'sections.*.is_visible' => ['nullable', 'boolean'],
            'sections.*.block_data' => ['required', 'array'],
            'sections.*.responsive_config' => ['nullable', 'array'],
        ]);

        $updated = $this->builderService->saveSections($page, $data['sections'], $request->user());
        return response()->json(['saved' => true, 'sections' => $updated->sections]);
    }

    public function duplicate(Page $page, Request $request): RedirectResponse
    {
        $this->authorize('manage', Page::class);
        $copy = $this->builderService->duplicatePage($page, $request->user());
        return redirect()->route('admin.pages.builder', $copy)->with('status', 'Page duplicated as draft.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $this->authorize('manage', Page::class);
        $data = $request->validate(['ordered_ids' => ['required', 'array']]);
        $this->builderService->reorderPages($data['ordered_ids']);
        return response()->json(['reordered' => true]);
    }

    public function restoreRevision(Page $page, PageRevision $revision, Request $request): RedirectResponse
    {
        $this->authorize('manage', Page::class);
        if ($revision->page_id !== $page->id) {
            abort(404);
        }
        $this->builderService->restoreRevision($page, $revision, $request->user());
        return back()->with('status', "Restored page to revision v{$revision->revision_number}.");
    }

    public function preview(Page $page): View
    {
        $page->load(['sections' => fn ($q) => $q->where('is_visible', true)->orderBy('sort_order'), 'seo', 'template', 'featuredMedia', 'parent']);
        return view('cms.public.page', [
            'page' => $page,
            'isPreview' => true,
            'toolsListing' => \App\Models\Tool::with('category')->where('is_active', true)->orderByDesc('is_exam_priority')->limit(8)->get(),
            'examsListing' => Exam::with(['board', 'category'])->where('is_active', true)->orderByDesc('is_featured')->limit(6)->get(),
            'blogsListing' => \App\Models\BlogPost::with(['category', 'author'])->where('status', 'published')->orderByDesc('published_at')->limit(4)->get(),
        ]);
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorize('manage', Page::class);
        $page->delete();
        return redirect()->route('admin.pages.index')->with('status', 'Page moved to trash.');
    }
}
