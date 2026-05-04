<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SecretaryController;
use Illuminate\Support\Facades\Route;

// ── Auth ───────────────────────────────────────────────────────────────────
Route::get('/',        fn() => redirect()->route('login'));
Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Admin routes ───────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/letters',                    [AdminController::class, 'letterIndex'])->name('letters.index');
    Route::get('/letters/{letter}',           [AdminController::class, 'letterShow'])->name('letters.show');
    Route::post('/letters/{letter}/decide',   [AdminController::class, 'letterDecide'])->name('letters.decide');
    Route::post('/letters/{letter}/progress', [AdminController::class, 'letterUpdateProgress'])->name('letters.progress');
    Route::get('/letters/{letter}/download',  [AdminController::class, 'downloadPdf'])->name('letters.download');
    Route::delete('/letters/{letter}',        [AdminController::class, 'letterDestroy'])->name('letters.destroy');

    Route::get('/users',                [AdminController::class, 'userIndex'])->name('users.index');
    Route::post('/users/{user}/toggle', [AdminController::class, 'userToggleActive'])->name('users.toggle');
});

// ── Secretary routes ───────────────────────────────────────────────────────
Route::prefix('secretary')->name('secretary.')->middleware(['auth', 'role:secretary'])->group(function () {

    Route::get('/dashboard', [SecretaryController::class, 'dashboard'])->name('dashboard');

    Route::get('/letters/submit',            [SecretaryController::class, 'create'])->name('letters.create');
    Route::post('/letters',                  [SecretaryController::class, 'store'])->name('letters.store');
    Route::get('/letters/{letter}',          [SecretaryController::class, 'show'])->name('letters.show');
    Route::get('/letters/{letter}/download', [SecretaryController::class, 'downloadPdf'])->name('letters.download');

    Route::delete('/letters/{letter}',        [SecretaryController::class, 'destroy'])->name('letters.destroy');

    Route::get('/notifications',           [SecretaryController::class, 'notifications'])->name('notifications');
    Route::get('/notifications/{id}/read', [SecretaryController::class, 'markNotificationRead'])->name('notifications.read');
});
