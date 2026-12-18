<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Konten\AlasanController;
use App\Http\Controllers\Admin\Konten\ArtikelController;
use App\Http\Controllers\Admin\Konten\FaqController;
use App\Http\Controllers\Admin\Konten\GaleriController;
use App\Http\Controllers\Admin\Konten\KategoriArtikelController;
use App\Http\Controllers\Admin\Konten\KategoriGaleriController;
use App\Http\Controllers\Admin\Konten\PesanMasukController;
use App\Http\Controllers\Admin\Konten\BannerController;
use App\Http\Controllers\Admin\Konten\TalentController;
use App\Http\Controllers\Admin\Konten\NotifikasiController;
use App\Http\Controllers\Admin\Konten\TestimoniController;
use App\Http\Controllers\Admin\Pendaftar\DokumenPreviewController;
use App\Http\Controllers\Admin\Pendaftar\EksporController;
use App\Http\Controllers\Admin\Pendaftar\PendaftarController;
use App\Http\Controllers\Admin\Pendaftar\PengumumanController;
use App\Http\Controllers\Admin\Pendaftar\VerifikasiController;
use App\Http\Controllers\Admin\Sistem\AkunAdminController;
use App\Http\Controllers\Admin\Sistem\LogAktivitasController;
use App\Http\Controllers\Admin\Sistem\PengaturanController;
use App\Http\Controllers\Admin\Spmb\GelombangController;
use App\Http\Controllers\Admin\Spmb\ProgramController;
use App\Http\Controllers\Admin\Spmb\TahunPelajaranController;
use Illuminate\Support\Facades\Route;

/* Kelompok Admin (UC13–UC19) — prefix /admin, nama admin.* */

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');
});

Route::middleware(['auth', 'admin.active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Pendaftar — ekspor ditulis sebelum {registration}
    Route::get('/pendaftar/ekspor', EksporController::class)->name('pendaftar.ekspor');
    Route::get('/pendaftar', [PendaftarController::class, 'index'])->name('pendaftar.index');
    Route::get('/pendaftar/{registration}', [PendaftarController::class, 'show'])->name('pendaftar.show');
    Route::get('/pendaftar/{registration}/formulir-pdf', [PendaftarController::class, 'pdf'])->name('pendaftar.pdf');
    Route::post('/pendaftar/{registration}/mulai-verifikasi', [VerifikasiController::class, 'mulai'])->name('pendaftar.mulai');
    Route::post('/pendaftar/{registration}/perbaikan', [VerifikasiController::class, 'perbaikan'])->name('pendaftar.perbaikan');
    Route::post('/pendaftar/{registration}/verifikasi', [VerifikasiController::class, 'verifikasi'])->name('pendaftar.verifikasi');
    Route::post('/pendaftar/{registration}/terima', [VerifikasiController::class, 'terima'])->name('pendaftar.terima');
    Route::post('/pendaftar/{registration}/tolak', [VerifikasiController::class, 'tolak'])->name('pendaftar.tolak');
    Route::post('/pendaftar/{registration}/daftar-ulang', [VerifikasiController::class, 'daftarUlang'])->name('pendaftar.daftar-ulang');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman');
    Route::get('/dokumen/{document}', DokumenPreviewController::class)->name('dokumen');

    // SPMB
    Route::prefix('spmb')->name('spmb.')->group(function () {
        Route::resource('tahun-pelajaran', TahunPelajaranController::class)->except('show')->parameters(['tahun-pelajaran' => 'academicYear']);
        Route::resource('gelombang', GelombangController::class)->except('show')->parameters(['gelombang' => 'wave']);
        Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
        Route::get('/program/{program:slug}/edit', [ProgramController::class, 'edit'])->name('program.edit');
        Route::put('/program/{program:slug}', [ProgramController::class, 'update'])->name('program.update');
    });

    // Konten
    Route::prefix('konten')->name('konten.')->group(function () {
        Route::resource('artikel', ArtikelController::class)->except('show')->parameters(['artikel' => 'post']);
        Route::resource('kategori-artikel', KategoriArtikelController::class)->except(['show', 'create', 'edit'])->parameters(['kategori-artikel' => 'category']);
        Route::resource('galeri', GaleriController::class)->except('show')->parameters(['galeri' => 'item']);
        Route::resource('kategori-galeri', KategoriGaleriController::class)->except(['show', 'create', 'edit'])->parameters(['kategori-galeri' => 'category']);
        Route::resource('testimoni', TestimoniController::class)->except('show')->parameters(['testimoni' => 'testimonial']);
        Route::post('/faq/urutan', [FaqController::class, 'reorder'])->name('faq.urutan');
        Route::resource('faq', FaqController::class)->except('show');
        Route::post('/alasan/urutan', [AlasanController::class, 'reorder'])->name('alasan.urutan');
        Route::resource('alasan', AlasanController::class)->except('show')->parameters(['alasan' => 'reason']);
        Route::post('/notifikasi/{notifikasi}/kirim', [NotifikasiController::class, 'kirim'])->middleware('throttle:10,1')->name('notifikasi.kirim');
        Route::resource('notifikasi', NotifikasiController::class)->except('show')->parameters(['notifikasi' => 'notifikasi']);
        Route::get('/talent', [TalentController::class, 'edit'])->name('talent.edit');
        Route::put('/talent', [TalentController::class, 'update'])->name('talent.update');
        Route::get('/banner', [BannerController::class, 'edit'])->name('banner.edit');
        Route::put('/banner', [BannerController::class, 'update'])->name('banner.update');
        Route::get('/pesan', [PesanMasukController::class, 'index'])->name('pesan.index');
        Route::patch('/pesan/{message}', [PesanMasukController::class, 'update'])->name('pesan.update');
        Route::delete('/pesan/{message}', [PesanMasukController::class, 'destroy'])->name('pesan.destroy');
    });

    // Sistem
    Route::prefix('sistem')->name('sistem.')->group(function () {
        Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::resource('akun', AkunAdminController::class)->except('show')->parameters(['akun' => 'user']);
        Route::get('/log', [LogAktivitasController::class, 'index'])->name('log');
    });
});
