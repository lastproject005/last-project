<?php

use App\Services\Pendaftaran\NomorPendaftaranService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Nomor urut MESRA-2026-1001 diganti nomor acak MESRA-2026-XXXX-XXXX (PRD 14). */
return new class extends Migration
{
    public function up(): void
    {
        $nomor = app(NomorPendaftaranService::class);

        DB::table('registrations')->whereNotNull('registration_number')->orderBy('id')
            ->get(['id', 'registration_number'])
            ->reject(fn ($r) => preg_match(NomorPendaftaranService::POLA, $r->registration_number))
            ->each(function ($r) use ($nomor) {
                $tahun = preg_match('/^MESRA-(\d{4})-/', $r->registration_number, $m) ? (int) $m[1] : null;
                DB::table('registrations')->where('id', $r->id)->update(['registration_number' => $nomor->generate($tahun)]);
            });

        Schema::table('registrations', function (Blueprint $table) {
            $table->char('registration_number', 20)->nullable()->change();
        });

        Schema::dropIfExists('registration_sequences');
    }

    public function down(): void
    {
        Schema::create('registration_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number');
            $table->timestamps();
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->string('registration_number', 20)->nullable()->change();
        });
    }
};
