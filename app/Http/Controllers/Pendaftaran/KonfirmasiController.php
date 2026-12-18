<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pendaftaran\KirimPendaftaranRequest;
use App\Models\Program;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Services\Pendaftaran\DrafService;
use App\Services\Pendaftaran\NomorPendaftaranService;
use App\Services\Shared\StatusPendaftaranService;
use App\Support\FormSchema;
use App\Support\PeringatanUsia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;

/** UC08–UC09 — Langkah 3: Konfirmasi Data & Kirim Pendaftaran (FR-K01–K05). */
class KonfirmasiController extends Controller
{
    public function __construct(
        private DrafService $draf,
        private NomorPendaftaranService $nomor,
        private StatusPendaftaranService $status,
    ) {}

    public function show(Request $request, Program $program)
    {
        $r = $this->draf->cari($request, $program);
        if ($redirect = $this->cekSyarat($r, $program)) {
            return $redirect;
        }

        return view('pendaftaran.konfirmasi', [
            'program' => $program,
            'r' => $r,
            'sections' => $program->formSections(),
            'data' => $r->formData(),
            'types' => $program->documentTypes(),
            'peringatanUsia' => PeringatanUsia::untuk($program->code, $r->birth_date, RegistrationWave::current()?->classes_start_date),
        ]);
    }

    public function kirim(KirimPendaftaranRequest $request, Program $program)
    {
        $r = $this->draf->cari($request, $program);
        if ($redirect = $this->cekSyarat($r, $program)) {
            return $redirect;
        }

        // Validasi ulang seluruh isian: draf bisa saja diubah lewat Simpan Draf setelah Langkah 1.
        $v = Validator::make($r->formData(), FormSchema::rules($program->formKey()), [], FormSchema::attributes($program->formKey()));
        if ($v->fails()) {
            return $this->kembaliKeFormulir($program, $v->errors());
        }

        $hasil = DB::transaction(function () use ($r, $request) {
            // Baris gelombang dikunci agar dua kiriman bersamaan tidak lolos pemeriksaan NIK ganda.
            $wave = RegistrationWave::lockForUpdate()->findOrFail(RegistrationWave::current()->id);
            $r = Registration::lockForUpdate()->findOrFail($r->id);
            if ($r->status !== RegistrationStatus::Draft) {
                return $r; // tombol Kirim tertekan dua kali: pakai nomor yang sudah dibuat
            }
            if (Registration::nikTerdaftar($r->nik, $wave->id)) {
                return null;
            }

            $r->fill($request->safe()->only(['signed_place', 'signed_date', 'signer_name']));
            $r->registration_wave_id = $wave->id; // draf bisa dibuat pada gelombang sebelumnya
            $r->age_at_registration = $r->ageOn($wave->classes_start_date);
            $r->registration_number = $this->nomor->generate();
            $r->submitted_at = now();
            $r->current_step = 3;
            $r->save();

            return $this->status->ubah($r, RegistrationStatus::Submitted, 'Pendaftaran dikirim oleh pendaftar.');
        });

        if (! $hasil) {
            return $this->kembaliKeFormulir($program, ['nik' => 'NIK ini sudah terdaftar pada gelombang ini. Silakan cek status pendaftaran Anda.']);
        }
        $r = $hasil;

        $this->draf->lepas($request, $r);

        return redirect()->to(URL::signedRoute('pendaftaran.sukses', ['nomor' => $r->registration_number]));
    }

    private function kembaliKeFormulir(Program $program, $errors)
    {
        return redirect()->route('pendaftaran.formulir', $program)->withErrors($errors)
            ->with('peringatan', 'Masih ada isian yang perlu diperbaiki sebelum pendaftaran dikirim.');
    }

    private function cekSyarat(?Registration $r, Program $program)
    {
        if (! $r || $r->current_step < 2) {
            return redirect()->route('pendaftaran.formulir', $program)->with('peringatan', 'Lengkapi formulir terlebih dahulu.');
        }
        if (! $r->documentsComplete()) {
            return redirect()->route('pendaftaran.dokumen', $program)->with('peringatan', 'Lengkapi semua dokumen wajib terlebih dahulu.');
        }

        return null;
    }
}
