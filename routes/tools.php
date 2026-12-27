<?php

use App\Http\Controllers\Tools\ToolExecutionController;
use Illuminate\Support\Facades\Route;

Route::prefix('tools')->name('tools.')->group(function () {
    Route::get('/', [ToolExecutionController::class, 'index'])->name('index');
    Route::get('/{slug}', [ToolExecutionController::class, 'show'])->name('show');
    Route::post('/{slug}/run', [ToolExecutionController::class, 'execute'])
        ->middleware('throttle:tool-processing')
        ->name('run');
});
