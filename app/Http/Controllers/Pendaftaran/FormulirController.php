<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pendaftaran\FormulirPaketARequest;
use App\Http\Requests\Pendaftaran\FormulirPaketBCRequest;
use App\Models\Program;
use App\Models\RegistrationWave;
use App\Services\Pendaftaran\DrafService;
use App\Support\FormSchema;
use Illuminate\Http\Request;

/** UC06 — Langkah 1: Isi Formulir (FR-F01–F07). */
class FormulirController extends Controller
{
    public function __construct(private DrafService $draf) {}

    public function edit(Request $request, Program $program)
    {
        abort_unless($program->is_active, 404);
        $r = $this->draf->cari($request, $program);

        $wave = RegistrationWave::current();

        return view('pendaftaran.formulir', [
            'program' => $program,
            'sections' => $program->formSections(),
            'data' => $r?->formData() ?? [],
            'draf' => $r,
            'wave' => $wave,
            'peringatanUsia' => [
                'mulai' => ($wave?->classes_start_date ?? now())->toDateString(),
                'gratis' => config('spmb.usia_gratis'),
                'minimal' => config('spmb.usia_minimal.'.$program->code, 0),
            ],
        ]);
    }

    /** FR-F04: Simpan Draf tanpa validasi wajib. */
    public function draf(Request $request, Program $program)
    {
        $data = FormSchema::sanitize($program->formKey(), $request->all()) + $this->pernyataan($request);
        $this->draf->simpan($request, $program, $data, false);

        return back()->with('draf', 'Draf tersimpan. Anda dapat melanjutkan pengisian dari perangkat ini dalam 30 hari.');
    }

    /** FR-F07: Lanjut — validasi penuh lalu ke Langkah 2. */
    public function simpan(Request $request, Program $program)
    {
        $form = app($program->formKey() === 'a' ? FormulirPaketARequest::class : FormulirPaketBCRequest::class);
        $data = FormSchema::sanitize($program->formKey(), $form->validated()) + $this->pernyataan($form);
        $this->draf->simpan($request, $program, $data, true);

        return redirect()->route('pendaftaran.dokumen', $program);
    }

    private function pernyataan(Request $request): array
    {
        $tgl = $request->input('signed_date');

        return [
            'signed_place' => mb_substr(trim((string) $request->input('signed_place')), 0, 100) ?: null,
            'signed_date' => is_string($tgl) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl) ? $tgl : null,
            'signer_name' => mb_substr(trim((string) $request->input('signer_name')), 0, 150) ?: null,
        ];
    }
}
