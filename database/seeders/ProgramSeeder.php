<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $fasilitas = ['Ijazah resmi dan diakui negara', 'Belajar fleksibel online & tatap muka', 'Tutor berpengalaman & modul lengkap'];
        $foto = fn (string $warna) => "Pas foto terbaru latar belakang {$warna}: ukuran 3×4 sebanyak 5 lembar, ukuran 2×3 sebanyak 5 lembar";

        $programs = [
            [
                'code' => 'A', 'slug' => 'paket-a', 'name' => 'Paket A', 'level_label' => 'Setara SD',
                'short_description' => 'Program Kesetaraan Sekolah Dasar',
                'description' => 'Program pendidikan kesetaraan tingkat Sekolah Dasar (SD). Cocok untuk anak-anak atau dewasa yang belum pernah mengenyam pendidikan SD atau putus sekolah di tingkat SD.',
                'study_duration' => 'Sesuai dengan hasil evaluasi masuk (umumnya 3 tahun jika mulai dari awal)',
                'requirements' => ['Fotokopi Akta Kelahiran', 'Fotokopi Kartu Keluarga (KK)', 'Fotokopi rapor (bagi yang pernah bersekolah)', 'Surat Keterangan Pernah Bersekolah dari sekolah asal', 'Mengisi formulir pendaftaran', $foto('merah')],
                'required_documents' => ['akta', 'kk', 'foto'],
                'photo_background' => 'merah', 'theme_color' => '#EAF1FF', 'sort_order' => 1,
            ],
            [
                'code' => 'B', 'slug' => 'paket-b', 'name' => 'Paket B', 'level_label' => 'Setara SMP',
                'short_description' => 'Program Kesetaraan Sekolah Menengah Pertama',
                'description' => 'Program pendidikan kesetaraan tingkat Sekolah Menengah Pertama (SMP). Cocok bagi lulusan SD/Sederajat atau yang putus sekolah di tingkat SMP.',
                'study_duration' => 'Sesuai dengan hasil evaluasi masuk (umumnya 3 tahun)',
                'requirements' => ['Fotokopi Akta Kelahiran', 'Fotokopi Kartu Keluarga (KK)', 'Fotokopi ijazah terakhir', 'Fotokopi rapor (bagi yang pernah bersekolah)', 'Surat Keterangan Pernah Bersekolah dari sekolah asal', 'Mengisi formulir pendaftaran', $foto('biru')],
                'required_documents' => ['akta', 'kk', 'foto', 'ijazah'],
                'photo_background' => 'biru', 'theme_color' => '#1D4ED8', 'sort_order' => 2,
            ],
            [
                'code' => 'C', 'slug' => 'paket-c', 'name' => 'Paket C', 'level_label' => 'Setara SMA',
                'short_description' => 'Program Kesetaraan Sekolah Menengah Atas',
                'description' => 'Program pendidikan kesetaraan tingkat Sekolah Menengah Atas (SMA). Cocok bagi lulusan SMP/Sederajat atau yang putus sekolah di tingkat SMA. Ijazah dapat digunakan untuk kuliah, melamar kerja, CPNS, TNI, dan Polri.',
                'study_duration' => 'Sesuai dengan hasil evaluasi masuk (umumnya 3 tahun)',
                'requirements' => ['Fotokopi Akta Kelahiran', 'Fotokopi Kartu Keluarga (KK)', 'Fotokopi ijazah terakhir', 'Fotokopi rapor (bagi yang pernah bersekolah)', 'Surat Keterangan Pernah Bersekolah dari sekolah asal', 'Mengisi formulir pendaftaran', $foto('biru')],
                'required_documents' => ['akta', 'kk', 'foto', 'ijazah'],
                'photo_background' => 'biru', 'theme_color' => '#FFC107', 'sort_order' => 3,
            ],
        ];

        foreach ($programs as $p) {
            Program::updateOrCreate(['code' => $p['code']], $p + [
                'method' => 'Online & Tatap Muka Terbatas (Fleksibel)',
                'facilities' => $fasilitas,
                'image' => 'images/kelas-tka.jpg',
                'is_active' => true,
            ]);
        }
    }
}
