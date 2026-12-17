<?php

use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DueController as AdminDueController;
use App\Http\Controllers\Admin\LetterRequestController as AdminLetterController;
use App\Http\Controllers\Admin\ResidentController;
use App\Http\Controllers\Admin\ResidentImportController;
use App\Http\Controllers\Auth\AuthActivationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ComplaintPhotoController;
use App\Http\Controllers\LetterPdfController;
use App\Http\Controllers\Warga\ComplaintController as WargaComplaintController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\DueController as WargaDueController;
use App\Http\Controllers\Warga\LetterRequestController as WargaLetterController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// {resident} hanya cocok dengan user ber-role warga
Route::bind('resident', fn (string $value) => User::warga()->findOrFail($value));

Route::view('/', 'landing')->name('home');

// ───────── Tamu (belum login) ─────────
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::prefix('aktivasi')
        ->name('activation.')
        ->controller(AuthActivationController::class)
        ->group(function () {
            Route::get('/', 'create')->name('create');
            Route::get('/verifikasi', 'showOtp')->name('otp');
            Route::get('/konfirmasi', 'showConfirmation')->name('confirm');

            Route::middleware('throttle:activation')->group(function () {
                Route::post('/', 'store')->name('store');
                Route::post('/kirim-ulang', 'resend')->name('resend');
                Route::post('/verifikasi', 'verify')->name('verify');
                Route::post('/konfirmasi', 'activate')->name('activate');
            });

            Route::post('/batal', 'cancel')->name('cancel');
        });
});

// ───────── Sudah login ─────────
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'warga.dashboard');
    })->name('dashboard');

    // Berkas yang dipakai bersama; otorisasi lewat Policy
    Route::get('/surat/{letter}/pdf', LetterPdfController::class)->name('letters.pdf');
    Route::get('/pengaduan/{complaint}/foto', ComplaintPhotoController::class)->name('complaints.photo');

    // ── Admin / Pengurus RT ──
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        // Warga
        Route::get('residents/import', [ResidentImportController::class, 'create'])->name('residents.import');
        Route::post('residents/import', [ResidentImportController::class, 'store'])->name('residents.import.store');
        Route::get('residents/import/template', [ResidentImportController::class, 'template'])->name('residents.import.template');
        Route::patch('residents/{resident}/toggle-active', [ResidentController::class, 'toggleActive'])->name('residents.toggle');
        Route::post('residents/{resident}/reset-claim', [ResidentController::class, 'resetClaim'])->name('residents.reset-claim');
        Route::resource('residents', ResidentController::class)->except('show');

        // Surat pengantar
        Route::get('letters', [AdminLetterController::class, 'index'])->name('letters.index');
        Route::get('letters/{letter}', [AdminLetterController::class, 'show'])->name('letters.show');
        Route::post('letters/{letter}/approve', [AdminLetterController::class, 'approve'])->name('letters.approve');
        Route::post('letters/{letter}/reject', [AdminLetterController::class, 'reject'])->name('letters.reject');

        // Pengaduan
        Route::get('complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::patch('complaints/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.status');

        // Iuran bulanan
        Route::post('dues/generate', [AdminDueController::class, 'generate'])->name('dues.generate');
        Route::post('dues/{due}/pay', [AdminDueController::class, 'pay'])->name('dues.pay');
        Route::post('dues/{due}/unpay', [AdminDueController::class, 'unpay'])->name('dues.unpay');
        Route::resource('dues', AdminDueController::class)->except('show');
    });

    // ── Warga ──
    Route::middleware('role:warga')->prefix('warga')->name('warga.')->group(function () {
        Route::get('/dashboard', WargaDashboardController::class)->name('dashboard');

        Route::resource('letters', WargaLetterController::class)->only(['index', 'create', 'store', 'show']);
        Route::resource('complaints', WargaComplaintController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('dues', [WargaDueController::class, 'index'])->name('dues.index');
    });
});