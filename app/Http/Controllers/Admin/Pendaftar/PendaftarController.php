<?php

namespace App\Http\Controllers\Admin\Pendaftar;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Services\Admin\PendaftarFilter;
use App\Services\Shared\PdfService;
use Illuminate\Http\Request;

/** FR-A02, FR-A03 — tabel & detail pendaftar. */
class PendaftarController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.pendaftar.index', [
            'rows' => PendaftarFilter::query($request)->paginate(20)->withQueryString(),
            'programs' => Program::orderBy('sort_order')->get(),
            'waves' => RegistrationWave::with('academicYear')->orderByDesc('opens_at')->get(),
        ]);
    }

    public function show(Registration $registration)
    {
        abort_if($registration->status->value === 'draft', 404);
        $registration->load(['program', 'wave.academicYear', 'school', 'parents', 'documents', 'statusLogs.user']);

        return view('admin.pendaftar.show', ['r' => $registration, 'data' => $registration->formData()]);
    }

    public function pdf(Registration $registration, PdfService $pdf)
    {
        return $pdf->formulirLengkap($registration);
    }
}
