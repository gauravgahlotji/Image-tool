<?php

namespace Tests\Feature;

use App\Models\ExamPreset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ExamPresetWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ssc_live_photo_preset_blocks_upload_replacement(): void
    {
        $this->seed();
        $livePreset = ExamPreset::where('preset_code', 'SSC-CGL-2026-LIVE-PHOTO')->firstOrFail();

        $fakeImage = UploadedFile::fake()->image('selfie.jpg', 400, 400);
        $response = $this->postJson('/exams/process', [
            'preset_id' => $livePreset->id,
            'document' => $fakeImage,
        ]);

        $response->assertStatus(422)
            ->assertJson(['live_capture_required' => true]);
    }

    public function test_upsc_photo_preset_resizes_and_issues_expiring_download_token(): void
    {
        $this->seed();
        $upscPreset = ExamPreset::where('preset_code', 'UPSC-CSE-2026-PHOTO')->firstOrFail();

        $photo = UploadedFile::fake()->image('candidate.jpg', 1200, 1200);
        $response = $this->postJson('/exams/process', [
            'preset_id' => $upscPreset->id,
            'document' => $photo,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['output_token', 'download_url', 'width_px', 'height_px', 'file_size_kb', 'validation_status']);
    }
}
