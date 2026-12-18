<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
| Route aplikasi ada di routes/public.php, routes/pendaftaran.php dan routes/admin.php,
| didaftarkan di bootstrap/app.php (PRD 11.2).
|
| Cadangan foto unggahan: bila "php artisan storage:link" belum dijalankan atau gagal
| (sering terjadi di Windows/XAMPP, atau setelah proyek dipindah lewat zip), folder
| public/storage tidak ada sehingga foto Blog, Beranda, dan Galeri tidak muncul.
| Route ini menyajikan file dari storage/app/public langsung. Bila tautan sudah ada,
| server web menyajikan file itu sendiri dan route ini tidak pernah dipanggil.
*/
Route::get('storage/{path}', function (string $path) {
    $disk = Storage::disk('public');
    abort_if(str_contains($path, '..') || ! $disk->exists($path), 404);

    return response()->file($disk->path($path), ['Cache-Control' => 'public, max-age=2592000']);
})->where('path', '.*')->name('storage.cadangan');
