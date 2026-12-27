<?php

namespace App\Modules\CMS\Services;

use App\Models\Page;
use App\Models\PageRevision;
use App\Models\PageSection;
use App\Models\Redirect;
use App\Models\SeoMetadata;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageBuilderService
{
    public function __construct(private readonly BlockSchemaValidator $validator)
    {
    }

    public function createPage(array $data, User $actor): Page
    {
        return DB::transaction(function () use ($data, $actor) {
            $slug = $this->uniqueSlug($data['slug'] ?? $data['title']);
            $status = $data['status'] ?? 'draft';

            $page = Page::create([
                'parent_id' => $data['parent_id'] ?? null,
                'page_template_id' => $data['page_template_id'] ?? null,
                'featured_media_id' => $data['featured_media_id'] ?? null,
                'title' => $data['title'],
                'slug' => $slug,
                'status' => $status,
                'visibility' => $data['visibility'] ?? 'public',
                'sort_order' => (int) ($data['sort_order'] ?? (Page::max('sort_order') + 1)),
                'scheduled_at' => $status === 'scheduled' ? ($data['scheduled_at'] ?? null) : null,
                'published_at' => $status === 'published' ? now() : null,
                'author_id' => $actor->id,
            ]);

            $this->syncSeo($page, $data);
            $this->recordRevision($page, $actor, 'Initial page creation');

            // IMPORTANT: Creating a Page never auto-adds it to any Navigation Menu.
            return $page->fresh(['sections', 'seo']);
        });
    }

    public function updatePage(Page $page, array $data, User $actor): Page
    {
        return DB::transaction(function () use ($page, $data, $actor) {
            $oldSlug = $page->slug;
            $newSlug = isset($data['slug']) ? $this->uniqueSlug($data['slug'], $page->id) : $oldSlug;
            $status = $data['status'] ?? $page->status;

            if ($newSlug !== $oldSlug && $page->status === 'published') {
                Redirect::updateOrCreate(
                    ['source_path' => '/p/' . $oldSlug],
                    ['target_url' => '/p/' . $newSlug, 'status_code' => 301, 'is_active' => true, 'created_by' => $actor->id]
                );
            }

            $page->update([
                'parent_id' => array_key_exists('parent_id', $data) ? $data['parent_id'] : $page->parent_id,
                'page_template_id' => $data['page_template_id'] ?? $page->page_template_id,
                'featured_media_id' => array_key_exists('featured_media_id', $data) ? $data['featured_media_id'] : $page->featured_media_id,
                'title' => $data['title'] ?? $page->title,
                'slug' => $newSlug,
                'status' => $status,
                'visibility' => $data['visibility'] ?? $page->visibility,
                'scheduled_at' => $status === 'scheduled' ? ($data['scheduled_at'] ?? $page->scheduled_at) : null,
                'published_at' => $status === 'published' ? ($page->published_at ?? now()) : $page->published_at,
            ]);

            $this->syncSeo($page, $data);
            $this->recordRevision($page, $actor, $data['revision_note'] ?? 'Page updated');

            return $page->fresh(['sections', 'seo']);
        });
    }

    public function duplicatePage(Page $source, User $actor): Page
    {
        return DB::transaction(function () use ($source, $actor) {
            $copySlug = $this->uniqueSlug($source->slug . '-copy');
            $copy = Page::create([
                'parent_id' => $source->parent_id,
                'page_template_id' => $source->page_template_id,
                'featured_media_id' => $source->featured_media_id,
                'title' => $source->title . ' (Copy)',
                'slug' => $copySlug,
                'status' => 'draft',
                'visibility' => $source->visibility,
                'sort_order' => ((int) Page::max('sort_order')) + 1,
                'author_id' => $actor->id,
            ]);

            foreach ($source->sections as $section) {
                PageSection::create([
                    'page_id' => $copy->id,
                    'section_key' => 'sec-' . Str::random(8),
                    'block_type' => $section->block_type,
                    'title' => $section->title,
                    'block_data' => $section->block_data,
                    'responsive_config' => $section->responsive_config,
                    'is_visible' => $section->is_visible,
                    'sort_order' => $section->sort_order,
                ]);
            }

            $this->recordRevision($copy, $actor, "Duplicated from page #{$source->id}");
            return $copy->fresh('sections');
        });
    }

    public function saveSections(Page $page, array $sectionsPayload, User $actor): Page
    {
        return DB::transaction(function () use ($page, $sectionsPayload, $actor) {
            $keptIds = [];
            foreach (array_values($sectionsPayload) as $idx => $item) {
                $blockType = (string) ($item['block_type'] ?? 'text');
                $validatedData = $this->validator->validateAndNormalize($blockType, $item['block_data'] ?? [], $actor);

                $section = isset($item['id'])
                    ? PageSection::where('page_id', $page->id)->find($item['id'])
                    : null;

                if ($section) {
                    $section->update([
                        'block_type' => $blockType,
                        'title' => $item['title'] ?? $section->title,
                        'block_data' => $validatedData,
                        'responsive_config' => $item['responsive_config'] ?? $section->responsive_config,
                        'is_visible' => (bool) ($item['is_visible'] ?? true),
                        'sort_order' => $idx + 1,
                    ]);
                } else {
                    $section = PageSection::create([
                        'page_id' => $page->id,
                        'section_key' => $item['section_key'] ?? ('sec-' . Str::random(8)),
                        'block_type' => $blockType,
                        'title' => $item['title'] ?? ucfirst(str_replace('_', ' ', $blockType)),
                        'block_data' => $validatedData,
                        'responsive_config' => $item['responsive_config'] ?? [],
                        'is_visible' => (bool) ($item['is_visible'] ?? true),
                        'sort_order' => $idx + 1,
                    ]);
                }
                $keptIds[] = $section->id;
            }

            PageSection::where('page_id', $page->id)->whereNotIn('id', $keptIds)->delete();
            $this->recordRevision($page, $actor, 'Visual builder sections updated');

            return $page->fresh('sections');
        });
    }

    public function restoreRevision(Page $page, PageRevision $revision, User $actor): Page
    {
        return DB::transaction(function () use ($page, $revision, $actor) {
            $snap = $revision->page_snapshot;
            $page->update([
                'title' => $snap['title'] ?? $page->title,
                'visibility' => $snap['visibility'] ?? $page->visibility,
                'page_template_id' => $snap['page_template_id'] ?? $page->page_template_id,
            ]);

            PageSection::where('page_id', $page->id)->delete();
            foreach ($revision->sections_snapshot as $sec) {
                PageSection::create([
                    'page_id' => $page->id,
                    'section_key' => $sec['section_key'] ?? ('sec-' . Str::random(8)),
                    'block_type' => $sec['block_type'],
                    'title' => $sec['title'] ?? null,
                    'block_data' => $sec['block_data'] ?? [],
                    'responsive_config' => $sec['responsive_config'] ?? [],
                    'is_visible' => (bool) ($sec['is_visible'] ?? true),
                    'sort_order' => (int) ($sec['sort_order'] ?? 1),
                ]);
            }

            $this->recordRevision($page, $actor, "Restored from revision v{$revision->revision_number}");
            return $page->fresh('sections');
        });
    }

    public function reorderPages(array $orderedIds): void
    {
        DB::transaction(function () use ($orderedIds) {
            foreach (array_values($orderedIds) as $index => $pageId) {
                Page::where('id', (int) $pageId)->update(['sort_order' => $index + 1]);
            }
        });
    }

    private function recordRevision(Page $page, User $actor, string $note): void
    {
        $nextRev = ((int) $page->revisions()->max('revision_number')) + 1;
        $page->update(['current_revision' => $nextRev]);

        PageRevision::create([
            'page_id' => $page->id,
            'revision_number' => $nextRev,
            'editor_id' => $actor->id,
            'page_snapshot' => $page->toArray(),
            'sections_snapshot' => $page->sections()->get()->toArray(),
            'note' => $note,
        ]);
    }

    private function syncSeo(Page $page, array $data): void
    {
        if (!isset($data['meta_title']) && !isset($data['meta_description']) && !isset($data['canonical_url'])) {
            return;
        }
        SeoMetadata::updateOrCreate(
            ['seoable_type' => Page::class, 'seoable_id' => $page->id],
            [
                'meta_title' => $data['meta_title'] ?? $page->title,
                'meta_description' => $data['meta_description'] ?? null,
                'canonical_url' => $data['canonical_url'] ?? url('/p/' . $page->slug),
            ]
        );
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: 'page';
        $candidate = $slug;
        $suffix = 2;
        while (Page::withTrashed()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = "{$slug}-{$suffix}";
            $suffix++;
        }
        return $candidate;
    }
}
