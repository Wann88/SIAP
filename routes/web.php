<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Public\BerandaController;
use App\Http\Controllers\Public\PengaduanPublicController;
use App\Http\Controllers\Public\ProfilAnggotaController;
use App\Http\Controllers\Public\KalenderController;
use App\Http\Controllers\Staf\DashboardController as StafDashboardController;
use App\Http\Controllers\Staf\PengaduanController;
use App\Http\Controllers\Staf\JadwalRapatController;
use App\Http\Controllers\Staf\KehadiranController;
use App\Http\Controllers\Staf\BeritaController;
use App\Http\Controllers\Public\BeritaPublicController;
use App\Http\Controllers\Anggota\PengaduanKomisiController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KomisiController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\SkorKinerjaController;
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboardController;
use App\Http\Controllers\Anggota\KegiatanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// === PUBLIC ROUTES ===
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/profil-anggota', [ProfilAnggotaController::class, 'index'])->name('profil-anggota.index');
Route::get('/profil-anggota/{id}', [ProfilAnggotaController::class, 'show'])->name('profil-anggota.show');
Route::get('/kalender', [KalenderController::class, 'index'])->name('kalender');

// Berita Public
Route::get('/berita', [BeritaPublicController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaPublicController::class, 'show'])->name('berita.show');

// Pengaduan Public
Route::get('/pengaduan', [PengaduanPublicController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanPublicController::class, 'store'])->name('pengaduan.store');
Route::get('/pengaduan/tracking', [PengaduanPublicController::class, 'tracking'])->name('pengaduan.tracking');
Route::post('/pengaduan/tracking', [PengaduanPublicController::class, 'trackResult'])->name('pengaduan.track-result');
Route::get('/pengaduan/rating', [PengaduanPublicController::class, 'ratingForm'])->name('pengaduan.rating');
Route::post('/pengaduan/rating', [PengaduanPublicController::class, 'ratingStore'])->name('pengaduan.rating.store');

// === AUTH ===
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// === STAF DPRD ===
Route::prefix('staf')->name('staf.')->middleware(['auth', 'role:staf'])->group(function () {
    Route::get('/dashboard', [StafDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{id}', [PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{id}/tindak-lanjut', [PengaduanController::class, 'tindakLanjut'])->name('pengaduan.tindak-lanjut');
    Route::post('/pengaduan/{id}/disposisi', [PengaduanController::class, 'disposisi'])->name('pengaduan.disposisi');

    // Jadwal Rapat
    Route::resource('/jadwal', JadwalRapatController::class)->except(['show']);
    // Kehadiran
    Route::get('/kehadiran/{jadwalId}', [KehadiranController::class, 'show'])->name('kehadiran.show');
    Route::post('/kehadiran/{jadwalId}', [KehadiranController::class, 'store'])->name('kehadiran.store');

    // Berita
    Route::resource('/berita', BeritaController::class)->except(['show']);
});

// === ANGGOTA DPRD ===
Route::prefix('anggota')->name('anggota.')->middleware(['auth', 'role:anggota'])->group(function () {
    Route::get('/dashboard', [AnggotaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');

    // Aspirasi Komisi
    Route::get('/pengaduan', [PengaduanKomisiController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{id}', [PengaduanKomisiController::class, 'show'])->name('pengaduan.show');
});

// === ADMIN ===
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/users', UserController::class)->except(['show']);
    Route::resource('/komisi', KomisiController::class)->except(['show']);
    Route::resource('/kategori', KategoriController::class)->except(['show']);
    // Skor Kinerja
    Route::get('/skor-kinerja', [SkorKinerjaController::class, 'index'])->name('skor-kinerja.index');
    Route::post('/skor-kinerja/recalculate', [SkorKinerjaController::class, 'recalculate'])->name('skor-kinerja.recalculate');
});

// === LAPORAN (Staf, Admin, Anggota) ===
Route::prefix('laporan')->name('laporan.')->middleware(['auth'])->group(function () {
    Route::get('/pengaduan-masuk', [LaporanController::class, 'pengaduanMasuk'])->name('pengaduan-masuk');
    Route::get('/klasifikasi-topik', [LaporanController::class, 'klasifikasiTopik'])->name('klasifikasi-topik');
    Route::get('/sentimen', [LaporanController::class, 'sentimenPengaduan'])->name('sentimen');
    Route::get('/status-tindak-lanjut', [LaporanController::class, 'statusTindakLanjut'])->name('status-tindak-lanjut');
    Route::get('/disposisi', [LaporanController::class, 'disposisiKomisi'])->name('disposisi');
    Route::get('/kehadiran', [LaporanController::class, 'kehadiranRapat'])->name('kehadiran');
    Route::get('/kegiatan', [LaporanController::class, 'kegiatanMandiri'])->name('kegiatan');
    Route::get('/kinerja-komisi', [LaporanController::class, 'kinerjaPerkKomisi'])->name('kinerja-komisi');
    Route::get('/respons-rate', [LaporanController::class, 'responsRate'])->name('respons-rate');
});
