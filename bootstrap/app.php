<?php

use App\Http\Middleware\EnsureAdminIsActive;
use App\Http\Middleware\EnsureWaveIsOpen;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

/*
| Route dikelompokkan per peran pengguna (PRD 11.1):
| Publik (public.php), Pendaftaran (pendaftaran.php), Admin (admin.php), Sistem (console.php).
*/
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->name('public.')
                ->group(base_path('routes/public.php'));

            Route::middleware(['web'])->name('pendaftaran.')
                ->group(base_path('routes/pendaftaran.php'));

            Route::middleware(['web'])->prefix('admin')->name('admin.')
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'wave.open' => EnsureWaveIsOpen::class,
            'admin.active' => EnsureAdminIsActive::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
        $middleware->encryptCookies(except: []);
        $middleware->append(\App\Http\Middleware\HeaderKeamanan::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
