<?php

use Illuminate\Support\Facades\Route;

/* ===================== CONTROLLERS ===================== */
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PoinTransaksiController;
use App\Http\Controllers\LoyaltyProgramController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganProfileController;
use App\Http\Controllers\Pelanggan\LoyaltyProgramController as PelangganLoyaltyProgramController;



/* ============================================================== */
/*                         ROOT REDIRECT                          */
/* ============================================================== */
Route::get('/', function () {

    if (auth()->guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->guard('pelanggan')->check()) {
        return redirect()->route('pelanggan.dashboard');
    }

    return redirect()->route('login');
});


/* ============================================================== */
/*                        AUTH (SMART LOGIN)                      */
/* ============================================================== */
Route::middleware('guest')->group(function () {

    Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'smartLogin'])->name('login.post');

    Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});
/* ===================== LOGIN PELANGGAN ===================== */
Route::get('/pelanggan/login', [LoginController::class, 'showLogin'])
    ->name('pelanggan.login');

Route::post('/pelanggan/login', [LoginController::class, 'smartLogin'])
    ->name('pelanggan.login.post');

/* LOGOUT */
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/* ============================================================== */
/*                         ADMIN SECTION                          */
/* ============================================================== */
Route::middleware(['auth:admin', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /* ================= DASHBOARD ================= */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // ✅ SATU-SATUNYA FILTER DASHBOARD (HARIAN)
        Route::get('/dashboard/filter', [DashboardController::class, 'filterHari'])
            ->name('dashboard.filter');


        /* ================= RESERVASI ================= */
        Route::prefix('reservasi')->name('reservasi.')->group(function () {

            Route::get('/', [ReservasiController::class, 'index'])
                ->name('index');

            Route::get('/detail/{id}', [ReservasiController::class, 'detail'])
                ->name('detail');

            Route::get('/filter', [ReservasiController::class, 'index'])
                ->name('filter');

            Route::patch('/{id}/status', [ReservasiController::class, 'setStatus'])
                ->name('status');
        });


        /* ================= LAYANAN ================= */
        Route::prefix('layanan')->name('layanan.')->group(function () {

            Route::get('/', [LayananController::class, 'index'])
                ->name('index');

            Route::get('/create', [LayananController::class, 'create'])
                ->name('create');

            Route::post('/store', [LayananController::class, 'store'])
                ->name('store');

            Route::get('/edit/{layanan}', [LayananController::class, 'edit'])
                ->name('edit');

            Route::put('/update/{layanan}', [LayananController::class, 'update'])
                ->name('update');

            Route::delete('/delete/{layanan}', [LayananController::class, 'destroy'])
                ->name('destroy');
        });


        /* ================= PELANGGAN ================= */
        Route::prefix('pelanggan')->name('pelanggan.')->group(function () {

            Route::get('/', [PelangganController::class, 'index'])
                ->name('index');

            Route::get('/create', [PelangganController::class, 'create'])
                ->name('create');

            Route::post('/store', [PelangganController::class, 'store'])
                ->name('store');

            Route::get('/edit/{id}', [PelangganController::class, 'edit'])
                ->name('edit');

            Route::put('/update/{id}', [PelangganController::class, 'update'])
                ->name('update');

            Route::delete('/delete/{id}', [PelangganController::class, 'destroy'])
                ->name('destroy');
        });


        /* ================= LOYALTY PROGRAM ================= */
        Route::prefix('loyalty')->name('loyalty.')->group(function () {

            Route::get('/', [LoyaltyProgramController::class, 'index'])
                ->name('index');

            Route::post('/store', [LoyaltyProgramController::class, 'store'])
                ->name('store');

            Route::put('/update/{id}', [LoyaltyProgramController::class, 'update'])
                ->name('update');

            Route::delete('/destroy/{id}', [LoyaltyProgramController::class, 'destroy'])
                ->name('destroy');
        });


        /* ===================== POIN TRANSAKSI ===================== */
        Route::prefix('poin')->name('poin.')->group(function () {

            // Rekap & Detail
            Route::get('/rekap', [PoinTransaksiController::class, 'rekap'])
                ->name('rekap');

            Route::get('/detail/{id}', [PoinTransaksiController::class, 'detail'])
                ->name('detail');

            // Walk-in
            Route::post('/walkin', [PoinTransaksiController::class, 'addWalkIn'])
                ->name('walkin');

            // Penukaran
            Route::get('/penukaran', [PoinTransaksiController::class, 'riwayatPenukaran'])
                ->name('penukaran');

            Route::post('/penukaran', [PoinTransaksiController::class, 'tukarPoin'])
                ->name('penukaran.store');
        });


   /* ============================================================
 | LAPORAN
 | Prefix : /admin/laporan/*
 | Name   : admin.laporan.*
 ============================================================ */
Route::prefix('laporan')->name('laporan.')->group(function () {

    /* ========================================================
     | LAPORAN RESERVASI
     ======================================================== */

    // Tampil harian
    Route::get('/reservasi/harian', [LaporanController::class, 'reservasiHarian'])
        ->name('reservasi.harian');

    // Tampil bulanan
    Route::get('/reservasi/bulanan', [LaporanController::class, 'reservasiBulanan'])
        ->name('reservasi.bulanan');

    // Filter harian
    Route::get('/reservasi/harian/filter', [LaporanController::class, 'filterReservasiHarian'])
        ->name('reservasi.harian.filter');

    // Filter bulanan
    Route::get('/reservasi/bulanan/filter', [LaporanController::class, 'filterReservasiBulanan'])
        ->name('reservasi.bulanan.filter');

    // Export CSV harian
    Route::get('/reservasi/harian/export-csv', [LaporanController::class, 'exportReservasiHarianCsv'])
        ->name('reservasi.harian.export.csv');

    // Export CSV bulanan
    Route::get('/reservasi/bulanan/export-csv', [LaporanController::class, 'exportReservasiBulananCsv'])
        ->name('reservasi.bulanan.export.csv');


    /* ========================================================
     | LAPORAN POIN LOYALTY — SATU HALAMAN FINAL
     ======================================================== */

    Route::get('/loyalty', [LaporanController::class, 'loyaltyIndex'])
        ->name('loyalty');

    
    Route::get('/loyalty/export', [LaporanController::class, 'exportLoyaltyCsv'])
        ->name('loyalty.export');

    Route::patch(
    '/poin/penukaran/{id}/gunakan',
    [PoinTransaksiController::class, 'tandaiDigunakan']
)->name('poin.penukaran.gunakan');



    /* ========================================================
     | SHARED / HELPER
     ======================================================== */

    // AJAX / Search pelanggan (reuse)
    Route::get('/pelanggan-search', [LaporanController::class, 'pelangganSearch'])
        ->name('pelanggan.search');

});


    });





