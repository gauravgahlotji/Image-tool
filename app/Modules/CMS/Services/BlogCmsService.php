<?php

namespace App\Modules\CMS\Services;

use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\SeoMetadata;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogCmsService
{
    public function __construct(private readonly HtmlSanitizerService $sanitizer)
    {
    }

    public function savePost(array $data, ?BlogPost $existing = null): BlogPost
    {
        return DB::transaction(function () use ($data, $existing) {
            $sanitizedHtml = $this->sanitizer->sanitizeRichText($data['content_html'] ?? '');
            [$anchoredHtml, $toc] = $this->extractAndAnchorTableOfContents($sanitizedHtml);
            $status = $data['status'] ?? 'draft';
            $slug = $this->uniqueSlug($data['slug'] ?? $data['title'], $existing?->id);

            $attributes = [
                'blog_category_id' => $data['blog_category_id'],
                'blog_author_id' => $data['blog_author_id'],
                'featured_media_id' => $data['featured_media_id'] ?? null,
                'title' => $data['title'],
                'slug' => $slug,
                'excerpt' => $data['excerpt'] ?? Str::limit(strip_tags($anchoredHtml), 200),
                'content_html' => $anchoredHtml,
                'content_blocks' => $data['content_blocks'] ?? null,
                'table_of_contents' => $toc,
                'faqs' => $data['faqs'] ?? [],
                'status' => $status,
                'allow_comments' => (bool) ($data['allow_comments'] ?? true),
                'enable_social_sharing' => (bool) ($data['enable_social_sharing'] ?? true),
                'scheduled_at' => $status === 'scheduled' ? ($data['scheduled_at'] ?? null) : null,
                'published_at' => $status === 'published' ? ($existing?->published_at ?? now()) : $existing?->published_at,
            ];

            $post = $existing ? tap($existing)->update($attributes) : BlogPost::create($attributes);

            if (isset($data['tag_ids']) && is_array($data['tag_ids'])) {
                $post->tags()->sync($data['tag_ids']);
            }

            if (isset($data['exam_ids']) && is_array($data['exam_ids'])) {
                $post->linkedExams()->sync(
                    collect($data['exam_ids'])->mapWithKeys(fn ($id) => [(int) $id => ['linkable_type' => BlogPost::class, 'relation_type' => 'guide']])->all()
                );
            }

            SeoMetadata::updateOrCreate(
                ['seoable_type' => BlogPost::class, 'seoable_id' => $post->id],
                [
                    'meta_title' => $data['meta_title'] ?? $post->title,
                    'meta_description' => $data['meta_description'] ?? $post->excerpt,
                    'canonical_url' => $data['canonical_url'] ?? url('/blog/' . $post->slug),
                ]
            );

            return $post->fresh(['category', 'author', 'tags', 'seo']);
        });
    }

    public function moderateComment(BlogComment $comment, string $decision, User $moderator): BlogComment
    {
        if (!in_array($decision, ['approved', 'spam', 'rejected'], true)) {
            $decision = 'rejected';
        }

        $comment->update([
            'status' => $decision,
            'moderated_by' => $moderator->id,
            'moderated_at' => now(),
        ]);

        return $comment;
    }

    /**
     * @return array{0: string, 1: array<int, array{id: string, title: string}>}
     */
    private function extractAndAnchorTableOfContents(string $html): array
    {
        $toc = [];
        $counter = 0;

        $anchored = preg_replace_callback('/<(h[23])([^>]*)>(.*?)<\/\1>/is', function (array $m) use (&$toc, &$counter) {
            $clean = trim(strip_tags($m[3]));
            if ($clean === '') {
                return $m[0];
            }
            $counter++;
            $id = 'section-' . $counter;
            $toc[] = [
                'id' => $id,
                'title' => $clean,
            ];
            $attrs = preg_replace('/\sid\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $m[2]) ?? '';
            return "<{$m[1]} id=\"{$id}\"{$attrs}>{$m[3]}</{$m[1]}>";
        }, $html) ?? $html;

        return [$anchored, $toc];
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: 'post';
        $candidate = $slug;
        $suffix = 2;
        while (BlogPost::withTrashed()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = "{$slug}-{$suffix}";
            $suffix++;
        }
        return $candidate;
    }
}
