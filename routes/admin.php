<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
Route::get('/exams', [AdminDashboardController::class, 'exams'])->name('exams');
Route::post('/exams/store', [AdminDashboardController::class, 'storeExam'])->name('exams.store');
Route::get('/presets', [AdminDashboardController::class, 'presets'])->name('presets');
Route::post('/presets/{preset}/version', [AdminDashboardController::class, 'createPresetVersion'])->name('presets.version');
Route::post('/presets/{preset}/verify', [AdminDashboardController::class, 'verifyAndPublishPreset'])->name('presets.verify');
Route::get('/tools', [AdminDashboardController::class, 'tools'])->name('tools');
Route::post('/tools/{tool}/toggle', [AdminDashboardController::class, 'toggleTool'])->name('tools.toggle');
Route::get('/cms', [AdminDashboardController::class, 'cms'])->name('cms');
Route::post('/cms/{article}/publish', [AdminDashboardController::class, 'publishArticle'])->name('cms.publish');
Route::get('/payments', [AdminDashboardController::class, 'payments'])->name('payments');
Route::post('/payments/gateways/{gateway}', [AdminDashboardController::class, 'updateGateway'])->name('payments.gateway.update');
Route::post('/payments/{payment}/refund', [AdminDashboardController::class, 'issueRefund'])->name('payments.refund');
Route::get('/monetization', [AdminDashboardController::class, 'monetization'])->name('monetization');
Route::post('/monetization/ads/{placement}/toggle', [AdminDashboardController::class, 'toggleAdPlacement'])->name('ads.toggle');
Route::get('/security-logs', [AdminDashboardController::class, 'securityLogs'])->name('security.logs');
