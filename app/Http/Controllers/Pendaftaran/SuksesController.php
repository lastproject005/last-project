<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Services\Shared\PdfService;

/** Halaman sukses (FR-SC01–SC03) — URL bertanda tangan. */
class SuksesController extends Controller
{
    public function show(string $nomor)
    {
        return view('pendaftaran.sukses', ['r' => $this->cari($nomor)]);
    }

    public function pdf(string $nomor, PdfService $pdf)
    {
        return $pdf->buktiPendaftaran($this->cari($nomor));
    }

    private function cari(string $nomor): Registration
    {
        return Registration::submitted()->where('registration_number', $nomor)
            ->with(['program', 'wave.academicYear'])->firstOrFail();
    }
}
