<?php

namespace App\Modules\CMS\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Services\SEO\SeoMetaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogPublicController extends Controller
{
    public function __construct(private readonly SeoMetaService $seo)
    {
    }

    public function index(Request $request): View
    {
        $categorySlug = trim((string) $request->query('category', ''));
        $posts = BlogPost::with(['category', 'author', 'featuredMedia'])
            ->where('status', 'published')
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('cms.public.blog-index', [
            'posts' => $posts,
            'categories' => BlogCategory::with('subcategories')->whereNull('parent_id')->where('is_active', true)->get(),
            'seoMeta' => $this->seo->buildPageMeta('Indian Exam Guides & Blog | ToolNest India', 'Verified exam photo, signature, and document preparation guides.', url('/blog')),
        ]);
    }

    public function show(string $slug): View
    {
        $post = BlogPost::with(['category', 'author', 'tags', 'featuredMedia', 'approvedComments.replies', 'linkedExams', 'seo'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $post->increment('view_count');

        $related = BlogPost::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->where('blog_category_id', $post->blog_category_id)
            ->limit(3)
            ->get();

        return view('cms.public.blog-show', [
            'post' => $post,
            'relatedPosts' => $related,
            'seoMeta' => $this->seo->buildPageMeta(
                $post->seo?->meta_title ?: $post->title,
                $post->seo?->meta_description ?: (string) $post->excerpt,
                $post->seo?->canonical_url ?: url('/blog/' . $post->slug),
                'article'
            ),
        ]);
    }

    public function storeComment(BlogPost $post, Request $request): RedirectResponse
    {
        if (!$post->allow_comments) {
            abort(403, 'Comments are disabled for this post.');
        }

        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'author_email' => ['required', 'email', 'max:190'],
            'comment_body' => ['required', 'string', 'min:5', 'max:2000'],
            'parent_id' => ['nullable', 'exists:blog_comments,id'],
        ]);

        BlogComment::create([
            'blog_post_id' => $post->id,
            'user_id' => $request->user()?->id,
            'parent_id' => $data['parent_id'] ?? null,
            'author_name' => strip_tags($data['author_name']),
            'author_email' => $data['author_email'],
            'comment_body' => strip_tags($data['comment_body']),
            'status' => 'pending', // Always moderated before public display
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        return back()->with('status', 'Your comment has been submitted and is awaiting moderation.');
    }
}
