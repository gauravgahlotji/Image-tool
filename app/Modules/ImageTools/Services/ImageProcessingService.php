<?php

namespace App\Modules\ImageTools\Services;

use App\Models\ExamPreset;
use App\Models\TemporaryFile;
use App\Services\Files\SecureFileService;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ImageProcessingService
{
    public function __construct(private readonly SecureFileService $files)
    {
    }

    /**
     * Process an uploaded image according to explicit dimensions/size or a verified ExamPreset.
     * Never alters identity or applies beauty/face manipulation.
     *
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    public function process(TemporaryFile $sourceRecord, array $options, ?ExamPreset $preset = null): array
    {
        if ($preset && $preset->processing_mode === 'live_capture_required') {
            throw new RuntimeException('This examination requires live webcam capture on the official portal. Uploaded photograph replacement is not permitted.');
        }

        $absolutePath = Storage::disk($sourceRecord->disk)->path($sourceRecord->stored_path);
        $rawBytes = file_get_contents($absolutePath);
        if ($rawBytes === false) {
            throw new RuntimeException('Unable to read uploaded image from private storage.');
        }

        $src = @imagecreatefromstring($rawBytes);
        if ($src === false) {
            throw new RuntimeException('Corrupted or unsupported image stream.');
        }

        $origW = imagesx($src);
        $origH = imagesy($src);

        // Optional crop (only when permitted by exam preset)
        $cropX = max(0, (int) ($options['crop_x'] ?? 0));
        $cropY = max(0, (int) ($options['crop_y'] ?? 0));
        $cropW = (int) ($options['crop_w'] ?? $origW);
        $cropH = (int) ($options['crop_h'] ?? $origH);

        if ($preset && $preset->currentVersion?->rule && !$preset->currentVersion->rule->allow_manual_crop) {
            $cropX = 0;
            $cropY = 0;
            $cropW = $origW;
            $cropH = $origH;
        }

        $cropW = max(1, min($origW - $cropX, $cropW));
        $cropH = max(1, min($origH - $cropY, $cropH));

        $targetW = (int) ($options['target_width'] ?? $cropW);
        $targetH = (int) ($options['target_height'] ?? $cropH);
        $format = strtolower((string) ($options['format'] ?? 'jpg'));
        $minKb = isset($options['min_kb']) ? (int) $options['min_kb'] : null;
        $maxKb = isset($options['max_kb']) ? (int) $options['max_kb'] : null;
        $dpi = isset($options['dpi']) ? (int) $options['dpi'] : null;

        if ($preset && $preset->currentVersion?->rule) {
            $rule = $preset->currentVersion->rule;
            $targetW = $this->clampDimension($targetW, $rule->min_width_px, $rule->max_width_px);
            $targetH = $this->clampDimension($targetH, $rule->min_height_px, $rule->max_height_px);
            $minKb = $rule->min_file_size_kb ?? $minKb;
            $maxKb = $rule->max_file_size_kb ?? $maxKb;
            $dpi = $rule->dpi_required ?? $dpi;
            $allowed = $rule->allowed_formats ?? ['jpg'];
            if (!in_array($format, $allowed, true)) {
                $format = $allowed[0] ?? 'jpg';
            }
        }

        $dst = imagecreatetruecolor($targetW, $targetH);
        if ($dst === false) {
            imagedestroy($src);
            throw new RuntimeException('Failed to allocate image canvas.');
        }

        // Preserve clean white background when converting transparent PNGs to JPG
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);

        $qualityUsed = (int) ($options['quality'] ?? 90);
        $qualityWarning = null;
        $binary = $this->encodeWithTargetSize($dst, $format, $minKb, $maxKb, $qualityUsed, $qualityWarning);

        if (($format === 'jpg' || $format === 'jpeg') && $dpi && $dpi > 0) {
            $binary = $this->injectJpegDpi($binary, $dpi);
        }

        imagedestroy($src);
        imagedestroy($dst);

        $sizeKb = round(strlen($binary) / 1024, 2);
        $mime = match ($format) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        $validationStatus = 'pass';
        if ($qualityWarning !== null) {
            $validationStatus = 'quality_warning';
        } elseif (($minKb && $sizeKb < $minKb) || ($maxKb && $sizeKb > $maxKb)) {
            $validationStatus = 'size_out_of_range';
        }

        $outputRecord = $this->files->createOutputRecord(
            $binary,
            'processed_' . pathinfo($sourceRecord->original_filename, PATHINFO_FILENAME) . '.' . ($format === 'jpeg' ? 'jpg' : $format),
            $mime,
            $preset ? 'exam_preset_output' : 'image_tool_output',
            $sourceRecord->user_id
        );

        return [
            'valid' => true,
            'output_token' => $outputRecord->token,
            'download_expires_at' => $outputRecord->expires_at->toIso8601String(),
            'width_px' => $targetW,
            'height_px' => $targetH,
            'file_size_kb' => $sizeKb,
            'format' => strtoupper($format),
            'dpi' => $dpi,
            'quality_used' => $qualityUsed,
            'validation_status' => $validationStatus,
            'quality_warning' => $qualityWarning,
        ];
    }

    private function encodeWithTargetSize(
        \GdImage $img,
        string $format,
        ?int $minKb,
        ?int $maxKb,
        int &$qualityUsed,
        ?string &$warning
    ): string {
        if ($format === 'png') {
            ob_start();
            imagepng($img, null, 6);
            return (string) ob_get_clean();
        }

        $low = 20;
        $high = 96;
        $bestBinary = $this->encodeLossy($img, $format, $qualityUsed);

        if ($maxKb === null && $minKb === null) {
            return $bestBinary;
        }

        // Binary search quality to land inside [minKb, maxKb]
        for ($i = 0; $i < 8; $i++) {
            $mid = (int) floor(($low + $high) / 2);
            $candidate = $this->encodeLossy($img, $format, $mid);
            $kb = strlen($candidate) / 1024;

            if ($maxKb !== null && $kb > $maxKb) {
                $high = $mid - 1;
            } elseif ($minKb !== null && $kb < $minKb) {
                $low = $mid + 1;
                $bestBinary = $candidate;
                $qualityUsed = $mid;
            } else {
                $bestBinary = $candidate;
                $qualityUsed = $mid;
                break;
            }
            $bestBinary = $candidate;
            $qualityUsed = $mid;
        }

        if ($qualityUsed < 35) {
            $warning = 'Target KB limit is tight for this resolution. Reducing further may cause visible pixelation; consider uploading a clearer source image.';
        }

        return $bestBinary;
    }

    private function encodeLossy(\GdImage $img, string $format, int $quality): string
    {
        ob_start();
        if ($format === 'webp' && function_exists('imagewebp')) {
            imagewebp($img, null, $quality);
        } else {
            imagejpeg($img, null, $quality);
        }
        return (string) ob_get_clean();
    }

    private function injectJpegDpi(string $binary, int $dpi): string
    {
        if (strlen($binary) < 20 || substr($binary, 6, 4) !== 'JFIF') {
            return $binary;
        }
        $dpiBytes = pack('Cnn', 1, $dpi, $dpi);
        return substr_replace($binary, $dpiBytes, 13, 5);
    }

    private function clampDimension(int $value, ?int $min, ?int $max): int
    {
        if ($min !== null && $value < $min) {
            return $min;
        }
        if ($max !== null && $value > $max) {
            return $max;
        }
        return max(16, $value);
    }
}
