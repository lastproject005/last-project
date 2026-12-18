<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Enums\RegistrationStatus as S;
use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Services\Shared\PdfService;

/** UC12 — Unduh Bukti Penerimaan (PDF), hanya untuk status Diterima / Daftar Ulang. */
class BuktiPdfController extends Controller
{
    public function __invoke(string $nomor, PdfService $pdf)
    {
        $r = Registration::where('registration_number', $nomor)
            ->whereIn('status', [S::Accepted->value, S::ReRegistered->value])->firstOrFail();

        return $pdf->buktiPenerimaan($r);
    }
}
