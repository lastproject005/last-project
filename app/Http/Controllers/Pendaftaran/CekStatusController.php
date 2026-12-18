<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Enums\RegistrationStatus as S;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pendaftaran\CekStatusRequest;
use App\Models\Registration;
use App\Services\Pendaftaran\PembatasCekStatus;
use App\Services\Shared\TahapanService;
use Illuminate\Support\Facades\URL;

/** UC10 — Cek Status Pendaftaran (FR-S01–S06). */
class CekStatusController extends Controller
{
    public function index(CekStatusRequest $request, TahapanService $tahapan, PembatasCekStatus $pembatas)
    {
        $q = (string) $request->validated('q');
        if ($q === '') {
            return view('pendaftaran.cek-status', ['q' => '', 'r' => null, 'steps' => [], 'aksi' => []]);
        }
        if ($pembatas->diblokir($request->ip())) {
            return response()->view('pendaftaran.cek-status', [
                'q' => '', 'r' => null, 'steps' => [], 'aksi' => [],
                'terlaluBanyak' => 'Terlalu banyak pencarian yang tidak ditemukan. Silakan coba lagi dalam '.config('spmb.cek_status.blokir_menit').' menit atau hubungi panitia.',
            ], 429);
        }

        $r = Registration::submitted()
            ->where(fn ($w) => $w->where('registration_number', $q)->orWhere('nik_hash', \App\Support\Kripto::indeks($q) ?? '-'))
            ->with(['program', 'wave', 'documents', 'statusLogs'])
            ->latest('submitted_at')
            ->first();
        $r ? $pembatas->berhasil($request->ip()) : $pembatas->gagal($request->ip());

        return view('pendaftaran.cek-status', [
            'q' => $q,
            'r' => $r,
            'steps' => $r ? $tahapan->build($r) : [],
            'aksi' => $r ? $this->aksi($r) : [],
        ]);
    }

    /** URL aksi bertanda tangan (berlaku 2 jam) sesuai tabel status PRD 9. */
    private function aksi(Registration $r): array
    {
        $nomor = $r->registration_number;

        return [
            'perbaikan' => $r->status === S::NeedsRevision && ! $r->batasPerbaikanLewat()
                ? URL::temporarySignedRoute('pendaftaran.perbaikan', now()->addHours(2), ['nomor' => $nomor]) : null,
            'bukti' => in_array($r->status, [S::Accepted, S::ReRegistered], true)
                ? URL::temporarySignedRoute('pendaftaran.bukti', now()->addHours(2), ['nomor' => $nomor]) : null,
            'daftarKembali' => $r->status === S::Rejected
                ? URL::temporarySignedRoute('pendaftaran.daftar-kembali', now()->addHours(2), ['nomor' => $nomor]) : null,
        ];
    }
}
