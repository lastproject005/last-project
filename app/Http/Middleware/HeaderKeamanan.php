<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Header keamanan untuk semua halaman: cegah clickjacking, tebakan tipe file, dan kebocoran alamat. */
class HeaderKeamanan
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $h = $response->headers;

        $h->set('X-Content-Type-Options', 'nosniff');
        $h->set('X-Frame-Options', 'SAMEORIGIN');
        // strict-origin-when-cross-origin: aman, dan tetap diterima pemutar YouTube.
        $h->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $h->set('Permissions-Policy', 'geolocation=(), microphone=(), payment=(), usb=()');
        $h->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        if ($request->isSecure()) {
            // Paksa HTTPS selama 1 tahun setelah situs dibuka lewat HTTPS.
            $h->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }
        // Halaman berisi data pribadi tidak boleh disimpan di cache browser/proxy.
        if ($request->is('admin', 'admin/*', 'daftar/*', 'cek-status*')) {
            $h->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
