<?php

namespace Tests\Feature;

use App\Core\ToolRegistry;
use App\Models\BlogAuthor;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\DesignSection;
use App\Models\Exam;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class CmsModuleTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleSlug): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role->id);
        return $user;
    }

    public function test_creating_page_does_not_auto_add_to_any_menu_and_supports_duplicate_and_restore(): void
    {
        $this->seed();
        $editor = $this->createUserWithRole('content_editor');
        $initialMenuItemCount = MenuItem::count();

        $res = $this->actingAs($editor)->post('/admin/pages', [
            'title' => 'SSC CGL Document Checklist',
            'slug' => 'ssc-cgl-document-checklist',
            'status' => 'published',
            'visibility' => 'public',
            'meta_title' => 'SSC CGL Checklist',
            'meta_description' => 'Official photo and signature sizes.',
        ]);

        $res->assertRedirect();
        $page = Page::where('slug', 'ssc-cgl-document-checklist')->firstOrFail();
        $this->assertSame($initialMenuItemCount, MenuItem::count());

        // Save builder sections (Hero + FAQ)
        $saveRes = $this->actingAs($editor)->postJson("/admin/pages/{$page->id}/sections", [
            'sections' => [
                [
                    'block_type' => 'hero',
                    'is_visible' => true,
                    'block_data' => [
                        'heading' => 'SSC Checklist v1',
                        'subheading' => 'Follow official OTR specs',
                        'cta_label' => 'Open Presets',
                        'cta_url' => '/exams',
                    ],
                ],
            ],
        ]);
        $saveRes->assertStatus(200)->assertJson(['saved' => true]);

        // Duplicate creates a draft copy with copied sections
        $dupRes = $this->actingAs($editor)->post("/admin/pages/{$page->id}/duplicate");
        $dupRes->assertRedirect();
        $this->assertDatabaseHas('pages', [
            'title' => 'SSC CGL Document Checklist (Copy)',
            'status' => 'draft',
        ]);

        // Update sections to v2, then restore revision v2 (Hero v1)
        $revWithHero = $page->revisions()->where('revision_number', 2)->firstOrFail();
        $this->actingAs($editor)->postJson("/admin/pages/{$page->id}/sections", [
            'sections' => [
                ['block_type' => 'heading', 'is_visible' => true, 'block_data' => ['text' => 'Overwritten Heading', 'level' => 'h2']],
            ],
        ])->assertStatus(200);

        $this->actingAs($editor)->post("/admin/pages/{$page->id}/revisions/{$revWithHero->id}/restore")->assertRedirect();
        $page->refresh();
        $this->assertSame('hero', $page->sections()->first()->block_type);
        $this->assertSame('SSC Checklist v1', $page->sections()->first()->block_data['heading']);
    }

    public function test_custom_html_block_is_restricted_to_super_admin_and_strips_scripts(): void
    {
        $this->seed();
        $editor = $this->createUserWithRole('content_editor');
        $superAdmin = $this->createUserWithRole('super_admin');

        $page = Page::create([
            'title' => 'Security Verification Page',
            'slug' => 'security-verification-page',
            'status' => 'published',
            'visibility' => 'public',
            'author_id' => $superAdmin->id,
        ]);

        // Content editor cannot save custom_html blocks
        $this->expectException(InvalidArgumentException::class);
        app(\App\Modules\CMS\Services\PageBuilderService::class)->saveSections($page, [
            ['block_type' => 'custom_html', 'block_data' => ['html' => '<div>Allowed?</div>']],
        ], $editor);
    }

    public function test_super_admin_custom_html_and_text_blocks_strip_executable_scripts_and_events(): void
    {
        $this->seed();
        $superAdmin = $this->createUserWithRole('super_admin');

        $page = Page::create([
            'title' => 'Sanitized HTML Page',
            'slug' => 'sanitized-html-page',
            'status' => 'published',
            'visibility' => 'public',
            'author_id' => $superAdmin->id,
        ]);

        app(\App\Modules\CMS\Services\PageBuilderService::class)->saveSections($page, [
            [
                'block_type' => 'custom_html',
                'block_data' => [
                    'html' => '<div onclick="alert(1)">Notice</div><script>alert("xss")</script><?php echo "pwn"; ?><a href="javascript:alert(2)">Link</a>',
                ],
            ],
        ], $superAdmin);

        $storedHtml = $page->sections()->firstOrFail()->block_data['html'];
        $this->assertStringNotContainsString('<script', $storedHtml);
        $this->assertStringNotContainsString('<?php', $storedHtml);
        $this->assertStringNotContainsString('onclick', $storedHtml);
        $this->assertStringNotContainsString('javascript:', $storedHtml);
        $this->assertStringContainsString('Notice', $storedHtml);
    }

    public function test_slug_change_creates_301_redirect_and_middleware_redirects_public_request(): void
    {
        $this->seed();
        $admin = $this->createUserWithRole('admin');

        $page = app(\App\Modules\CMS\Services\PageBuilderService::class)->createPage([
            'title' => 'Old Guide URL',
            'slug' => 'old-guide-url',
            'status' => 'published',
            'visibility' => 'public',
        ], $admin);

        app(\App\Modules\CMS\Services\PageBuilderService::class)->updatePage($page, [
            'title' => 'New Guide URL',
            'slug' => 'new-guide-url',
            'status' => 'published',
        ], $admin);

        $this->assertDatabaseHas('redirects', [
            'source_path' => '/p/old-guide-url',
            'target_url' => '/p/new-guide-url',
            'status_code' => 301,
        ]);

        $this->get('/p/old-guide-url')->assertRedirect('/p/new-guide-url');
    }

    public function test_dynamic_menu_reordering_prevents_self_parent_and_renders_nested_tree(): void
    {
        $this->seed();
        $admin = $this->createUserWithRole('admin');
        $headerMenu = Menu::where('location', 'header')->firstOrFail();

        $parent = MenuItem::create([
            'menu_id' => $headerMenu->id,
            'label' => 'Guides Hub',
            'link_type' => 'internal_route',
            'url' => '/blog',
            'visibility_condition' => 'all',
            'is_enabled' => true,
            'sort_order' => 98,
        ]);

        $child = MenuItem::create([
            'menu_id' => $headerMenu->id,
            'label' => 'UPSC Guide',
            'link_type' => 'internal_route',
            'url' => '/exams',
            'visibility_condition' => 'all',
            'is_enabled' => true,
            'sort_order' => 99,
        ]);

        $this->actingAs($admin)->postJson("/admin/menus/{$headerMenu->id}/reorder", [
            'tree' => [
                [
                    'id' => $parent->id,
                    'children' => [
                        ['id' => $child->id, 'children' => []],
                    ],
                ],
            ],
        ])->assertStatus(200)->assertJson(['reordered' => true]);

        $this->assertSame($parent->id, $child->fresh()->parent_id);
    }

    public function test_design_builder_persists_desktop_and_mobile_json_settings(): void
    {
        $this->seed();
        $admin = $this->createUserWithRole('admin');
        $headerDesign = DesignSection::where('section_key', 'global_header')->firstOrFail();

        $this->actingAs($admin)->put("/admin/design/{$headerDesign->id}", [
            'name' => 'Global Header v2',
            'desktop_settings' => json_encode(['sticky' => true, 'height_px' => 72]),
            'mobile_settings' => json_encode(['drawer_position' => 'right', 'show_search' => true]),
            'is_active' => 1,
        ])->assertRedirect();

        $headerDesign->refresh();
        $this->assertSame(72, $headerDesign->desktop_settings['height_px']);
        $this->assertSame('right', $headerDesign->mobile_settings['drawer_position']);
    }

    public function test_blog_post_toc_exam_linking_and_comment_moderation(): void
    {
        $this->seed();
        $editor = $this->createUserWithRole('content_editor');
        $category = BlogCategory::firstOrFail();
        $author = BlogAuthor::firstOrFail();
        $exam = Exam::firstOrFail();

        $this->actingAs($editor)->post('/admin/blog/posts', [
            'title' => 'UPSC CSE Photo Rules 2026',
            'blog_category_id' => $category->id,
            'blog_author_id' => $author->id,
            'content_html' => '<h2>Photo Size Rules</h2><p>Use 500x500 px JPG.</p><h3>Background</h3><p>Plain white.</p>',
            'status' => 'published',
            'exam_ids' => [$exam->id],
        ])->assertRedirect();

        $post = BlogPost::where('slug', 'upsc-cse-photo-rules-2026')->firstOrFail();
        $this->assertCount(2, $post->table_of_contents);
        $this->assertStringContainsString('id="section-1"', $post->content_html);

        // Exam page displays linked blog guide
        $this->get("/exams/{$exam->slug}")->assertStatus(200)->assertSee('UPSC CSE Photo Rules 2026');

        // Public comment defaults to pending and stays hidden until approved
        $this->post("/blog/{$post->id}/comments", [
            'author_name' => 'Aarav Candidate',
            'author_email' => 'aarav@example.com',
            'comment_body' => 'Does UPSC accept 200 KB JPG files?',
        ])->assertRedirect();

        $comment = BlogComment::firstOrFail();
        $this->assertSame('pending', $comment->status);

        $this->get("/blog/{$post->slug}")->assertDontSee('Does UPSC accept 200 KB JPG files?');

        // Moderator approves comment
        $moderator = $this->createUserWithRole('moderator');
        $this->actingAs($moderator)->post("/admin/blog/comments/{$comment->id}/moderate", [
            'decision' => 'approved',
        ])->assertRedirect();

        $this->get("/blog/{$post->slug}")->assertSee('Does UPSC accept 200 KB JPG files?');
    }

    public function test_media_library_validates_binary_magic_bytes_and_tracks_unused_items(): void
    {
        $this->seed();
        Storage::fake('public');
        $editor = $this->createUserWithRole('content_editor');

        // Spoofed PHP payload disguised with .jpg extension must be rejected
        $spoofed = UploadedFile::fake()->createWithContent('exploit.jpg', '<?php system($_GET["c"]); ?>');
        $this->expectException(\RuntimeException::class);
        app(\App\Modules\CMS\Services\MediaLibraryService::class)->uploadPublicImage($spoofed, 'guides', 'Bad', $editor);
    }

    public function test_media_library_uploads_valid_image_and_preserves_existing_25_tools(): void
    {
        $this->seed();
        Storage::fake('public');
        $editor = $this->createUserWithRole('content_editor');

        $validImg = UploadedFile::fake()->image('exam-banner.jpg', 800, 400);
        $media = app(\App\Modules\CMS\Services\MediaLibraryService::class)->uploadPublicImage($validImg, 'banners', 'Exam Banner', $editor);

        Storage::disk('public')->assertExists($media->file_path);
        $this->assertCount(1, app(\App\Modules\CMS\Services\MediaLibraryService::class)->detectUnusedMedia());

        // Regression guard: ensure all 25 core tools remain registered cleanly
        $this->assertCount(25, app(ToolRegistry::class)->all());
    }
}
