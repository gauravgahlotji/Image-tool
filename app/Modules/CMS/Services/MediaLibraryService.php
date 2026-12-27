<?php

namespace App\Modules\CMS\Services;

use App\Models\BlogAuthor;
use App\Models\BlogPost;
use App\Models\MediaLibrary;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SeoMetadata;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaLibraryService
{
    private const ALLOWED_PUBLIC_MIMES = [
        'image/jpeg' => "\xFF\xD8\xFF",
        'image/png' => "\x89\x50\x4E\x47\x0D\x0A\x1A\x0A",
        'image/webp' => 'RIFF',
    ];

    public function uploadPublicImage(
        UploadedFile $file,
        string $category = 'general',
        ?string $altText = null,
        ?User $actor = null
    ): MediaLibrary {
        $sizeBytes = $file->getSize() ?: 0;
        if ($sizeBytes <= 0 || $sizeBytes > 5 * 1024 * 1024) {
            throw new RuntimeException('Media library images must be between 1 byte and 5 MB.');
        }

        $realPath = $file->getRealPath();
        if (!$realPath || !is_file($realPath)) {
            throw new RuntimeException('Uploaded media stream could not be read.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($realPath) ?: '';
        if (!array_key_exists($mime, self::ALLOWED_PUBLIC_MIMES)) {
            throw new RuntimeException("Unsupported public media type [{$mime}]. Only JPG, PNG, and WebP images are permitted.");
        }

        $handle = fopen($realPath, 'rb');
        $header = $handle ? (fread($handle, 16) ?: '') : '';
        if ($handle) {
            fclose($handle);
        }

        if (!str_starts_with($header, self::ALLOWED_PUBLIC_MIMES[$mime])) {
            throw new RuntimeException('Uploaded image failed binary signature validation.');
        }

        $dimensions = @getimagesize($realPath) ?: [null, null];
        $ext = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $relativePath = 'media/' . date('Y/m') . '/' . Str::uuid()->toString() . '.' . $ext;
        Storage::disk('public')->put($relativePath, file_get_contents($realPath));

        return MediaLibrary::create([
            'media_uuid' => Str::uuid()->toString(),
            'disk' => 'public',
            'file_path' => $relativePath,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 200, ''),
            'mime_type' => $mime,
            'file_size_bytes' => $sizeBytes,
            'width_px' => $dimensions[0],
            'height_px' => $dimensions[1],
            'alt_text' => $altText ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'category' => Str::slug($category) ?: 'general',
            'sha256_hash' => hash_file('sha256', $realPath),
            'uploaded_by' => $actor?->id,
        ]);
    }

    public function detectUnusedMedia(): Collection
    {
        $usedIds = collect()
            ->merge(Page::whereNotNull('featured_media_id')->pluck('featured_media_id'))
            ->merge(BlogPost::whereNotNull('featured_media_id')->pluck('featured_media_id'))
            ->merge(BlogAuthor::whereNotNull('avatar_media_id')->pluck('avatar_media_id'))
            ->merge(SeoMetadata::whereNotNull('og_media_id')->pluck('og_media_id'))
            ->unique()
            ->values();

        $sectionJson = PageSection::pluck('block_data')->map(fn ($d) => json_encode($d))->implode(' ');

        return MediaLibrary::whereNotIn('id', $usedIds)
            ->get()
            ->filter(fn (MediaLibrary $item) => !str_contains($sectionJson, '"media_id":' . $item->id))
            ->values();
    }
}
