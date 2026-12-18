<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Program;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian');
        Paginator::defaultView('components.pagination');

        // PRD 15: rate limit Cek Status 10 permintaan/menit per IP
        // Limiter bernama: tiap nama punya penghitung sendiri per IP.
        RateLimiter::for('pendaftaran', fn (Request $r) => Limit::perMinute(120)->by($r->ip()));
        RateLimiter::for('unggah', fn (Request $r) => Limit::perMinute(20)->by($r->ip())->response(
            fn () => response()->json(['message' => 'Terlalu banyak unggahan. Silakan tunggu 1 menit lalu coba lagi.'], 429)
        ));
        RateLimiter::for('kontak', fn (Request $r) => Limit::perMinute(10)->by($r->ip()));
        RateLimiter::for('cek-status', fn (Request $r) => ! $r->filled('q') ? Limit::none() : Limit::perMinute(10)->by($r->ip())->response(
            fn () => response()->view('pendaftaran.cek-status', [
                'q' => '', 'r' => null, 'steps' => [], 'aksi' => [],
                'terlaluBanyak' => 'Terlalu banyak pencarian. Silakan coba lagi dalam 1 menit.',
            ], 429)
        ));

        // Daftar kembali: tanggal lahir tidak boleh bisa ditebak dengan mencoba berulang kali.
        RateLimiter::for('daftar-kembali', fn (Request $r) => Limit::perHour(5)->by('nomor:'.$r->route('nomor')));

        // Data global untuk layout publik (footer & navbar)
        View::composer(['components.site.*'], function ($view) {
            static $programs = null;
            try {
                $programs ??= Schema::hasTable('programs') ? Program::where('is_active', true)->orderBy('sort_order')->get() : collect();
            } catch (\Throwable) {
                $programs = collect();
            }
            $view->with('footerPrograms', $programs);
        });

        View::composer('components.layouts.admin', function ($view) {
            $view->with('pesanBaru', ContactMessage::where('is_handled', false)->count());
        });
    }
}
