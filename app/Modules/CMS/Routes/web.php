<?php

use App\Modules\CMS\Http\Controllers\Admin\BlogAdminController;
use App\Modules\CMS\Http\Controllers\Admin\DesignBuilderController;
use App\Modules\CMS\Http\Controllers\Admin\MediaAdminController;
use App\Modules\CMS\Http\Controllers\Admin\MenuAdminController;
use App\Modules\CMS\Http\Controllers\Admin\PageAdminController;
use App\Modules\CMS\Http\Controllers\Public\BlogPublicController;
use App\Modules\CMS\Http\Controllers\Public\PagePublicController;
use Illuminate\Support\Facades\Route;

// Public CMS Pages & Blog Routes (Preserving all existing routes)
Route::get('/p/{slug}', [PagePublicController::class, 'show'])->name('cms.page.show');
Route::get('/blog', [BlogPublicController::class, 'index'])->name('cms.blog.index');
Route::get('/blog/{slug}', [BlogPublicController::class, 'show'])->name('cms.blog.show');
Route::post('/blog/{post}/comments', [BlogPublicController::class, 'storeComment'])
    ->middleware('throttle:tool-processing')
    ->name('cms.blog.comments.store');

// Admin CMS Suite Routes (/admin/pages, /admin/menus, /admin/design, /admin/blog, /admin/media)
Route::middleware(['auth', 'role:super_admin,admin,content_editor,moderator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // 1. Dynamic Pages & Visual Drag-and-Drop Page Builder
        Route::get('/pages', [PageAdminController::class, 'index'])->name('pages.index');
        Route::post('/pages', [PageAdminController::class, 'store'])->name('pages.store');
        Route::get('/pages/{page}/builder', [PageAdminController::class, 'builder'])->name('pages.builder');
        Route::put('/pages/{page}', [PageAdminController::class, 'update'])->name('pages.update');
        Route::delete('/pages/{page}', [PageAdminController::class, 'destroy'])->name('pages.destroy');
        Route::post('/pages/{page}/duplicate', [PageAdminController::class, 'duplicate'])->name('pages.duplicate');
        Route::post('/pages/{page}/sections', [PageAdminController::class, 'saveSections'])->name('pages.sections.save');
        Route::post('/pages/reorder', [PageAdminController::class, 'reorder'])->name('pages.reorder');
        Route::post('/pages/{page}/revisions/{revision}/restore', [PageAdminController::class, 'restoreRevision'])->name('pages.revisions.restore');
        Route::get('/pages/{page}/preview', [PageAdminController::class, 'preview'])->name('pages.preview');

        // 2. Dynamic Navigation Manager
        Route::get('/menus', [MenuAdminController::class, 'index'])->name('menus.index');
        Route::post('/menus', [MenuAdminController::class, 'storeMenu'])->name('menus.store');
        Route::post('/menus/{menu}/items', [MenuAdminController::class, 'storeItem'])->name('menus.items.store');
        Route::put('/menus/items/{item}', [MenuAdminController::class, 'updateItem'])->name('menus.items.update');
        Route::delete('/menus/items/{item}', [MenuAdminController::class, 'destroyItem'])->name('menus.items.destroy');
        Route::post('/menus/{menu}/reorder', [MenuAdminController::class, 'reorderItems'])->name('menus.reorder');

        // 3. Global Header, Footer, Sidebar & Homepage Design Builder
        Route::get('/design', [DesignBuilderController::class, 'index'])->name('design.index');
        Route::put('/design/{section}', [DesignBuilderController::class, 'update'])->name('design.update');

        // 4. Complete Blog CMS & Moderation
        Route::get('/blog', [BlogAdminController::class, 'index'])->name('blog.index');
        Route::post('/blog/posts', [BlogAdminController::class, 'storePost'])->name('blog.posts.store');
        Route::put('/blog/posts/{post}', [BlogAdminController::class, 'updatePost'])->name('blog.posts.update');
        Route::delete('/blog/posts/{post}', [BlogAdminController::class, 'destroyPost'])->name('blog.posts.destroy');
        Route::post('/blog/categories', [BlogAdminController::class, 'storeCategory'])->name('blog.categories.store');
        Route::post('/blog/comments/{comment}/moderate', [BlogAdminController::class, 'moderateComment'])->name('blog.comments.moderate');

        // 5. Central Media Library & Redirects
        Route::get('/media', [MediaAdminController::class, 'index'])->name('media.index');
        Route::post('/media/upload', [MediaAdminController::class, 'upload'])->name('media.upload');
        Route::put('/media/{media}', [MediaAdminController::class, 'update'])->name('media.update');
        Route::delete('/media/{media}', [MediaAdminController::class, 'destroy'])->name('media.destroy');
        Route::post('/redirects', [MediaAdminController::class, 'storeRedirect'])->name('redirects.store');
    });
