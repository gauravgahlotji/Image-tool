<?php

namespace App\Modules\CMS\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaLibrary;
use App\Models\Redirect;
use App\Modules\CMS\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaAdminController extends Controller
{
    public function __construct(private readonly MediaLibraryService $mediaService)
    {
    }

    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $items = MediaLibrary::query()
            ->when($query !== '', fn ($q) => $q->where('original_name', 'like', "%{$query}%")->orWhere('alt_text', 'like', "%{$query}%"))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderByDesc('id')
            ->get();

        return view('cms.admin.media.index', [
            'items' => $items,
            'unusedItems' => $this->mediaService->detectUnusedMedia(),
            'redirects' => Redirect::orderByDesc('id')->get(),
        ]);
    }

    public function upload(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'file', 'max:5120'],
            'category' => ['nullable', 'string', 'max:60'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $this->mediaService->uploadPublicImage(
            $request->file('image'),
            $data['category'] ?? 'general',
            $data['alt_text'] ?? null,
            $request->user()
        );

        return back()->with('status', 'Image validated and added to Central Media Library.');
    }

    public function update(MediaLibrary $media, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
        ]);

        $media->update($data);
        return back()->with('status', 'Media details updated.');
    }

    public function destroy(MediaLibrary $media): RedirectResponse
    {
        if (Storage::disk($media->disk)->exists($media->file_path)) {
            Storage::disk($media->disk)->delete($media->file_path);
        }
        $media->delete();
        return back()->with('status', 'Media item removed.');
    }

    public function storeRedirect(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'source_path' => ['required', 'string', 'max:255', 'unique:redirects,source_path'],
            'target_url' => ['required', 'string', 'max:500'],
            'status_code' => ['required', 'in:301,302'],
        ]);

        Redirect::create([
            'source_path' => '/' . ltrim($data['source_path'], '/'),
            'target_url' => $data['target_url'],
            'status_code' => (int) $data['status_code'],
            'is_active' => true,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('status', 'URL redirect rule saved.');
    }
}
