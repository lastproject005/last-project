<?php

use Illuminate\Support\Facades\Schedule;

/*
| Kelompok Sistem — Scheduler (UC20–UC21) dan cadangan harian.
| Jalankan cron setiap menit:  * * * * * php /path/artisan schedule:run
*/
Schedule::command('spmb:tolak-perbaikan-kedaluwarsa')->dailyAt('01:00');
Schedule::command('spmb:hapus-draf-kedaluwarsa')->dailyAt('01:00');

// Cadangan harian database + storage/app, disimpan 14 hari (PRD 15).
Schedule::command('backup:run')->dailyAt('02:00')->environments('production');
Schedule::command('backup:clean')->dailyAt('02:30')->environments('production');
