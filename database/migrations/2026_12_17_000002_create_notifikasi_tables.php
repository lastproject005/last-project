<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Pengumuman (kegiatan, libur, info) dan perangkat yang berlangganan notifikasi push. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $t) {
            $t->id();
            $t->string('judul', 120);
            $t->text('isi');
            $t->string('kategori', 20)->default('info')->index();
            $t->string('tautan', 255)->nullable();
            $t->boolean('terbit')->default(true)->index();
            $t->timestamp('dikirim_at')->nullable();
            $t->unsignedInteger('terkirim')->default(0);
            $t->timestamps();
        });

        Schema::create('langganan_push', function (Blueprint $t) {
            $t->id();
            $t->char('endpoint_hash', 64)->unique(); // SHA-256 alamat perangkat, untuk mencegah data ganda
            $t->text('endpoint');                     // terenkripsi
            $t->text('kunci_p256dh');                 // terenkripsi
            $t->text('kunci_auth');                   // terenkripsi
            $t->string('perangkat', 60)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('langganan_push');
        Schema::dropIfExists('pengumuman');
    }
};
