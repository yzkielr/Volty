<?php

use App\Http\Controllers\Auth\PelangganLoginController;
use App\Http\Controllers\JenisPelangganController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemakaianController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// --- 1. PUBLIC ROUTES ---
Route::get('/', [PembayaranController::class, 'index'])->name('public.history');

// --- 2. AUTH PELANGGAN (GUEST) ---
Route::get('/login-pelanggan', [PelangganLoginController::class, 'showLoginForm'])->name('pelanggan.login');
Route::post('/login-pelanggan', [PelangganLoginController::class, 'login'])->name('pelanggan.login.post');
Route::post('/logout-pelanggan', [PelangganLoginController::class, 'logout'])->name('pelanggan.logout');

// --- 3. DASHBOARD & TAGIHAN PELANGGAN (PRIVATE) ---
Route::middleware('auth:pelanggan')->group(function () {
    Route::get('/dashboard-pelanggan', [PembayaranController::class, 'dashboardPelanggan'])->name('pelanggan.dashboard');
    Route::post('/bayar-tagihan/{id}', [PembayaranController::class, 'bayarMandiri'])->name('pelanggan.bayar');
    
    // Rincian Tagihan Pelanggan (Gunakan URL unik agar tidak bentrok dengan Admin)
    Route::get('/pelanggan/rincian-tagihan/{pemakaian}', [PemakaianController::class, 'show'])->name('pelanggan.tagihan.show');

    Route::get('/forgot-password-pelanggan', [PelangganLoginController::class, 'showForgotPasswordForm'])->name('pelanggan.password.request');

 // Fitur Edit Profil
    Route::get('/pelanggan/profil', [App\Http\Controllers\User\ProfileController::class, 'edit'])
        ->name('pelanggan.profil.edit');
    Route::post('/pelanggan/profil', [App\Http\Controllers\User\ProfileController::class, 'update'])
        ->name('pelanggan.profil.update');

    // Fitur Ganti Tarif
    Route::get('/pelanggan/ganti-tarif', [App\Http\Controllers\User\ProfileController::class, 'indexTarif'])
        ->name('pelanggan.tarif.index');
    Route::post('/pelanggan/ganti-tarif', [App\Http\Controllers\User\ProfileController::class, 'updateTarif'])
        ->name('pelanggan.tarif.update');
});

// --- 4. ADMIN & PETUGAS ROUTES ---
Route::middleware('auth')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', function () {
        $totalUsers = \App\Models\User::count();
        $totalPelanggan = \App\Models\Pelanggan::count();
        $totalPemakaian = \App\Models\Pemakaian::sum('jumlah_pakai');
        $aktivitas = \App\Models\Pelanggan::latest()->take(5)->get();
        return view('dashboard', compact('totalUsers', 'totalPelanggan', 'totalPemakaian', 'aktivitas'));
    })->name('dashboard');

    // Profile Admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Master Data Pelanggan
    Route::resource('pelanggan', PelangganController::class);

    // Pembayaran & Search (Web/Admin)
    Route::get('/pembayaran/search', [PembayaranController::class, 'search'])->name('pembayaran.search');
    Route::post('/pembayaran/entry', [PembayaranController::class, 'entry'])->name('pembayaran.entry');
    Route::get('/pembayaran/{pemakaian}/receipt', [PembayaranController::class, 'generateReceipt'])->name('pembayaran.receipt');
    Route::get('/pembayaran/history/search', [PembayaranController::class, 'searchHistory'])->name('pembayaran.search.history');

    // ✅ Kelompok Petugas & Admin (View & Report)
    Route::middleware('role:admin|petugas')->group(function () {
        Route::get('/pemakaian', [PemakaianController::class, 'index'])->name('pemakaian.index');
        Route::get('/pemakaian/report/all', [PemakaianController::class, 'generateAllReport'])->name('pemakaian.report.all');
        Route::get('/pemakaian/report/filter', [PemakaianController::class, 'generateReport'])->name('pemakaian.report');
        Route::get('/pemakaian/{pemakaian}/pdf', [PemakaianController::class, 'pemakaianPdf'])->name('pemakaian.report.pdf');
    });

    // ✅ Kelompok Khusus Admin (CRUD)
    Route::middleware('role:admin')->group(function () {
        Route::get('/pemakaian/create', [PemakaianController::class, 'create'])->name('pemakaian.create');
        Route::post('/pemakaian', [PemakaianController::class, 'store'])->name('pemakaian.store');
        Route::get('/pemakaian/{pemakaian}/edit', [PemakaianController::class, 'edit'])->name('pemakaian.edit');
        Route::put('/pemakaian/{pemakaian}', [PemakaianController::class, 'update'])->name('pemakaian.update');
        Route::delete('/pemakaian/{pemakaian}', [PemakaianController::class, 'destroy'])->name('pemakaian.destroy');
        Route::get('/pemakaian/last-meter', [PemakaianController::class, 'getLastMeterAkhir'])->name('pemakaian.last-meter');
        Route::get('/pemakaian/show/{pemakaian}', [PemakaianController::class, 'show'])->name('pemakaian.show');
        
        Route::resource('users', UserController::class);
        Route::resource('tarif', TarifController::class);
        Route::resource('jenis_pelanggan', JenisPelangganController::class);
    });
});

require __DIR__ . '/auth.php';