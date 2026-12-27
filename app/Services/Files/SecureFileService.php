<?php

namespace App\Services\Files;

use App\Models\TemporaryFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class SecureFileService
{
    private const ALLOWED_MAGIC_SIGNATURES = [
        'image/jpeg' => ["\xFF\xD8\xFF"],
        'image/png' => ["\x89\x50\x4E\x47\x0D\x0A\x1A\x0A"],
        'image/webp' => ['RIFF'],
        'application/pdf' => ['%PDF-'],
    ];

    public function storeTemporaryUpload(
        UploadedFile $file,
        string $purpose,
        array $allowedMimes,
        int $maxMegabytes,
        ?int $userId = null,
        bool $userConsentedSave = false
    ): TemporaryFile {
        $sizeBytes = $file->getSize() ?: 0;
        $maxBytes = $maxMegabytes * 1024 * 1024;

        if ($sizeBytes <= 0 || $sizeBytes > $maxBytes) {
            throw new RuntimeException("File exceeds maximum allowed limit of {$maxMegabytes} MB.");
        }

        $realPath = $file->getRealPath();
        if (!$realPath || !is_file($realPath)) {
            throw new RuntimeException('Uploaded file stream could not be verified.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($realPath) ?: '';

        if (!in_array($detectedMime, $allowedMimes, true)) {
            throw new RuntimeException("Unsupported or mismatched file MIME type [{$detectedMime}].");
        }

        $this->assertMagicBytes($realPath, $detectedMime);

        $extension = $this->safeExtensionFromMime($detectedMime);
        $randomName = Str::uuid()->toString() . '.' . $extension;
        $disk = 'temporary_processing';
        $relativePath = date('Y/m/d') . '/' . $randomName;

        Storage::disk($disk)->put($relativePath, file_get_contents($realPath));

        $retentionMinutes = (int) config('tools.default_limits.temp_retention_minutes', 45);

        return TemporaryFile::create([
            'token' => Str::uuid()->toString(),
            'user_id' => $userId,
            'disk' => $disk,
            'stored_path' => $relativePath,
            'original_filename' => Str::limit(basename($file->getClientOriginalName()), 240, ''),
            'mime_type' => $detectedMime,
            'file_size_bytes' => $sizeBytes,
            'sha256_hash' => hash_file('sha256', $realPath),
            'purpose' => $purpose,
            'user_consented_save' => $userConsentedSave,
            'expires_at' => now()->addMinutes($retentionMinutes),
        ]);
    }

    public function createOutputRecord(
        string $binaryContents,
        string $originalName,
        string $mimeType,
        string $purpose,
        ?int $userId = null
    ): TemporaryFile {
        $ext = $this->safeExtensionFromMime($mimeType);
        $randomName = Str::uuid()->toString() . '.' . $ext;
        $disk = 'processed_outputs';
        $relativePath = date('Y/m/d') . '/' . $randomName;

        Storage::disk($disk)->put($relativePath, $binaryContents);

        $ttlMinutes = (int) config('tools.default_limits.download_token_ttl_minutes', 30);

        return TemporaryFile::create([
            'token' => Str::uuid()->toString(),
            'user_id' => $userId,
            'disk' => $disk,
            'stored_path' => $relativePath,
            'original_filename' => $originalName,
            'mime_type' => $mimeType,
            'file_size_bytes' => strlen($binaryContents),
            'sha256_hash' => hash('sha256', $binaryContents),
            'purpose' => $purpose,
            'user_consented_save' => false,
            'expires_at' => now()->addMinutes($ttlMinutes),
        ]);
    }

    public function purgeExpiredFiles(): int
    {
        $expired = TemporaryFile::whereNull('purged_at')
            ->where('user_consented_save', false)
            ->where('expires_at', '<=', now())
            ->get();

        $count = 0;
        foreach ($expired as $record) {
            if (Storage::disk($record->disk)->exists($record->stored_path)) {
                Storage::disk($record->disk)->delete($record->stored_path);
            }
            $record->update(['purged_at' => now()]);
            $count++;
        }

        return $count;
    }

    private function assertMagicBytes(string $path, string $mime): void
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Unable to inspect file signature.');
        }

        $header = fread($handle, 16) ?: '';
        fclose($handle);

        $signatures = self::ALLOWED_MAGIC_SIGNATURES[$mime] ?? [];
        foreach ($signatures as $sig) {
            if (str_starts_with($header, $sig)) {
                return;
            }
        }

        throw new RuntimeException("File binary signature does not match declared type [{$mime}].");
    }

    private function safeExtensionFromMime(string $mime): string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            default => 'bin',
        };
    }
}
