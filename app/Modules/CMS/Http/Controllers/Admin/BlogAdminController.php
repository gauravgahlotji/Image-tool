<?php

namespace App\Modules\CMS\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogAuthor;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Exam;
use App\Models\MediaLibrary;
use App\Modules\CMS\Services\BlogCmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogAdminController extends Controller
{
    public function __construct(private readonly BlogCmsService $blogService)
    {
    }

    public function index(): View
    {
        return view('cms.admin.blog.index', [
            'posts' => BlogPost::with(['category', 'author', 'tags', 'linkedExams'])->orderByDesc('id')->get(),
            'categories' => BlogCategory::with('parent')->orderBy('sort_order')->get(),
            'authors' => BlogAuthor::where('is_active', true)->get(),
            'tags' => BlogTag::orderBy('name')->get(),
            'exams' => Exam::where('is_active', true)->orderBy('name')->get(),
            'media' => MediaLibrary::orderByDesc('id')->limit(30)->get(),
            'pendingComments' => BlogComment::with('post')->where('status', 'pending')->orderByDesc('id')->get(),
        ]);
    }

    public function storePost(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'slug' => ['nullable', 'string', 'max:160'],
            'blog_category_id' => ['required', 'exists:blog_categories,id'],
            'blog_author_id' => ['required', 'exists:blog_authors,id'],
            'featured_media_id' => ['nullable', 'exists:media_library,id'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content_html' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,scheduled'],
            'scheduled_at' => ['nullable', 'date'],
            'tag_ids' => ['nullable', 'array'],
            'exam_ids' => ['nullable', 'array'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        $this->blogService->savePost($data);
        return back()->with('status', 'Blog post saved with sanitized HTML, TOC, SEO metadata, and exam links.');
    }

    public function updatePost(BlogPost $post, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'slug' => ['nullable', 'string', 'max:160'],
            'blog_category_id' => ['required', 'exists:blog_categories,id'],
            'blog_author_id' => ['required', 'exists:blog_authors,id'],
            'featured_media_id' => ['nullable', 'exists:media_library,id'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content_html' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,scheduled'],
            'scheduled_at' => ['nullable', 'date'],
            'tag_ids' => ['nullable', 'array'],
            'exam_ids' => ['nullable', 'array'],
        ]);

        $this->blogService->savePost($data, $post);
        return back()->with('status', 'Blog post updated.');
    }

    public function destroyPost(BlogPost $post): RedirectResponse
    {
        $post->delete();
        return back()->with('status', 'Blog post deleted.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'exists:blog_categories,id'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        BlogCategory::create($data + [
            'slug' => Str::slug($data['name']),
            'is_active' => true,
        ]);

        return back()->with('status', 'Blog category created.');
    }

    public function moderateComment(BlogComment $comment, Request $request): RedirectResponse
    {
        $data = $request->validate(['decision' => ['required', 'in:approved,spam,rejected']]);
        $this->blogService->moderateComment($comment, $data['decision'], $request->user());
        return back()->with('status', "Comment marked as {$data['decision']}.");
    }
}
