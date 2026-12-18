<?php

namespace App\Services\Pendaftaran;

use App\Enums\RegistrationStatus;
use App\Models\Program;
use App\Models\Registration;
use App\Models\RegistrationParent;
use App\Models\RegistrationSchool;
use App\Models\RegistrationWave;
use App\Support\FormSchema;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Draf pendaftaran (FR-F04). Draf dikaitkan ke token acak di cookie (30 hari);
 * database hanya menyimpan hash token.
 */
class DrafService
{
    public function token(Request $request, bool $create = false): ?string
    {
        $token = $request->cookie(config('spmb.draf_cookie'));
        if (! $token && $create) {
            $token = Str::random(48);
        }
        if ($token) {
            Cookie::queue(config('spmb.draf_cookie'), $token, 60 * 24 * config('spmb.draf_hari'));
        }

        return $token;
    }

    public function cari(Request $request, Program $program): ?Registration
    {
        $token = $request->cookie(config('spmb.draf_cookie'));
        if (! $token) {
            return null;
        }

        return Registration::where('draft_token', hash('sha256', $token))
            ->where('program_id', $program->id)
            ->where('status', RegistrationStatus::Draft->value)
            ->with(['school', 'parents', 'documents', 'program'])
            ->latest('updated_at')
            ->first();
    }

    /**
     * Simpan isian formulir ke draf. $data sudah tervalidasi (Lanjut) atau sudah disanitasi (Simpan Draf).
     *
     * @param  array<string,mixed>  $data  kunci bertitik (parents.ayah.name, school.*, kolom utama)
     */
    public function simpan(Request $request, Program $program, array $data, bool $lengkap): Registration
    {
        $token = $this->token($request, true);
        $wave = RegistrationWave::current();

        return DB::transaction(function () use ($request, $program, $data, $lengkap, $token, $wave) {
            $r = $this->cari($request, $program) ?? new Registration([
                'program_id' => $program->id,
                'status' => RegistrationStatus::Draft,
                'draft_token' => hash('sha256', $token),
            ]);
            $r->registration_wave_id = $wave?->id ?? $r->registration_wave_id;

            foreach (Registration::FORM_COLUMNS as $col) {
                if (array_key_exists($col, $data)) {
                    $r->{$col} = $data[$col];
                }
            }
            if ($lengkap) {
                $r->statement_agreed_at = now();
                $r->current_step = max(2, (int) $r->current_step);
            }
            $mulai = $wave?->classes_start_date ?? now();
            $r->age_at_registration = $r->birth_date ? (int) $r->birth_date->diffInYears($mulai) : null;
            $r->save();

            $school = Arr::only(Arr::get(Arr::undot($data), 'school', []), RegistrationSchool::COLUMNS);
            if ($school) {
                $r->school()->updateOrCreate([], $school);
            }

            foreach (['ayah', 'ibu', 'wali'] as $tipe) {
                $p = Arr::only(Arr::get(Arr::undot($data), "parents.$tipe", []), RegistrationParent::COLUMNS);
                if ($p) {
                    if (array_key_exists('is_alive', $p) && $p['is_alive'] !== null) {
                        $p['is_alive'] = (bool) (int) $p['is_alive'];
                    }
                    $r->parents()->updateOrCreate(['type' => $tipe], $p);
                }
            }

            return $r->load(['school', 'parents', 'documents', 'program']);
        });
    }

    /**
     * Draf baru yang terisi dari pendaftaran lama yang ditolak (PRD 14, "Daftar di Gelombang Berikutnya").
     * Dokumen dan pernyataan tidak disalin: keduanya harus dilengkapi kembali oleh pendaftar.
     */
    public function salinDari(Request $request, Registration $lama): Registration
    {
        $data = FormSchema::sanitize($lama->program->formKey(), $lama->formData());

        return $this->simpan($request, $lama->program, $data, false);
    }

    /** Lepas draf dari cookie setelah dikirim; cookie dihapus jika tidak ada draf lain. */
    public function lepas(Request $request, Registration $r): void
    {
        $hash = $r->draft_token;
        $r->forceFill(['draft_token' => null])->save();
        $sisa = $hash ? Registration::where('draft_token', $hash)->where('status', 'draft')->exists() : false;
        if (! $sisa) {
            Cookie::queue(Cookie::forget(config('spmb.draf_cookie')));
        }
    }

    /** UC21: hapus draf yang 30 hari tidak diubah beserta filenya. */
    public function hapusKedaluwarsa(): int
    {
        $n = 0;
        Registration::where('status', RegistrationStatus::Draft->value)
            ->where('updated_at', '<', now()->subDays(config('spmb.draf_hari')))
            ->with('documents')
            ->chunkById(100, function ($drafts) use (&$n) {
                foreach ($drafts as $d) {
                    Storage::disk('local')->deleteDirectory('pendaftaran/'.$d->uuid);
                    $d->forceDelete();
                    $n++;
                }
            });

        return $n;
    }
}
