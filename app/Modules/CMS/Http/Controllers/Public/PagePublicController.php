<?php

namespace App\Modules\CMS\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Exam;
use App\Models\Page;
use App\Models\Tool;
use App\Services\SEO\SeoMetaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PagePublicController extends Controller
{
    public function __construct(private readonly SeoMetaService $seo)
    {
    }

    public function show(string $slug, Request $request): View
    {
        $page = Page::with(['sections' => fn ($q) => $q->where('is_visible', true)->orderBy('sort_order'), 'seo', 'template', 'featuredMedia'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        if ($page->visibility === 'authenticated' && !$request->user()) {
            abort(403, 'Sign in required to view this page.');
        }
        if ($page->visibility === 'hidden') {
            abort(404);
        }

        return view('cms.public.page', [
            'page' => $page,
            'isPreview' => false,
            'toolsListing' => Tool::with('category')->where('is_active', true)->orderByDesc('is_exam_priority')->limit(8)->get(),
            'examsListing' => Exam::with(['board', 'category'])->where('is_active', true)->orderByDesc('is_featured')->limit(6)->get(),
            'blogsListing' => BlogPost::with(['category', 'author'])->where('status', 'published')->orderByDesc('published_at')->limit(4)->get(),
            'seoMeta' => $this->seo->buildPageMeta(
                $page->seo?->meta_title ?: $page->title,
                $page->seo?->meta_description ?: $page->title,
                $page->seo?->canonical_url ?: url('/p/' . $page->slug),
                'website',
                $page->seo?->schema_json_ld ?? []
            ),
        ]);
    }
}
