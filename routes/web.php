<?php

use Illuminate\Support\Facades\Route;

// ==============================
// Student Controllers
// ==============================

use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\SkillController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\PortfolioController;
use App\Http\Controllers\Student\LeaderboardController;

// ==============================
// Admin Controllers
// ==============================

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;

// ==============================
// HOME
// ==============================

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ==============================
// STUDENT
// ==============================

Route::middleware([
    'auth',
    'student'
])->prefix('student')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('student.dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('student.profile');

    Route::post('/profile', [ProfileController::class, 'update'])
        ->name('student.profile.update');

    // Skill
    Route::get('/skills', [SkillController::class, 'index'])
        ->name('student.skills');

    Route::post('/skills', [SkillController::class, 'store'])
        ->name('student.skills.store');

    // Leaderboard
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])
        ->name('student.leaderboard');

    // ==========================
    // Certificate
    // ==========================

    Route::get('/certificates', [CertificateController::class, 'index'])
        ->name('student.certificates');

    Route::post('/certificates', [CertificateController::class, 'store'])
        ->name('student.certificates.store');

    Route::put('/certificates/{certificate}', [CertificateController::class, 'update'])
        ->name('student.certificates.update');

    Route::delete('/certificates/{certificate}', [CertificateController::class, 'destroy'])
        ->name('student.certificates.destroy');

    // ==========================
    // Portfolio
    // ==========================

    Route::get('/portfolios', [PortfolioController::class, 'index'])
        ->name('student.portfolios');

    Route::post('/portfolios', [PortfolioController::class, 'store'])
        ->name('student.portfolios.store');

    Route::put('/portfolios/{portfolio}', [PortfolioController::class, 'update'])
        ->name('student.portfolios.update');

    Route::delete('/portfolios/{portfolio}', [PortfolioController::class, 'destroy'])
        ->name('student.portfolios.destroy');

});

// ==============================
// ADMIN
// ==============================

Route::middleware([
    'auth',
    'admin'
])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // ==========================
    // Skill Verification
    // ==========================

    Route::get('/skills', [AdminSkillController::class, 'index'])
        ->name('admin.skills');

    Route::put('/skills/{skill}/verify', [AdminSkillController::class, 'verify'])
        ->name('admin.skills.verify');

    // ==========================
    // Certificate Verification
    // ==========================

    Route::get('/certificates', [AdminCertificateController::class, 'index'])
        ->name('admin.certificates');

    Route::put('/certificates/{certificate}/approve', [AdminCertificateController::class, 'approve'])
        ->name('admin.certificates.approve');

    Route::put('/certificates/{certificate}/reject', [AdminCertificateController::class, 'reject'])
        ->name('admin.certificates.reject');

});

// ==============================
// AUTH
// ==============================

require __DIR__.'/auth.php';