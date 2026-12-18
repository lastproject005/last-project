<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PengaturanSeeder::class,
            AdminSeeder::class,
            ProgramSeeder::class,
            TahunPelajaranSeeder::class,
            KontenSeeder::class,
        ]);

        // Data contoh pendaftar hanya untuk lingkungan lokal/demo.
        if (app()->environment('local', 'testing')) {
            $this->call(PendaftarDemoSeeder::class);
        }
    }
}
