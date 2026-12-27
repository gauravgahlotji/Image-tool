<?php

namespace Database\Seeders;

use App\Models\ContentArticle;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $legalPages = [
            ['slug' => 'about-us', 'uid' => 'TN-LEGAL-001', 'title' => 'About ToolNest India'],
            ['slug' => 'contact-us', 'uid' => 'TN-LEGAL-002', 'title' => 'Contact Us & Support'],
            ['slug' => 'privacy-policy', 'uid' => 'TN-LEGAL-003', 'title' => 'Privacy Policy & Temporary File Retention'],
            ['slug' => 'terms-of-service', 'uid' => 'TN-LEGAL-004', 'title' => 'Terms of Service'],
            ['slug' => 'disclaimer', 'uid' => 'TN-LEGAL-005', 'title' => 'Official Exam & Acceptance Disclaimer'],
            ['slug' => 'affiliate-disclosure', 'uid' => 'TN-LEGAL-006', 'title' => 'Affiliate & Sponsorship Disclosure'],
            ['slug' => 'editorial-policy', 'uid' => 'TN-LEGAL-007', 'title' => 'Editorial & Official Source Verification Policy'],
        ];

        foreach ($legalPages as $page) {
            ContentArticle::updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'content_uid' => $page['uid'],
                    'article_type' => 'legal_page',
                    'title' => $page['title'],
                    'meta_title' => "{$page['title']} | ToolNest India",
                    'meta_description' => "{$page['title']} governing ToolNest India document processing, exam preset verification, and user privacy.",
                    'introduction' => "ToolNest India is an independent Indian examination document preparation and utility platform. We are not affiliated with UPSC, SSC, NTA, IBPS, RRB, or any government body. Always verify final submission guidelines on the official examination portal.",
                    'privacy_information' => 'Uploaded photos, signatures, and PDF documents are processed inside isolated non-public temporary storage and automatically purged within 30 to 60 minutes unless explicitly saved by a signed-in user.',
                    'word_count' => 250,
                    'status' => 'published',
                    'last_verified_date' => now()->toDateString(),
                    'published_at' => now(),
                ]
            );
        }

        $photoTool = Tool::where('slug', 'indian-exam-photo-resizer')->first();
        if ($photoTool) {
            ContentArticle::updateOrCreate(
                ['slug' => 'guide-indian-exam-photo-resizer'],
                [
                    'content_uid' => 'TN-TOOL-011',
                    'article_type' => 'tool_guide',
                    'tool_id' => $photoTool->id,
                    'title' => 'Indian Exam Photo Resizer Guide: Dimensions, DPI, KB Limits & Official Rules',
                    'meta_title' => 'Indian Exam Photo Resizer — Official Dimensions & KB Guide | ToolNest India',
                    'meta_description' => 'Prepare UPSC, IBPS, RRB, NEET, and state exam photographs accurately without altering your identity.',
                    'introduction' => 'Indian competitive and entrance examination portals enforce strict pixel dimensions, aspect ratios, background contrast, and file-size bounds in kilobytes.',
                    'purpose_benefits' => 'Automatically formats passport photographs to verified exam board specifications while preserving natural facial proportions and checking against unacceptable quality loss.',
                    'indian_exam_use_cases' => 'Supports UPSC CSE, IBPS PO/Clerk, RRB NTPC, NEET UG, JEE Main, State PSCs, and Scholarship portals. For live-capture exams such as SSC OTR/CGL, official live webcam instructions are displayed instead of upload tools.',
                    'exam_instructions' => 'Never apply beauty filters, background swaps that distort edges, or AI face edits. Keep both ears visible and ensure neutral expression.',
                    'file_specifications' => 'Standard JPEG/JPG formats with sRGB color profile, 20 KB to 300 KB depending on the official notification.',
                    'step_by_step_guide' => '1. Select Exam Board. 2. Select Exam & Session. 3. Choose Photograph. 4. Upload image. 5. Adjust crop if allowed. 6. Review output metrics and download.',
                    'common_mistakes' => 'Uploading PNG files when only JPG is accepted, exceeding 300 KB, or submitting low-resolution screenshots.',
                    'troubleshooting' => 'If the file cannot reach target KB without severe pixelation, re-capture in brighter daylight at higher initial resolution.',
                    'privacy_information' => 'Processed in private non-public storage with automatic 45-minute deletion.',
                    'faqs' => [
                        ['q' => 'Does ToolNest India guarantee exam acceptance?', 'a' => 'No third-party tool can guarantee acceptance. Always preview your output and verify against the active official exam notification.'],
                        ['q' => 'Can I upload a photo for SSC CGL?', 'a' => 'No. SSC mandates live webcam capture on ssc.gov.in or mySSC app. ToolNest India displays the official live capture checklist instead.'],
                    ],
                    'word_count' => 380,
                    'status' => 'published',
                    'last_verified_date' => now()->toDateString(),
                    'next_review_reminder_date' => now()->addDays(60)->toDateString(),
                    'published_at' => now(),
                ]
            );
        }
    }
}