/* ============================================================== */
/*                     PELANGGAN SECTION                          */
/* ============================================================== */
Route::middleware(['auth:pelanggan', 'role:pelanggan'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {

        /* ================= DASHBOARD ================= */
        Route::get('/dashboard', fn () => view('pelanggan.dashboard'))
            ->name('dashboard');

        /* ================= PROFIL ================= */
        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [PelangganProfileController::class, 'show'])->name('show');
            Route::get('/edit', [PelangganProfileController::class, 'edit'])->name('edit');
            Route::post('/update', [PelangganProfileController::class, 'update'])->name('update');

            Route::get('/password', [PelangganProfileController::class, 'editPassword'])->name('password');
            Route::post('/password/update', [PelangganProfileController::class, 'updatePassword'])
                ->name('password.update');
        });

        /* ================= LAYANAN ================= */
        Route::get('/layanan',
            [\App\Http\Controllers\Pelanggan\LayananPelangganController::class, 'index']
        )->name('layanan.index');

        /* ================= RESERVASI ================= */
        Route::prefix('reservasi')->name('reservasi.')->group(function () {
            Route::get('/create', [ReservasiController::class, 'create'])->name('create');
            Route::post('/', [ReservasiController::class, 'store'])->name('store');
            Route::get('/riwayat', [ReservasiController::class, 'riwayat'])->name('riwayat');
            Route::get('/detail/{id}', [ReservasiController::class, 'detailPelanggan'])->name('detail');
            Route::get('/jam-terpakai', [ReservasiController::class, 'jamTerpakai'])->name('jam-terpakai');
        });

        /* ======================================================
         | LOYALTY PROGRAM (PELANGGAN)
         ====================================================== */
        Route::prefix('loyalty-program')
            ->name('loyalty-program.')
            ->group(function () {

                Route::get('/',
                    [\App\Http\Controllers\Pelanggan\LoyaltyProgramController::class, 'index']
                )->name('index');

                Route::post('/claim/{id}',
                    [\App\Http\Controllers\Pelanggan\LoyaltyProgramController::class, 'claim']
                )->name('claim');

                Route::get('/result/{id}',
                    [\App\Http\Controllers\Pelanggan\LoyaltyProgramController::class, 'showResult']
                )->name('result');

                Route::get('/riwayat',
                    [\App\Http\Controllers\Pelanggan\LoyaltyProgramController::class, 'riwayat']
                )->name('riwayat');
            });

        /* ===============================
         * RIWAYAT POIN (SEMUA TRANSAKSI)
         * =============================== */
        Route::get('/poin',
            [PoinTransaksiController::class, 'riwayatPelanggan']
        )->name('poin.index');

    });
