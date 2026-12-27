<?php

namespace Database\Seeders;

use App\Models\BlogAuthor;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\DesignSection;
use App\Models\Exam;
use App\Models\ExamCmsLink;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageTemplate;
use App\Models\SeoMetadata;
use App\Models\User;
use Illuminate\Database\Seeder;

class CmsModuleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Page Templates
        $templates = [
            ['slug' => 'default', 'name' => 'Default Content Page', 'view_name' => 'cms.templates.default', 'description' => 'Clean white canvas with optional sidebar and SEO metadata.'],
            ['slug' => 'landing', 'name' => 'Visual Landing Page', 'view_name' => 'cms.templates.landing', 'description' => 'Full-bleed sections built with the 13-block Page Builder.'],
            ['slug' => 'exam-hub', 'name' => 'Exam Preparation Hub', 'view_name' => 'cms.templates.exam-hub', 'description' => 'Designed for linked exam tools, guides, and official notifications.'],
            ['slug' => 'full-width', 'name' => 'Full Width Utility', 'view_name' => 'cms.templates.full-width', 'description' => 'Edge-to-edge layout without sidebar clutter.'],
        ];

        $templateMap = [];
        foreach ($templates as $tpl) {
            $templateMap[$tpl['slug']] = PageTemplate::updateOrCreate(['slug' => $tpl['slug']], $tpl + ['is_active' => true]);
        }

        // 2. Dynamic Database-Driven Menus (Preserving Existing Navigation on Initial Migration)
        $menuDefs = [
            'primary-header' => ['name' => 'Primary Header Menu', 'location' => 'header'],
            'primary-footer' => ['name' => 'Primary Footer Menu', 'location' => 'footer'],
            'main-sidebar' => ['name' => 'Main Sidebar Menu', 'location' => 'sidebar'],
            'mobile-drawer' => ['name' => 'Mobile Navigation Menu', 'location' => 'mobile'],
            'homepage-quick' => ['name' => 'Homepage Quick Links', 'location' => 'homepage'],
            'account-dashboard' => ['name' => 'User Dashboard Menu', 'location' => 'dashboard'],
        ];

        $menus = [];
        foreach ($menuDefs as $slug => $meta) {
            $menus[$slug] = Menu::updateOrCreate(['slug' => $slug], $meta + ['is_active' => true]);
        }

        if ($menus['primary-header']->items()->count() === 0) {
            $headerItems = [
                ['label' => 'Exams', 'url' => '/exams', 'icon_name' => 'graduation-cap', 'sort_order' => 1],
                ['label' => '25 Tools', 'url' => '/tools', 'icon_name' => 'wrench', 'sort_order' => 2],
                ['label' => 'Photo Resizer', 'url' => '/tools/indian-exam-photo-resizer', 'icon_name' => 'camera', 'sort_order' => 3],
                ['label' => 'PDF Suite', 'url' => '/tools/pdf-compressor', 'icon_name' => 'file-text', 'sort_order' => 4],
                ['label' => 'Blog', 'url' => '/blog', 'icon_name' => 'book-open', 'sort_order' => 5],
                ['label' => 'Pricing', 'url' => '/pricing', 'icon_name' => 'credit-card', 'sort_order' => 6],
            ];
            foreach ($headerItems as $item) {
                MenuItem::create($item + [
                    'menu_id' => $menus['primary-header']->id,
                    'link_type' => 'internal_route',
                    'visibility_condition' => 'all',
                    'is_enabled' => true,
                ]);
            }
        }

        if ($menus['primary-footer']->items()->count() === 0) {
            $footerItems = [
                ['label' => 'About Us', 'url' => '/about-us', 'sort_order' => 1],
                ['label' => 'Contact Us', 'url' => '/contact-us', 'sort_order' => 2],
                ['label' => 'Privacy Policy', 'url' => '/privacy-policy', 'sort_order' => 3],
                ['label' => 'Terms of Service', 'url' => '/terms-of-service', 'sort_order' => 4],
                ['label' => 'Disclaimer', 'url' => '/disclaimer', 'sort_order' => 5],
                ['label' => 'Affiliate Disclosure', 'url' => '/affiliate-disclosure', 'sort_order' => 6],
                ['label' => 'Editorial Policy', 'url' => '/editorial-policy', 'sort_order' => 7],
            ];
            foreach ($footerItems as $item) {
                MenuItem::create($item + [
                    'menu_id' => $menus['primary-footer']->id,
                    'link_type' => 'internal_route',
                    'visibility_condition' => 'all',
                    'is_enabled' => true,
                ]);
            }
        }

        if ($menus['mobile-drawer']->items()->count() === 0) {
            foreach ($menus['primary-header']->items as $item) {
                MenuItem::create([
                    'menu_id' => $menus['mobile-drawer']->id,
                    'label' => $item->label,
                    'link_type' => $item->link_type,
                    'url' => $item->url,
                    'icon_name' => $item->icon_name,
                    'sort_order' => $item->sort_order,
                    'visibility_condition' => 'all',
                    'is_enabled' => true,
                ]);
            }
        }

        // 3. Global Design Sections (Header, Footer, Sidebar, Homepage, Reusable with Desktop & Mobile Settings)
        $designDefaults = [
            [
                'section_key' => 'global-header',
                'zone' => 'header',
                'name' => 'Global Header Builder',
                'desktop_settings' => ['sticky' => true, 'height_px' => 64, 'show_cta' => true, 'cta_label' => 'Sign In', 'max_width' => '1152px'],
                'mobile_settings' => ['sticky' => true, 'drawer_side' => 'right', 'show_cta' => true, 'compact_brand' => true],
            ],
            [
                'section_key' => 'global-footer',
                'zone' => 'footer',
                'name' => 'Global Footer Builder',
                'desktop_settings' => ['columns' => 3, 'show_trust_notice' => true, 'background' => '#F8FAFC'],
                'mobile_settings' => ['columns' => 1, 'show_trust_notice' => true, 'stack_links' => true],
            ],
            [
                'section_key' => 'global-sidebar',
                'zone' => 'sidebar',
                'name' => 'Global Sidebar Builder',
                'desktop_settings' => ['position' => 'right', 'width_px' => 300, 'show_exam_widget' => true],
                'mobile_settings' => ['collapse_below_content' => true, 'show_exam_widget' => true],
            ],
            [
                'section_key' => 'global-homepage',
                'zone' => 'homepage',
                'name' => 'Homepage Layout Builder',
                'desktop_settings' => ['show_exam_workbench' => true, 'show_priority_tools' => true, 'tools_columns' => 4],
                'mobile_settings' => ['show_exam_workbench' => true, 'show_priority_tools' => true, 'tools_columns' => 1],
            ],
        ];

        foreach ($designDefaults as $ds) {
            DesignSection::updateOrCreate(['section_key' => $ds['section_key']], $ds + ['is_active' => true]);
        }

        // 4. Sample Page Built with Visual Builder Blocks
        $admin = User::where('email', 'admin@toolnest.in')->first();
        $page = Page::updateOrCreate(
            ['slug' => 'indian-exam-photo-signature-checklist'],
            [
                'page_template_id' => $templateMap['landing']->id,
                'title' => 'Indian Exam Photo & Signature Preparation Checklist',
                'status' => 'published',
                'visibility' => 'public',
                'sort_order' => 1,
                'published_at' => now(),
                'author_id' => $admin?->id,
            ]
        );

        if ($page->sections()->count() === 0) {
            PageSection::create([
                'page_id' => $page->id,
                'section_key' => 'sec-hero-01',
                'block_type' => 'hero',
                'title' => 'Checklist Hero',
                'block_data' => [
                    'heading' => 'Indian Exam Photo, Signature & PDF Readiness Checklist',
                    'subheading' => 'Double-check dimensions, DPI, background contrast, and live webcam rules before submitting government applications.',
                    'cta_label' => 'Open Exam Preset Finder',
                    'cta_url' => '/exams',
                ],
                'responsive_config' => ['desktop_padding' => 'py-12', 'mobile_padding' => 'py-8'],
                'is_visible' => true,
                'sort_order' => 1,
            ]);

            PageSection::create([
                'page_id' => $page->id,
                'section_key' => 'sec-faq-01',
                'block_type' => 'faq',
                'title' => 'Candidate FAQs',
                'block_data' => [
                    'items' => [
                        ['question' => 'Can I upload a studio photo for SSC CGL?', 'answer' => 'No. SSC mandates live webcam photograph capture on ssc.gov.in or mySSC app.'],
                        ['question' => 'Are uploaded images stored permanently?', 'answer' => 'No. Temporary uploads auto-delete after 45 minutes unless you opt in while logged in.'],
                    ],
                ],
                'is_visible' => true,
                'sort_order' => 2,
            ]);
        }

        SeoMetadata::updateOrCreate(
            ['seoable_type' => Page::class, 'seoable_id' => $page->id],
            [
                'meta_title' => 'Indian Exam Photo & Signature Checklist | ToolNest India',
                'meta_description' => 'Verify UPSC, SSC, IBPS, RRB, and NEET document dimensions before uploading.',
                'canonical_url' => url('/p/' . $page->slug),
                'robots_directive' => 'index, follow',
            ]
        );

        // 5. Seed Blog Author, Categories, Tags, and Sample Exam-Linked Post
        $author = BlogAuthor::updateOrCreate(
            ['slug' => 'toolnest-editorial-desk'],
            [
                'user_id' => $admin?->id,
                'display_name' => 'ToolNest Verification Desk',
                'designation' => 'Indian Exam Document Specialists',
                'bio' => 'Tracks official UPSC, SSC, IBPS, RRB, and NTA application notifications.',
                'is_active' => true,
            ]
        );

        $parentCat = BlogCategory::updateOrCreate(
            ['slug' => 'exam-document-guides'],
            ['name' => 'Exam Document Guides', 'description' => 'Verified form upload instructions for Indian aspirants.', 'sort_order' => 1, 'is_active' => true]
        );

        $subCat = BlogCategory::updateOrCreate(
            ['slug' => 'upsc-and-ssc-forms'],
            ['parent_id' => $parentCat->id, 'name' => 'UPSC & SSC Forms', 'description' => 'OTR, live capture, and signature formatting guides.', 'sort_order' => 1, 'is_active' => true]
        );

        $tagPhoto = BlogTag::updateOrCreate(['slug' => 'photo-resizer'], ['name' => 'Photo Resizer']);
        $tagUpsc = BlogTag::updateOrCreate(['slug' => 'upsc-cse'], ['name' => 'UPSC CSE']);

        $post = BlogPost::updateOrCreate(
            ['slug' => 'upsc-cse-photo-signature-photo-id-rules'],
            [
                'blog_category_id' => $subCat->id,
                'blog_author_id' => $author->id,
                'title' => 'UPSC CSE Photo, Signature & Photo ID PDF Specifications Explained',
                'excerpt' => 'Complete breakdown of UPSC OTR and CSE photograph, signature, and Photo ID PDF limits.',
                'content_html' => '<h2>1. UPSC Photograph Specifications</h2><p>Ensure your photograph is between 350×350 and 1000×1000 pixels and 20 KB to 300 KB in JPG format.</p><h2>2. Signature &amp; Photo ID PDF</h2><p>Keep signatures sharp in black ink on white paper and compress your Aadhaar or Passport PDF between 20 KB and 300 KB.</p>',
                'table_of_contents' => [
                    ['id' => 'section-1', 'title' => '1. UPSC Photograph Specifications'],
                    ['id' => 'section-2', 'title' => '2. Signature & Photo ID PDF'],
                ],
                'faqs' => [
                    ['q' => 'What format does UPSC accept for Photo ID?', 'a' => 'UPSC accepts a single PDF file between 20 KB and 300 KB.'],
                ],
                'status' => 'published',
                'allow_comments' => true,
                'enable_social_sharing' => true,
                'published_at' => now(),
            ]
        );

        $post->tags()->sync([$tagPhoto->id, $tagUpsc->id]);

        SeoMetadata::updateOrCreate(
            ['seoable_type' => BlogPost::class, 'seoable_id' => $post->id],
            [
                'meta_title' => 'UPSC CSE Photo, Signature & Photo ID PDF Rules | ToolNest India',
                'meta_description' => 'Official UPSC CSE pixel, KB, and PDF upload specifications.',
                'canonical_url' => url('/blog/' . $post->slug),
                'robots_directive' => 'index, follow',
            ]
        );

        $upscExam = Exam::where('slug', 'upsc-civil-services-cse')->first();
        if ($upscExam) {
            ExamCmsLink::updateOrCreate(
                ['exam_id' => $upscExam->id, 'linkable_type' => BlogPost::class, 'linkable_id' => $post->id],
                ['relation_type' => 'guide', 'sort_order' => 1]
            );
            ExamCmsLink::updateOrCreate(
                ['exam_id' => $upscExam->id, 'linkable_type' => Page::class, 'linkable_id' => $page->id],
                ['relation_type' => 'instruction', 'sort_order' => 2]
            );
        }
    }
}
