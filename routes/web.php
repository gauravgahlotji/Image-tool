<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Tools\ToolExecutionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/guides/{slug}', [HomeController::class, 'guide'])->name('guides.show');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');

// Legal & AdSense Readiness Pages
foreach (['about-us', 'contact-us', 'privacy-policy', 'terms-of-service', 'disclaimer', 'affiliate-disclosure', 'editorial-policy'] as $legalSlug) {
    Route::get('/' . $legalSlug, [HomeController::class, 'legal'])
        ->defaults('slug', $legalSlug)
        ->name('legal.' . str_replace('-', '_', $legalSlug));
}

Route::post('/contact-us', [HomeController::class, 'submitSupportTicket'])->name('contact.submit');

// Secure Expiring Download Token & Affiliate Click Redirect
Route::get('/download/{token}', [ToolExecutionController::class, 'download'])
    ->middleware('throttle:tool-processing')
    ->name('files.download');

Route::get('/go/{placement}', [HomeController::class, 'affiliateRedirect'])->name('affiliate.go');
