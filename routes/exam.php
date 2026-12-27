<?php

use App\Http\Controllers\Exam\ExamWorkflowController;
use Illuminate\Support\Facades\Route;

Route::prefix('exams')->name('exams.')->group(function () {
    Route::get('/', [ExamWorkflowController::class, 'index'])->name('index');
    Route::get('/search', [ExamWorkflowController::class, 'search'])->name('search');
    Route::get('/api/board/{board}/exams', [ExamWorkflowController::class, 'examsByBoard'])->name('api.board_exams');
    Route::get('/api/exam/{exam}/sessions', [ExamWorkflowController::class, 'sessionsByExam'])->name('api.exam_sessions');
    Route::get('/api/preset/{session}/{documentType}', [ExamWorkflowController::class, 'resolvePreset'])->name('api.preset');
    Route::post('/process', [ExamWorkflowController::class, 'processUpload'])
        ->middleware('throttle:tool-processing')
        ->name('process');
    Route::get('/{slug}', [ExamWorkflowController::class, 'show'])->name('show');
});
