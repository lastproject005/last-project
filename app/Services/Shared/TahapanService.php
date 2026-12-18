<?php

namespace App\Services\Shared;

use App\Enums\RegistrationStatus as S;
use App\Models\Registration;

/** Menyusun 4 tahap "Tahapan Pendaftaran" di Cek Status (FR-S03, tabel PRD 9). */
class TahapanService
{
    public function build(Registration $r): array
    {
        $st = $r->status;
        $wave = $r->wave;
        $fmt = fn ($d, $f = 'j M Y') => $d ? tanggal($d, $f) : null;

        $steps = [
            ['title' => 'Formulir Diterima', 'desc' => 'Formulir pendaftaran online sudah masuk ke sistem.', 'state' => 'done',
                'date' => $r->submitted_at ? tanggal($r->submitted_at, 'j M Y, H.i').' WIB' : null],
            ['title' => 'Verifikasi Berkas', 'desc' => 'Panitia SPMB memeriksa kelengkapan berkas Anda.', 'state' => 'wait', 'date' => null],
            ['title' => 'Pengumuman Hasil', 'desc' => 'Hasil penerimaan peserta didik baru diumumkan.', 'state' => 'wait', 'date' => null],
            ['title' => 'Daftar Ulang', 'desc' => 'Datang ke PKBM MESRA membawa dokumen asli.', 'state' => 'wait', 'date' => null],
        ];

        switch ($st) {
            case S::Verifying:
                $steps[1]['state'] = 'progress';
                $steps[1]['date'] = $r->verification_started_at ? 'Dimulai '.$fmt($r->verification_started_at) : null;
                break;
            case S::NeedsRevision:
                $steps[1]['state'] = 'revision';
                $steps[1]['date'] = 'Dicek '.$fmt($r->statusLogs->first()?->created_at ?? $r->updated_at);
                break;
            case S::Verified:
                $steps[1] = ['state' => 'done', 'date' => $fmt($r->verified_at)] + $steps[1];
                $steps[2]['state'] = 'progress';
                $steps[2]['date'] = $wave?->announcement_date ? 'Diumumkan '.$fmt($wave->announcement_date) : null;
                break;
            case S::Accepted:
                $steps[1] = ['state' => 'done', 'date' => $fmt($r->verified_at)] + $steps[1];
                $steps[2] = ['state' => 'accepted', 'date' => $fmt($r->announced_at)] + $steps[2];
                $steps[3]['state'] = 'progress';
                $steps[3]['date'] = $wave?->re_registration_deadline ? 'Batas '.$fmt($wave->re_registration_deadline) : null;
                break;
            case S::Rejected:
                $steps[1] = ['state' => $r->verified_at ? 'done' : 'revision', 'date' => $fmt($r->verified_at ?? $r->verification_started_at)] + $steps[1];
                $steps[2] = ['state' => 'failed', 'date' => $fmt($r->announced_at)] + $steps[2];
                $steps[3]['state'] = 'na';
                break;
            case S::ReRegistered:
                $steps[1] = ['state' => 'done', 'date' => $fmt($r->verified_at)] + $steps[1];
                $steps[2] = ['state' => 'accepted', 'date' => $fmt($r->announced_at)] + $steps[2];
                $steps[3] = ['state' => 'done', 'date' => $fmt($r->re_registered_at)] + $steps[3];
                break;
        }

        return $steps;
    }

    /** Label & gaya badge per keadaan tahap. */
    public static function stateStyle(string $state): array
    {
        return match ($state) {
            'done' => ['badge' => 'Selesai', 'badgeClass' => 'bg-primary-100 text-primary', 'circle' => 'bg-primary text-white', 'line' => 'bg-primary', 'title' => 'text-navy'],
            'progress' => ['badge' => 'Sedang diproses', 'badgeClass' => 'bg-accent-100 text-[#8A6100]', 'circle' => 'bg-accent text-navy', 'line' => 'bg-line', 'title' => 'text-navy'],
            'revision' => ['badge' => 'Perlu perbaikan', 'badgeClass' => 'bg-warning-100 text-warning-700', 'circle' => 'bg-warning text-white', 'line' => 'bg-line', 'title' => 'text-navy'],
            'accepted' => ['badge' => 'Diterima', 'badgeClass' => 'bg-success-100 text-success-dark', 'circle' => 'bg-success text-white', 'line' => 'bg-success', 'title' => 'text-navy'],
            'failed' => ['badge' => 'Tidak lolos', 'badgeClass' => 'bg-danger-100 text-danger', 'circle' => 'bg-danger text-white', 'line' => 'bg-line', 'title' => 'text-navy'],
            'na' => ['badge' => 'Tidak berlaku', 'badgeClass' => 'bg-[#EEF1F6] text-[#9AA3B5]', 'circle' => 'bg-[#EEF1F6] text-[#B4BCCB]', 'line' => 'bg-line', 'title' => 'text-[#B4BCCB]'],
            default => ['badge' => 'Menunggu', 'badgeClass' => 'bg-[#EEF1F6] text-ink-soft', 'circle' => 'bg-[#EEF1F6] text-ink-soft', 'line' => 'bg-line', 'title' => 'text-[#9AA3B5]'],
        };
    }
}
