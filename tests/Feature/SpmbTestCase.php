<?php

namespace Tests\Feature;

use Database\Seeders\AdminSeeder;
use Database\Seeders\KontenSeeder;
use Database\Seeders\PengaturanSeeder;
use Database\Seeders\ProgramSeeder;
use Database\Seeders\TahunPelajaranSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Basis tes: tanggal tetap 14 Des 2026 (Gelombang 1 dibuka) + data awal. */
abstract class SpmbTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-14 10:00:00');
        Storage::fake('local');
        Storage::fake('public');
        $this->seed([PengaturanSeeder::class, AdminSeeder::class, ProgramSeeder::class, TahunPelajaranSeeder::class, KontenSeeder::class]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }
}
