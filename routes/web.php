<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Peminjam;
use App\Http\Controllers\Petugas;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// Favicon memakai ikon yang sama dengan logo aplikasi (codeat3/blade-fluentui-system-icons)
Route::get('/favicon.svg', function () {
    $svg = svg('fluentui-box-toolbox-20', '', ['width' => 64, 'height' => 64])->toHtml();

    if (! str_contains($svg, 'xmlns=')) {
        $svg = str_replace('<svg', '<svg xmlns="http://www.w3.org/2000/svg"', $svg);
    }
    $svg = preg_replace('/fill="(?!none)[^"]*"/', 'fill="#15803d"', $svg);

    return response($svg, 200, [
        'Content-Type'  => 'image/svg+xml',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->name('favicon');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Arahkan ke dashboard sesuai role
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->role . '.dashboard'))->name('dashboard');

    // ---------------- ADMIN ----------------
    Route::middleware(RoleMiddleware::class . ':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('users', Admin\UserController::class)->except('show')->parameters(['users' => 'user']);
        Route::resource('kategori', Admin\KategoriController::class)->except('show')->parameters(['kategori' => 'kategori']);
        Route::resource('alat', Admin\AlatController::class)->except('show')->parameters(['alat' => 'alat']);
        Route::resource('peminjaman', Admin\PeminjamanController::class)->parameters(['peminjaman' => 'peminjaman']);
        Route::resource('pengembalian', Admin\PengembalianController::class)->parameters(['pengembalian' => 'pengembalian']);
        Route::get('log', [Admin\LogController::class, 'index'])->name('log.index');
    });

    // ---------------- PETUGAS ----------------
    Route::middleware(RoleMiddleware::class . ':petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/', [DashboardController::class, 'petugas'])->name('dashboard');

        Route::get('persetujuan', [Petugas\PersetujuanController::class, 'index'])->name('persetujuan.index');
        Route::get('persetujuan/{peminjaman}', [Petugas\PersetujuanController::class, 'show'])->name('persetujuan.show');
        Route::post('persetujuan/{peminjaman}', [Petugas\PersetujuanController::class, 'store'])->name('persetujuan.store');

        Route::get('penyerahan', [Petugas\PenyerahanController::class, 'index'])->name('serah.index');
        Route::post('penyerahan/{peminjaman}', [Petugas\PenyerahanController::class, 'serah'])->name('serah.store');

        Route::get('pengembalian', [Petugas\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('pengembalian/{pengembalian}', [Petugas\PengembalianController::class, 'show'])->name('pengembalian.show');
        Route::post('pengembalian/{pengembalian}', [Petugas\PengembalianController::class, 'selesai'])->name('pengembalian.selesai');

        Route::get('laporan', [Petugas\LaporanController::class, 'index'])->name('laporan.index');
    });

    // ---------------- PEMINJAM ----------------
    Route::middleware(RoleMiddleware::class . ':peminjam')->prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/', [DashboardController::class, 'peminjam'])->name('dashboard');
        Route::get('alat', [Peminjam\AlatController::class, 'index'])->name('alat.index');

        Route::get('peminjaman', [Peminjam\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('peminjaman/create', [Peminjam\PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('peminjaman', [Peminjam\PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('peminjaman/{peminjaman}', [Peminjam\PeminjamanController::class, 'show'])->name('peminjaman.show');
        Route::post('peminjaman/{peminjaman}/batal', [Peminjam\PeminjamanController::class, 'batal'])->name('peminjaman.batal');
        Route::post('peminjaman/{peminjaman}/kembali', [Peminjam\PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembali');
    });
});
