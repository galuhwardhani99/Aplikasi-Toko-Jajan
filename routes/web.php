<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminTransaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/* ======================
    GUEST ROUTES
====================== */
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

/* ======================
    AUTH ROUTES
====================== */
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /* ======================
        ADMIN ROUTES
        (read-only transaksi)
    ====================== */
    Route::middleware('auth','role:admin')->group(function () {

        Route::resource('kategori', KategoriController::class);
        Route::resource('produk', ProdukController::class);

        // EXPORT PRODUK
        Route::get('produk/export/pdf', [ProdukController::class, 'exportPDF'])->name('produk.export.pdf');
        Route::get('produk/export/excel', [ProdukController::class, 'exportExcel'])->name('produk.export.excel');

        // EXPORT LAPORAN
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export/pdf', [LaporanController::class, 'exportPDF'])->name('laporan.export.pdf');
        Route::get('laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');

        // ===============================
        // 🔥 LIVE SEARCH PRODUK (AJAX)
        // ===============================
        Route::get('/produk/search', [ProdukController::class, 'search'])->name('produk.search');

        Route::get('/produk/live-search', [ProdukController::class, 'liveSearch'])
            ->name('produk.liveSearch');

        // TRANSAKSI ADMIN (read only)
        Route::prefix('admin')->group(function () {
            Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('admin.transaksi.index');
            Route::get('/transaksi/{transaksi}', [AdminTransaksiController::class, 'show'])->name('admin.transaksi.show');
        });
    });

    /* ======================
    KASIR ROUTES
====================== */
Route::middleware('auth', 'role:kasir')->group(function () {

    Route::get('view/kategori', function() {
        $kategoris = \App\Models\Kategori::withCount('produks')->latest()->get();
        return view('kasir.kategori.index', compact('kategoris'));
    })->name('view.kategori');

    Route::get('view/produk', function() {
        $produks = \App\Models\Produk::with('kategori')->latest()->get();
        return view('kasir.produk.index', compact('produks'));
    })->name('view.produk');

    // Transaksi kasir
    Route::resource('transaksi', TransaksiController::class)
        ->only(['index', 'create', 'store', 'show']);

    // 🟥 BATALKAN TRANSAKSI YANG SUDAH ADA
    Route::post('/transaksi/{transaksi}/cancel', [TransaksiController::class, 'cancel'])
    ->name('transaksi.cancel');
});

});