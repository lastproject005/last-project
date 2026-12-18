<?php

use App\Http\Controllers\Public\BerandaController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\BrosurController;
use App\Http\Controllers\Public\GaleriController;
use App\Http\Controllers\Public\KontakController;
use App\Http\Controllers\Public\NotifikasiController;
use App\Http\Controllers\Public\ProgramController;
use App\Http\Controllers\Public\SitemapController;
use Illuminate\Support\Facades\Route;

/* Kelompok Publik — Pengunjung (UC01–UC05) */
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/program-paket', [ProgramController::class, 'index'])->name('program');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/hubungi-kami', [KontakController::class, 'index'])->name('kontak');
Route::post('/hubungi-kami', [KontakController::class, 'store'])->middleware('throttle:kontak')->name('kontak.kirim');
Route::get('/brosur', BrosurController::class)->name('brosur');
Route::get('/pengumuman', [NotifikasiController::class, 'index'])->name('pengumuman');
Route::get('/notifikasi/terbaru', [NotifikasiController::class, 'terbaru'])->name('notifikasi.terbaru');
Route::post('/notifikasi/langganan', [NotifikasiController::class, 'langganan'])->middleware('throttle:20,1')->name('notifikasi.langganan');
Route::post('/notifikasi/berhenti', [NotifikasiController::class, 'berhenti'])->middleware('throttle:20,1')->name('notifikasi.berhenti');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
