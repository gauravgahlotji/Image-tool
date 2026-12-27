<?php

use App\Http\Controllers\User\AccountController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
Route::post('/saved-exams', [AccountController::class, 'saveExam'])->name('exams.save');
Route::post('/favorites/{tool}', [AccountController::class, 'toggleFavorite'])->name('favorites.toggle');
Route::post('/tickets', [AccountController::class, 'createTicket'])->name('tickets.store');
Route::delete('/delete-account', [AccountController::class, 'requestDeletion'])->name('delete');
