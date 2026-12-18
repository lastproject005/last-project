<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'umum' => [
                'site_name' => 'PKBM MESRA',
                'alamat' => 'Jalan Perjuangan Gg. Mufakat No. 31, Kec. Sunggal, Kab. Deli Serdang, Prov. Sumatera Utara',
                'alamat_singkat' => 'Kec. Sunggal, Deli Serdang',
                'maps_url' => 'https://maps.google.com/?q=Jalan+Perjuangan+Gg.+Mufakat+No.+31+Sunggal+Deli+Serdang',
                'maps_koordinat' => '3.5838, 98.6031',
                'telepon' => '0812-6007-4354',
                'whatsapp' => '6281260074354',
                'email' => 'pkbmmesra@gmail.com',
                'jam_operasional' => 'Senin - Jumat: 08.00 - 16.00 WIB',
                'jam_tutup' => 'Sabtu, Minggu & hari libur tutup',
                'ketua_panitia' => 'Panitia SPMB PKBM MESRA',
                'copyright_tahun' => '2027',
                'instagram_url' => 'https://www.instagram.com/pkbmmesra',
                'facebook_url' => 'https://www.facebook.com/pkbm.mesra',
            ],
            'tampilan' => [
                'hero_judul_1' => 'Wujudkan Impianmu',
                'hero_judul_2' => 'Bersama',
                'hero_poin' => "Ijazah Resmi Diakui Negara\nJadwal Belajar fleksibel\nSekolah Telah Terakreditasi B\nTersedia Paket A, Paket B dan Paket C",
                'footer_deskripsi' => 'Sistem Penerimaan Murid Baru (SPMB) untuk Program Pendidikan Kesetaraan Paket A, B, dan C. Ijazah resmi diakui negara.',
                'meta_description' => 'Pendaftaran online SPMB PKBM MESRA — Program Kejar Paket A (Setara SD), Paket B (Setara SMP), dan Paket C (Setara SMA). Ijazah resmi, belajar fleksibel, gratis untuk usia di bawah 21 tahun.',
            ],
        ];

        foreach ($data as $group => $items) {
            foreach ($items as $key => $value) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
            }
        }
        Cache::forget('settings.all');
    }
}
