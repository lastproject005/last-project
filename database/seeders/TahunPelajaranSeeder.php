<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Illuminate\Database\Seeder;

class TahunPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $tahun = AcademicYear::updateOrCreate(['name' => '2027/2028'], ['start_date' => '2027-07-12', 'is_active' => true]);

        $tahun->waves()->updateOrCreate(['name' => 'Gelombang 1'], [
            'opens_at' => '2026-12-01', 'closes_at' => '2027-02-28',
            'announcement_date' => '2027-03-10', 're_registration_deadline' => '2027-03-31',
            'classes_start_date' => '2027-07-12', 'quota' => 150, 'is_active' => true,
        ]);
        $tahun->waves()->updateOrCreate(['name' => 'Gelombang 2'], [
            'opens_at' => '2027-03-01', 'closes_at' => '2027-05-31',
            'announcement_date' => '2027-06-10', 're_registration_deadline' => '2027-06-30',
            'classes_start_date' => '2027-07-12', 'quota' => 100, 'is_active' => true,
        ]);
    }
}
