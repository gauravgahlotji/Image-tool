<?php

namespace Tests\Security;

use App\Models\Role;
use App\Models\TemporaryFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FileAndRbacSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_cannot_access_admin_panel(): void
    {
        $this->seed();
        $candidateRole = Role::where('slug', 'candidate')->firstOrFail();
        $user = User::factory()->create(['role_id' => $candidateRole->id]);

        $this->actingAs($user)->get('/admin')->assertStatus(403);
    }

    public function test_expired_download_token_returns_410_gone(): void
    {
        $this->seed();
        $record = TemporaryFile::create([
            'token' => '00000000-0000-4000-8000-000000000001',
            'disk' => 'processed_outputs',
            'stored_path' => '2026/01/01/expired.jpg',
            'original_filename' => 'expired.jpg',
            'mime_type' => 'image/jpeg',
            'file_size_bytes' => 1024,
            'sha256_hash' => str_repeat('a', 64),
            'expires_at' => now()->subMinutes(10),
        ]);

        $this->get('/download/' . $record->token)->assertStatus(410);
    }

    public function test_spoofed_php_payload_with_jpg_extension_is_rejected(): void
    {
        $this->seed();
        $spoofed = UploadedFile::fake()->createWithContent('shell.jpg', '<?php echo "malicious"; ?>');

        $response = $this->postJson('/tools/image-compressor/run', [
            'file' => $spoofed,
        ]);

        $response->assertStatus(500);
    }
}
