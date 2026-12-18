<?php

namespace App\Services\Shared;

use App\Enums\RegistrationStatus as S;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya tempat status pendaftaran diubah (PRD 11.4).
 * Mengecek transisi, mengisi catatan & tanggal tahap, menulis registration_status_logs
 * dan log aktivitas — semuanya dalam satu transaksi.
 */
class StatusPendaftaranService
{
    public function ubah(Registration $r, S $to, ?string $catatanLog = null, ?User $user = null, array $atribut = []): Registration
    {
        return DB::transaction(function () use ($r, $to, $catatanLog, $user, $atribut) {
            // Baca status terbaru dengan kunci baris: dua admin bisa membuka pendaftar yang sama.
            $from = Registration::lockForUpdate()->findOrFail($r->id)->status;
            if (! $from->canTransitionTo($to)) {
                throw ValidationException::withMessages([
                    'status' => "Status tidak dapat diubah dari \"{$from->label()}\" ke \"{$to->label()}\".",
                ]);
            }

            $r->fill($atribut);
            $r->status = $to;
            $r->save();

            $r->statusLogs()->create([
                'from_status' => $from->value,
                'to_status' => $to->value,
                'note' => $catatanLog,
                'user_id' => $user?->id,
            ]);

            activity('status')
                ->performedOn($r)
                ->causedBy($user)
                ->withProperties(['dari' => $from->value, 'ke' => $to->value, 'nomor' => $r->registration_number, 'catatan' => $catatanLog])
                ->log("Status {$r->registration_number}: {$from->label()} → {$to->label()}");

            return $r->refresh();
        });
    }

    public function mulaiVerifikasi(Registration $r, User $user): Registration
    {
        return $this->ubah($r, S::Verifying, 'Verifikasi berkas dimulai.', $user, [
            'verification_started_at' => now(),
            'admin_note' => null,
        ]);
    }

    /**
     * @param  array<string,string>  $dokumen  [jenis => alasan]
     */
    public function tandaiPerbaikan(Registration $r, array $dokumen, Carbon $batas, ?string $catatan, User $user): Registration
    {
        return DB::transaction(function () use ($r, $dokumen, $batas, $catatan, $user) {
            foreach ($r->documents as $doc) {
                $alasan = $dokumen[$doc->type->value] ?? null;
                $doc->update([
                    'review_status' => $alasan ? 'revision' : 'ok',
                    'revision_note' => $alasan,
                ]);
            }

            return $this->ubah($r, S::NeedsRevision, 'Perlu perbaikan: '.implode('; ', array_map(
                fn ($k, $v) => strtoupper($k).' — '.$v, array_keys($dokumen), $dokumen
            )), $user, [
                'revision_deadline' => $batas->toDateString(),
                'admin_note' => $catatan,
            ]);
        });
    }

    public function verifikasi(Registration $r, User $user, ?string $catatan = null): Registration
    {
        return DB::transaction(function () use ($r, $user, $catatan) {
            $r->documents()->update(['review_status' => 'ok', 'revision_note' => null]);

            return $this->ubah($r, S::Verified, 'Berkas lengkap dan sesuai.', $user, [
                'verified_at' => now(),
                'admin_note' => $catatan,
            ]);
        });
    }

    public function terima(Registration $r, User $user, ?string $catatan = null, ?Carbon $tanggal = null): Registration
    {
        return $this->ubah($r, S::Accepted, 'Dinyatakan diterima.', $user, [
            'announced_at' => $tanggal ?? now(),
            'admin_note' => $catatan,
        ]);
    }

    public function tolak(Registration $r, ?User $user, string $alasan, ?Carbon $tanggal = null): Registration
    {
        return $this->ubah($r, S::Rejected, 'Tidak lolos: '.$alasan, $user, [
            'announced_at' => $tanggal ?? now(),
            'admin_note' => $alasan,
        ]);
    }

    public function daftarUlang(Registration $r, User $user): Registration
    {
        return $this->ubah($r, S::ReRegistered, 'Daftar ulang selesai.', $user, [
            're_registered_at' => now(),
        ]);
    }

    /** Pendaftar selesai mengunggah ulang berkas → kembali diverifikasi. */
    public function unggahUlangSelesai(Registration $r): Registration
    {
        return $this->ubah($r, S::Verifying, 'Pendaftar mengunggah ulang berkas perbaikan.', null, [
            'admin_note' => null,
        ]);
    }

    /** UC20: dijalankan scheduler untuk perbaikan yang lewat batas waktu. */
    public function tolakOtomatis(Registration $r): Registration
    {
        $batas = tanggal($r->revision_deadline, 'j M Y');

        return $this->tolak($r, null, "Berkas perbaikan tidak diunggah hingga batas waktu {$batas}.");
    }
}
