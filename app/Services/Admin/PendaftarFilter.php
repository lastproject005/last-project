<?php

namespace App\Services\Admin;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/** Filter tabel pendaftar (FR-A02): paket, gelombang, status, tanggal, cari nama/nomor/NIK. */
class PendaftarFilter
{
    public static function query(Request $request): Builder
    {
        $q = Registration::query()->submitted()->with(['program', 'wave']);

        if ($p = $request->query('paket')) {
            $q->whereHas('program', fn ($w) => $w->where('code', $p));
        }
        if ($g = $request->query('gelombang')) {
            $q->where('registration_wave_id', $g);
        }
        if ($s = $request->query('status')) {
            $q->where('status', $s);
        }
        if ($d = $request->query('dari')) {
            $q->whereDate('submitted_at', '>=', $d);
        }
        if ($d = $request->query('sampai')) {
            $q->whereDate('submitted_at', '<=', $d);
        }
        if ($term = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($term) {
                $w->where('full_name', 'like', "%{$term}%")
                    ->orWhere('registration_number', 'like', '%'.strtoupper($term).'%')
                    ->orWhere('nik_hash', \App\Support\Kripto::indeks($term) ?? '-'); // NIK terenkripsi: dicari dengan NIK lengkap 16 digit
            });
        }

        return $q->latest('submitted_at');
    }
}
