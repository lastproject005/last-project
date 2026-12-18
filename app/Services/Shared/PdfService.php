<?php

namespace App\Services\Shared;

use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;

/** PDF bukti pendaftaran, bukti penerimaan dan formulir lengkap (dompdf). */
class PdfService
{
    private function render(string $view, Registration $r, string $nama)
    {
        $r->loadMissing(['program', 'wave.academicYear', 'school', 'parents', 'documents']);

        return Pdf::loadView($view, [
            'r' => $r,
            'logo' => ($l = setting('logo_path')) && \Illuminate\Support\Facades\Storage::disk('public')->exists($l)
                ? \Illuminate\Support\Facades\Storage::disk('public')->path($l)
                : public_path('images/logo-mesra.png'),
        ])->setPaper('a4')->download($nama.'-'.$r->registration_number.'.pdf');
    }

    public function buktiPendaftaran(Registration $r)
    {
        return $this->render('pdf.bukti-pendaftaran', $r, 'bukti-pendaftaran');
    }

    public function buktiPenerimaan(Registration $r)
    {
        return $this->render('pdf.bukti-penerimaan', $r, 'bukti-penerimaan');
    }

    public function formulirLengkap(Registration $r)
    {
        return $this->render('pdf.formulir-lengkap', $r, 'formulir');
    }
}
