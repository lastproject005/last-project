<?php

use App\Support\Kripto;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Data pribadi pendaftar dienkripsi (lihat App\Support\Kripto).
 * Kolom diubah ke TEXT karena teks terenkripsi jauh lebih panjang, lalu data lama dienkripsi.
 */
return new class extends Migration
{
    private array $kolomDaftar = ['nik', 'kk_number', 'address', 'phone', 'illness', 'physical_abnormality',
        'institution_address', 'social_facebook', 'social_instagram', 'social_tiktok'];

    private array $kolomOrtu = ['address', 'phone', 'monthly_income'];

    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $t) {
            $t->dropIndex(['nik']);
        });
        Schema::table('registrations', function (Blueprint $t) {
            foreach ($this->kolomDaftar as $k) {
                $t->text($k)->nullable()->change();
            }
            $t->char('nik_hash', 64)->nullable()->after('nik')->index();
        });
        Schema::table('registration_parents', function (Blueprint $t) {
            foreach ($this->kolomOrtu as $k) {
                $t->text($k)->nullable()->change();
            }
        });

        $this->enkripsiBaris('registrations', $this->kolomDaftar, true);
        $this->enkripsiBaris('registration_parents', $this->kolomOrtu, false);
        $this->enkripsiBerkas();
    }

    private function enkripsiBaris(string $tabel, array $kolom, bool $nik): void
    {
        DB::table($tabel)->orderBy('id')->chunkById(200, function ($baris) use ($tabel, $kolom, $nik) {
            foreach ($baris as $b) {
                $ubah = [];
                foreach ($kolom as $k) {
                    $v = $b->{$k};
                    if ($v !== null && $v !== '' && ! Kripto::terenkripsi((string) $v)) {
                        $ubah[$k] = Kripto::kunci((string) $v);
                    }
                }
                if ($nik) {
                    $ubah['nik_hash'] = Kripto::indeks(Kripto::buka((string) $b->nik));
                }
                if ($ubah) {
                    DB::table($tabel)->where('id', $b->id)->update($ubah);
                }
            }
        });
    }

    private function enkripsiBerkas(): void
    {
        DB::table('registration_documents')->orderBy('id')->chunkById(200, function ($docs) {
            foreach ($docs as $d) {
                $disk = Storage::disk($d->disk ?: 'local');
                if (! $disk->exists($d->path)) {
                    continue;
                }
                $isi = $disk->get($d->path);
                if (! str_starts_with($isi, Kripto::PENANDA_BERKAS)) {
                    $disk->put($d->path, Kripto::kunciBerkas($isi));
                }
            }
        });
    }

    public function down(): void
    {
        // Sengaja tidak mendekripsi kembali: data pribadi tetap terlindungi.
    }
};
