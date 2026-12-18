<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

/** Unduh Brosur (FR-H01). File diunggah admin di Pengaturan. */
class BrosurController extends Controller
{
    public function __invoke()
    {
        $path = setting('brosur_path');
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path, 'Brosur-SPMB-PKBM-MESRA.pdf');
        }
        if (is_file(public_path('files/brosur-spmb-pkbm-mesra.pdf'))) {
            return response()->download(public_path('files/brosur-spmb-pkbm-mesra.pdf'), 'Brosur-SPMB-PKBM-MESRA.pdf');
        }

        return redirect()->route('public.program')->with('info', 'Brosur belum tersedia. Silakan lihat informasi lengkap di halaman Program Paket.');
    }
}
