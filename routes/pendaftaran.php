<?php

use App\Http\Controllers\Pendaftaran\BuktiPdfController;
use App\Http\Controllers\Pendaftaran\CekStatusController;
use App\Http\Controllers\Pendaftaran\DaftarKembaliController;
use App\Http\Controllers\Pendaftaran\DokumenController;
use App\Http\Controllers\Pendaftaran\FormulirController;
use App\Http\Controllers\Pendaftaran\KonfirmasiController;
use App\Http\Controllers\Pendaftaran\PerbaikanController;
use App\Http\Controllers\Pendaftaran\SuksesController;
use Illuminate\Support\Facades\Route;

/* Kelompok Pendaftaran — Pendaftar (UC06–UC12) */

// Halaman sukses & bukti (signed URL) — ditulis sebelum /daftar/{program}
Route::get('/daftar/selesai/{nomor}', [SuksesController::class, 'show'])->middleware('signed')->name('sukses');
Route::get('/daftar/selesai/{nomor}/bukti', [SuksesController::class, 'pdf'])->middleware('signed')->name('sukses.pdf');

Route::middleware(['wave.open', 'throttle:pendaftaran'])->prefix('daftar/{program:slug}')->group(function () {
    Route::get('/', [FormulirController::class, 'edit'])->name('formulir');
    Route::post('/draf', [FormulirController::class, 'draf'])->name('formulir.draf');
    Route::post('/', [FormulirController::class, 'simpan'])->name('formulir.simpan');

    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen');
    Route::post('/dokumen/draf', [DokumenController::class, 'draf'])->name('dokumen.draf');
    Route::post('/dokumen/{jenis}', [DokumenController::class, 'store'])->whereIn('jenis', ['akta', 'kk', 'foto', 'ijazah'])
        ->middleware('throttle:unggah')->name('dokumen.unggah');
    Route::get('/dokumen/{jenis}/lihat', [DokumenController::class, 'lihat'])->whereIn('jenis', ['akta', 'kk', 'foto', 'ijazah'])->name('dokumen.lihat');
    Route::delete('/dokumen/{jenis}', [DokumenController::class, 'destroy'])->whereIn('jenis', ['akta', 'kk', 'foto', 'ijazah'])->name('dokumen.hapus');

    Route::get('/konfirmasi', [KonfirmasiController::class, 'show'])->name('konfirmasi');
    Route::post('/kirim', [KonfirmasiController::class, 'kirim'])->name('kirim');
});

Route::get('/cek-status', [CekStatusController::class, 'index'])->middleware('throttle:cek-status')->name('cek-status');

Route::middleware('signed')->group(function () {
    Route::get('/pendaftaran/{nomor}/perbaikan', [PerbaikanController::class, 'edit'])->name('perbaikan');
    Route::post('/pendaftaran/{nomor}/perbaikan', [PerbaikanController::class, 'update'])->middleware('throttle:unggah')->name('perbaikan.simpan');
    Route::get('/pendaftaran/{nomor}/bukti-penerimaan', BuktiPdfController::class)->name('bukti');
    Route::get('/pendaftaran/{nomor}/daftar-kembali', [DaftarKembaliController::class, 'show'])->name('daftar-kembali');
    Route::post('/pendaftaran/{nomor}/daftar-kembali', [DaftarKembaliController::class, 'store'])
        ->middleware(['wave.open', 'throttle:daftar-kembali'])->name('daftar-kembali.simpan');
});
