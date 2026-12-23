<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\MoodController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProPanelController;
use App\Http\Controllers\PublicDataController;
use Illuminate\Support\Facades\Route;

// ============================================================
// Halaman (Blade)
// ============================================================
Route::get('/', [AuthController::class, 'showLanding'])->name('landing');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::middleware('auth')->group(function () {
    Route::get('/beranda', [PageController::class, 'beranda'])->name('beranda');
    Route::get('/mood', [PageController::class, 'mood'])->name('mood');
    Route::get('/journal', [PageController::class, 'journal'])->name('journal');
    Route::get('/relaxation', [PageController::class, 'relaxation'])->name('relaxation');
    Route::get('/edukasi', [PageController::class, 'edukasi'])->name('edukasi');
    Route::get('/bantuan', [PageController::class, 'bantuan'])->name('bantuan');
    Route::get('/profile', [PageController::class, 'profile'])->name('profile');
});

Route::middleware(['auth', 'role:pro'])->group(function () {
    Route::get('/tenaga-medis', [PageController::class, 'tenagaMedis'])->name('tenaga-medis');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [PageController::class, 'admin'])->name('admin');
});

// Redirect URL lama (.html) ke route baru
$legacyPages = [
    'index.html' => '/',
    'login.html' => '/login',
    'register.html' => '/register',
    'beranda.html' => '/beranda',
    'mood.html' => '/mood',
    'journal.html' => '/journal',
    'relaxation.html' => '/relaxation',
    'edukasi.html' => '/edukasi',
    'bantuan.html' => '/bantuan',
    'profile.html' => '/profile',
    'tenaga-medis.html' => '/tenaga-medis',
    'admin.html' => '/admin',
];
foreach ($legacyPages as $legacy => $target) {
    Route::get('/' . $legacy, fn () => redirect($target));
}

// ============================================================
// API (session + CSRF)
// ============================================================
Route::prefix('api')->group(function () use ($legacyPages) {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);

    // Publik (hanya butuh sesi login untuk data pribadi)
    Route::get('/professionals', [PublicDataController::class, 'professionals']);
    Route::get('/sessions', [PublicDataController::class, 'sessions']);

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        Route::put('/profile', [ProfileController::class, 'update']);

        Route::get('/moods', [MoodController::class, 'index']);
        Route::post('/moods', [MoodController::class, 'store']);

        Route::get('/journals', [JournalController::class, 'index']);
        Route::post('/journals', [JournalController::class, 'store']);
        Route::delete('/journals/{journal}', [JournalController::class, 'destroy']);

        Route::get('/articles', [ArticleController::class, 'index']);
        Route::get('/articles/{article}', [ArticleController::class, 'show']);

        Route::post('/consultations', [ConsultationController::class, 'store']);
        Route::get('/consultations/latest', [ConsultationController::class, 'latest']);
    });

    // Panel Tenaga Medis
    Route::middleware(['auth', 'role:pro'])->prefix('pro')->group(function () {
        Route::get('/profile', [ProPanelController::class, 'profile']);
        Route::put('/profile', [ProPanelController::class, 'updateProfile']);
        Route::get('/availability', [ProPanelController::class, 'availability']);
        Route::put('/availability', [ProPanelController::class, 'updateAvailability']);
        Route::get('/consultations', [ProPanelController::class, 'consultations']);
        Route::patch('/consultations/{consultation}/status', [ProPanelController::class, 'updateConsultationStatus']);

        Route::get('/articles', [ProPanelController::class, 'articles']);
        Route::post('/articles', [ProPanelController::class, 'storeArticle']);
        Route::put('/articles/{article}', [ProPanelController::class, 'updateArticle']);
        Route::delete('/articles/{article}', [ProPanelController::class, 'destroyArticle']);
    });

    // Panel Admin
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
        Route::get('/overview', [AdminController::class, 'overview']);

        Route::get('/articles', [AdminController::class, 'articles']);
        Route::patch('/articles/{article}/validate', [AdminController::class, 'toggleArticleValidation']);

        Route::get('/mothers', [AdminController::class, 'mothers']);
        Route::put('/mothers/{user}', [AdminController::class, 'updateMother']);

        Route::get('/payments', [AdminController::class, 'payments']);
        Route::patch('/payments/{consultation}/verify', [AdminController::class, 'togglePaymentVerification']);

        Route::get('/sessions', [AdminController::class, 'sessions']);
        Route::post('/sessions', [AdminController::class, 'storeSession']);
        Route::put('/sessions/{session}', [AdminController::class, 'updateSession']);
        Route::delete('/sessions/{session}', [AdminController::class, 'destroySession']);

        Route::get('/reminders', [AdminController::class, 'reminders']);
        Route::post('/reminders', [AdminController::class, 'storeReminder']);
        Route::put('/reminders/{reminder}', [AdminController::class, 'updateReminder']);
        Route::delete('/reminders/{reminder}', [AdminController::class, 'destroyReminder']);

        Route::get('/professionals', [AdminController::class, 'professionals']);
        Route::post('/professionals', [AdminController::class, 'storeProfessional']);
        Route::put('/professionals/{professional}', [AdminController::class, 'updateProfessional']);
        Route::delete('/professionals/{professional}', [AdminController::class, 'destroyProfessional']);
        Route::patch('/professionals/{professional}/verify', [AdminController::class, 'toggleProfessionalVerification']);
    });
});
