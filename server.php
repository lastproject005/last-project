<?php

/*
| Router untuk server bawaan PHP, dipakai bila "php artisan serve" tidak jalan:
|
|     php -S 127.0.0.1:8000 -t public server.php
|
| Tanpa file ini, PHP membalas 404 untuk alamat yang berakhiran file (mis. /storage/foto.webp)
| sehingga foto unggahan tidak tampil bila "php artisan storage:link" belum dijalankan.
*/
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false; // file statis (CSS, JS, gambar) dilayani langsung oleh PHP
}

require_once __DIR__.'/public/index.php';
