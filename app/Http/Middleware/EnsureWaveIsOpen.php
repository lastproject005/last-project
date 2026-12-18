<?php

namespace App\Http\Middleware;

use App\Models\RegistrationWave;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** FR-F02: formulir hanya bisa diakses saat ada gelombang yang dibuka. */
class EnsureWaveIsOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! RegistrationWave::current()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Pendaftaran sedang ditutup.'], 403);
            }

            return response()->view('pendaftaran.ditutup', [
                'next' => RegistrationWave::next(),
                'program' => $request->route('program'),
            ], 200);
        }

        return $next($request);
    }
}
