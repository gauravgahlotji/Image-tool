<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use App\Models\Exam;
use App\Models\ExamBoard;
use App\Models\ExamCategory;
use App\Models\ExamPreset;
use App\Models\ExamSession;
use App\Models\OfficialSource;
use App\Models\PresetRule;
use App\Models\PresetVersion;
use Illuminate\Database\Seeder;

class ExamPresetSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'ssc', 'name' => 'SSC', 'sort_order' => 1],
            ['slug' => 'upsc', 'name' => 'UPSC', 'sort_order' => 2],
            ['slug' => 'railway-recruitment', 'name' => 'Railway Recruitment', 'sort_order' => 3],
            ['slug' => 'banking', 'name' => 'Banking', 'sort_order' => 4],
            ['slug' => 'state-police', 'name' => 'State Police', 'sort_order' => 5],
            ['slug' => 'defence', 'name' => 'Defence', 'sort_order' => 6],
            ['slug' => 'neet', 'name' => 'NEET', 'sort_order' => 7],
            ['slug' => 'jee', 'name' => 'JEE', 'sort_order' => 8],
            ['slug' => 'cuet', 'name' => 'CUET', 'sort_order' => 9],
            ['slug' => 'cbse', 'name' => 'CBSE', 'sort_order' => 10],
            ['slug' => 'state-education-boards', 'name' => 'State Education Boards', 'sort_order' => 11],
            ['slug' => 'school-admissions', 'name' => 'School Admissions', 'sort_order' => 12],
            ['slug' => 'scholarships', 'name' => 'Scholarships', 'sort_order' => 13],
            ['slug' => 'state-government-recruitment', 'name' => 'State Government Recruitment', 'sort_order' => 14],
            ['slug' => 'other-entrance-examinations', 'name' => 'Other Entrance Examinations', 'sort_order' => 15],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $catMap[$cat['slug']] = ExamCategory::updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
        }

        $docTypes = [
            ['slug' => 'photograph', 'name' => 'Photograph', 'media_kind' => 'image', 'sort_order' => 1],
            ['slug' => 'live-photograph', 'name' => 'Live Photograph', 'media_kind' => 'live_capture', 'sort_order' => 2],
            ['slug' => 'signature', 'name' => 'Signature', 'media_kind' => 'image', 'sort_order' => 3],
            ['slug' => 'left-thumb-impression', 'name' => 'Left Thumb Impression', 'media_kind' => 'image', 'sort_order' => 4],
            ['slug' => 'right-thumb-impression', 'name' => 'Right Thumb Impression', 'media_kind' => 'image', 'sort_order' => 5],
            ['slug' => 'handwritten-declaration', 'name' => 'Handwritten Declaration', 'media_kind' => 'image', 'sort_order' => 6],
            ['slug' => 'photo-id', 'name' => 'Photo ID', 'media_kind' => 'pdf', 'sort_order' => 7],
            ['slug' => 'educational-certificates', 'name' => 'Educational Certificates', 'media_kind' => 'pdf', 'sort_order' => 8],
            ['slug' => 'category-certificates', 'name' => 'Category Certificates', 'media_kind' => 'pdf', 'sort_order' => 9],
            ['slug' => 'multiple-document-pdf', 'name' => 'Multiple Document PDF', 'media_kind' => 'pdf', 'sort_order' => 10],
        ];

        $docMap = [];
        foreach ($docTypes as $dt) {
            $docMap[$dt['slug']] = DocumentType::updateOrCreate(['slug' => $dt['slug']], $dt + ['is_active' => true]);
        }

        $boards = [
            ['code' => 'UPSC', 'name' => 'Union Public Service Commission', 'short_name' => 'UPSC', 'official_website' => 'https://upsc.gov.in', 'jurisdiction' => 'Central'],
            ['code' => 'SSC', 'name' => 'Staff Selection Commission', 'short_name' => 'SSC', 'official_website' => 'https://ssc.gov.in', 'jurisdiction' => 'Central'],
            ['code' => 'IBPS', 'name' => 'Institute of Banking Personnel Selection', 'short_name' => 'IBPS', 'official_website' => 'https://www.ibps.in', 'jurisdiction' => 'Central'],
            ['code' => 'RRB', 'name' => 'Railway Recruitment Boards', 'short_name' => 'RRB', 'official_website' => 'https://www.rrbcdg.gov.in', 'jurisdiction' => 'Central'],
            ['code' => 'NTA', 'name' => 'National Testing Agency', 'short_name' => 'NTA', 'official_website' => 'https://nta.ac.in', 'jurisdiction' => 'Central'],
        ];

        $boardMap = [];
        foreach ($boards as $idx => $b) {
            $boardMap[$b['code']] = ExamBoard::updateOrCreate(['code' => $b['code']], $b + ['is_active' => true, 'sort_order' => $idx + 1]);
        }

        // Seed official sample exams & verifiable presets (clearly sourced or marked for verifier review)
        $upscCse = Exam::updateOrCreate(
            ['slug' => 'upsc-civil-services-cse'],
            [
                'exam_board_id' => $boardMap['UPSC']->id,
                'exam_category_id' => $catMap['upsc']->id,
                'name' => 'UPSC Civil Services Examination (CSE)',
                'short_name' => 'UPSC CSE',
                'summary' => 'All-India Civil Services Preliminary & Mains application document rules.',
                'official_portal_url' => 'https://upsconline.nic.in',
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $upscSession = ExamSession::updateOrCreate(
            ['exam_id' => $upscCse->id, 'session_code' => 'CSE-2026'],
            ['label' => 'CSE 2026 Session', 'exam_year' => 2026, 'notification_date' => '2026-01-22', 'is_current' => true, 'is_active' => true]
        );

        $upscSource = OfficialSource::firstOrCreate(
            ['official_url' => 'https://upsc.gov.in/examinations/active-exams', 'exam_id' => $upscCse->id],
            [
                'source_type' => 'official_notification',
                'title' => 'UPSC CSE Official Examination Instructions & OTR Document Guidelines',
                'reference_number' => 'UPSC-CSE-OTR-GUIDE',
                'published_date' => '2026-01-22',
                'excerpt_notes' => 'Photo and signature JPG upload limits (350x350 to 1000x1000 px, 20 KB to 300 KB) and Photo ID PDF limit (20 KB to 300 KB).',
            ]
        );

        $this->seedPreset(
            $upscCse,
            $upscSession,
            $docMap['photograph'],
            $upscSource,
            'UPSC-CSE-2026-PHOTO',
            'UPSC CSE 2026 Passport Photograph',
            'upload_required',
            'published',
            [
                'min_width_px' => 350,
                'max_width_px' => 1000,
                'min_height_px' => 350,
                'max_height_px' => 1000,
                'min_file_size_kb' => 20,
                'max_file_size_kb' => 300,
                'allowed_formats' => ['jpg', 'jpeg'],
                'aspect_ratio' => '1:1',
                'allow_manual_crop' => true,
                'background_instructions' => 'Plain white background; 3/4th of photograph must cover candidate face clearly.',
                'candidate_notes' => 'Verify latest UPSC notice regarding candidate name and date printed on photo before final upload.',
            ]
        );

        $this->seedPreset(
            $upscCse,
            $upscSession,
            $docMap['signature'],
            $upscSource,
            'UPSC-CSE-2026-SIGN',
            'UPSC CSE 2026 Candidate Signature',
            'upload_required',
            'published',
            [
                'min_width_px' => 350,
                'max_width_px' => 1000,
                'min_height_px' => 350,
                'max_height_px' => 1000,
                'min_file_size_kb' => 20,
                'max_file_size_kb' => 300,
                'allowed_formats' => ['jpg', 'jpeg'],
                'allow_manual_crop' => true,
                'background_instructions' => 'Sign on plain white unruled paper with black ink pen.',
            ]
        );

        // SSC Live Photo Example (must NOT offer fake upload replacement)
        $sscCgl = Exam::updateOrCreate(
            ['slug' => 'ssc-cgl'],
            [
                'exam_board_id' => $boardMap['SSC']->id,
                'exam_category_id' => $catMap['ssc']->id,
                'name' => 'SSC Combined Graduate Level (CGL)',
                'short_name' => 'SSC CGL',
                'summary' => 'SSC OTR & CGL portal with live webcam photograph capture and uploaded signature.',
                'official_portal_url' => 'https://ssc.gov.in',
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $sscSession = ExamSession::updateOrCreate(
            ['exam_id' => $sscCgl->id, 'session_code' => 'CGL-2026'],
            ['label' => 'CGL 2026 Tier-I', 'exam_year' => 2026, 'notification_date' => '2026-02-10', 'is_current' => true, 'is_active' => true]
        );

        $sscSource = OfficialSource::firstOrCreate(
            ['official_url' => 'https://ssc.gov.in', 'exam_id' => $sscCgl->id],
            [
                'source_type' => 'official_notification',
                'title' => 'SSC Portal Live Photograph Capture & Signature Instructions',
                'reference_number' => 'SSC-CGL-OTR-LIVE',
                'published_date' => '2026-02-10',
                'excerpt_notes' => 'SSC requires live webcam capture for candidate photograph via official portal/app; signature remains JPG upload.',
            ]
        );

        $this->seedPreset(
            $sscCgl,
            $sscSession,
            $docMap['live-photograph'],
            $sscSource,
            'SSC-CGL-2026-LIVE-PHOTO',
            'SSC CGL 2026 Live Photograph Capture',
            'live_capture_required',
            'published',
            [
                'allowed_formats' => ['live_webcam'],
                'allow_manual_crop' => false,
                'background_instructions' => 'Sit in a well-lit area against a plain light background; remove caps, spectacles, and masks.',
                'live_capture_instructions' => 'SSC does NOT accept uploaded photograph files for CGL applications. Open ssc.gov.in or the official mySSC mobile app to capture your live photograph directly through your webcam or phone camera.',
            ]
        );

        $this->seedPreset(
            $sscCgl,
            $sscSession,
            $docMap['signature'],
            $sscSource,
            'SSC-CGL-2026-SIGN',
            'SSC CGL 2026 Signature Upload',
            'upload_required',
            'published',
            [
                'min_width_px' => 140,
                'max_width_px' => 280,
                'min_height_px' => 60,
                'max_height_px' => 120,
                'min_file_size_kb' => 10,
                'max_file_size_kb' => 20,
                'allowed_formats' => ['jpg', 'jpeg'],
                'aspect_ratio' => '4.0:2.0',
                'allow_manual_crop' => true,
                'background_instructions' => 'Black or blue ink signature on white paper, horizontal orientation, crisp and unblurred.',
            ]
        );

        // IBPS / Banking (Requires Manual Verification Example until notification PDF checked by Exam Verifier)
        $ibpsPo = Exam::updateOrCreate(
            ['slug' => 'ibps-po'],
            [
                'exam_board_id' => $boardMap['IBPS']->id,
                'exam_category_id' => $catMap['banking']->id,
                'name' => 'IBPS Probationary Officers (CRP PO/MT)',
                'short_name' => 'IBPS PO',
                'summary' => 'Banking CRP PO photograph, signature, left thumb impression, and handwritten declaration.',
                'official_portal_url' => 'https://www.ibps.in',
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $ibpsSession = ExamSession::updateOrCreate(
            ['exam_id' => $ibpsPo->id, 'session_code' => 'IBPS-PO-2026'],
            ['label' => 'CRP PO/MT 2026', 'exam_year' => 2026, 'is_current' => true, 'is_active' => true]
        );

        $ibpsSource = OfficialSource::firstOrCreate(
            ['official_url' => 'https://www.ibps.in', 'exam_id' => $ibpsPo->id],
            [
                'source_type' => 'application_instruction',
                'title' => 'IBPS CRP Guidelines for Scanning & Upload of Documents',
                'reference_number' => 'IBPS-CRP-ANNEXURE-III',
                'published_date' => '2026-01-15',
                'excerpt_notes' => 'Pending 2026 notification verification by Exam Verifier.',
            ]
        );

        $this->seedPreset(
            $ibpsPo,
            $ibpsSession,
            $docMap['handwritten-declaration'],
            $ibpsSource,
            'IBPS-PO-2026-DECLARATION',
            'IBPS PO 2026 Handwritten Declaration',
            'manual_review',
            'manual_verification_required',
            [
                'min_width_px' => 800,
                'max_width_px' => 800,
                'min_height_px' => 400,
                'max_height_px' => 400,
                'min_file_size_kb' => 50,
                'max_file_size_kb' => 100,
                'allowed_formats' => ['jpg', 'jpeg'],
                'dpi_required' => 200,
                'allow_manual_crop' => true,
                'background_instructions' => 'Handwritten declaration in English on white paper with black ink only (not in CAPITAL LETTERS). Confirm exact declaration wording in the 2026 official notification.',
            ]
        );
    }

    private function seedPreset(
        Exam $exam,
        ExamSession $session,
        DocumentType $docType,
        OfficialSource $source,
        string $code,
        string $title,
        string $mode,
        string $status,
        array $ruleData
    ): void {
        $preset = ExamPreset::updateOrCreate(
            ['preset_code' => $code],
            [
                'exam_id' => $exam->id,
                'exam_session_id' => $session->id,
                'document_type_id' => $docType->id,
                'title' => $title,
                'processing_mode' => $mode,
                'preset_status' => $status,
                'current_version_number' => 1,
                'last_verified_date' => $status === 'published' ? now()->toDateString() : null,
                'published_at' => $status === 'published' ? now() : null,
            ]
        );

        $version = PresetVersion::updateOrCreate(
            ['exam_preset_id' => $preset->id, 'version_number' => 1],
            [
                'official_source_id' => $source->id,
                'notification_date' => $source->published_date,
                'applicable_session_label' => $session->label,
                'status' => $status,
                'change_summary' => 'Initial seeded preset tied to official reference.',
                'is_current' => true,
            ]
        );

        PresetRule::updateOrCreate(
            ['preset_version_id' => $version->id],
            $ruleData
        );
    }
}
