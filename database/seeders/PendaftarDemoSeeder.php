<?php

namespace Database\Seeders;

use App\Enums\RegistrationStatus as S;
use App\Models\Program;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Models\User;
use App\Services\Pendaftaran\NomorPendaftaranService;
use App\Services\Shared\StatusPendaftaranService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/** Data contoh pendaftar untuk setiap status (hanya untuk demo / pengujian). */
class PendaftarDemoSeeder extends Seeder
{
    public function run(StatusPendaftaranService $status, NomorPendaftaranService $nomor): void
    {
        if (Registration::whereNotNull('registration_number')->exists()) {
            return;
        }

        $admin = User::orderBy('id')->firstOrFail();
        $wave = RegistrationWave::orderBy('opens_at')->firstOrFail();
        $programs = Program::pluck('id', 'code');

        $sekarang = Carbon::now(); // disimpan dulu: setTestNow di bawah mengubah now()

        $data = [
            // [nama, paket, L/P, tgl lahir, nik, status akhir, hari lalu kirim]
            ['Ahmad Fauzan', 'C', 'L', '2008-04-17', '1207231704080001', S::Verifying, 9],
            ['Nur Aisyah Putri', 'B', 'P', '2011-08-02', '1207234208110002', S::Submitted, 1],
            ['Rizki Ananda Siregar', 'C', 'L', '2007-01-23', '1207232301070003', S::NeedsRevision, 7],
            ['Dewi Lestari Nasution', 'C', 'P', '2006-11-30', '1207237011060004', S::Verified, 11],
            ['Bima Saputra', 'B', 'L', '2010-06-14', '1207231406100005', S::Accepted, 12],
            ['Putri Maharani', 'A', 'P', '2014-02-09', '1207234902140006', S::ReRegistered, 13],
            ['Yoga Pratama Lubis', 'C', 'L', '2005-09-19', '1207231909050007', S::Rejected, 10],
            ['Salsabila Harahap', 'A', 'P', '2015-12-05', '1207234512150008', S::Submitted, 0],
        ];

        foreach ($data as $i => [$nama, $kode, $jk, $lahir, $nik, $akhir, $hari]) {
            $waktu = $sekarang->copy()->subDays($hari)->setTime(9 + $i, 15);
            Carbon::setTestNow($waktu);

            $r = Registration::create([
                'program_id' => $programs[$kode],
                'registration_wave_id' => $wave->id,
                'status' => S::Draft,
                'current_step' => 3,
                'nik' => $nik,
                'kk_number' => substr($nik, 0, 6).'01'.str_pad((string) ($i + 1), 8, '0', STR_PAD_LEFT),
                'full_name' => $nama,
                'nickname' => explode(' ', $nama)[0],
                'gender' => $jk,
                'birth_place' => 'Deli Serdang',
                'birth_date' => $lahir,
                'religion' => 'Islam',
                'citizenship' => 'WNI',
                'child_order' => 1 + $i % 3,
                'siblings_total' => 3,
                'sibling_count' => 2,
                'daily_language' => 'Bahasa Indonesia',
                'blood_type' => ['A', 'B', 'O', 'AB'][$i % 4],
                'address' => 'Jl. Perjuangan No. '.(10 + $i).', Kec. Sunggal, Kab. Deli Serdang',
                'phone' => '0812'.str_pad((string) (60070000 + $i * 37), 8, '0', STR_PAD_LEFT),
                'living_with' => 'Orang tua',
                'distance_km' => 1.5 + $i,
                'height_cm' => 150 + $i,
                'weight_kg' => 45 + $i,
                'hobby' => 'Membaca',
                'ambition' => ['Guru', 'Perawat', 'Polisi', 'Pengusaha'][$i % 4],
                'current_activity' => $kode === 'A' ? 'tidak' : ['bekerja', 'tidak', 'mondok'][$i % 3],
                'signed_place' => 'Sunggal',
                'signed_date' => $waktu->toDateString(),
                'signer_name' => $nama,
                'statement_agreed_at' => $waktu,
                'age_at_registration' => Carbon::parse($lahir)->diffInYears($waktu),
            ]);
            $r->parents()->create(['type' => 'ayah', 'name' => 'Bapak '.explode(' ', $nama)[0], 'education' => 'SMA', 'occupation' => 'Wiraswasta', 'is_alive' => true]);
            $r->parents()->create(['type' => 'ibu', 'name' => 'Ibu '.explode(' ', $nama)[0], 'education' => 'SMP', 'occupation' => 'Ibu rumah tangga', 'is_alive' => true]);
            $r->school()->create(['graduated_from' => $kode === 'C' ? 'SMP Negeri 1 Sunggal' : ($kode === 'B' ? 'SD Negeri 101 Sunggal' : null)]);

            foreach ($r->program->documentTypes() as $jenis) {
                $path = "pendaftaran/{$r->uuid}/".$jenis->value.'-contoh.png';
                $isi = (string) $this->gambarContoh($jenis->shortLabel(), $nama);
                Storage::disk('local')->put($path, \App\Support\Kripto::kunciBerkas($isi)); // dokumen selalu terenkripsi
                $r->documents()->create([
                    'type' => $jenis->value, 'disk' => 'local', 'path' => $path,
                    'original_name' => $jenis->value.'-'.str($nama)->slug().'.png', 'mime' => 'image/png',
                    'size_kb' => (int) ceil(strlen($isi) / 1024), 'uploaded_at' => $waktu,
                ]);
            }

            $r->forceFill(['registration_number' => $nomor->generate((int) $waktu->format('Y')), 'submitted_at' => $waktu])->save();
            $status->ubah($r, S::Submitted, 'Formulir dan dokumen dikirim oleh pendaftar.');

            if ($akhir === S::Submitted) {
                continue;
            }
            Carbon::setTestNow($waktu->copy()->addDay());
            $status->mulaiVerifikasi($r, $admin);

            match ($akhir) {
                S::NeedsRevision => $status->tandaiPerbaikan($r->fresh('documents'), ['foto' => 'Pas foto buram dan latar belakang tidak sesuai ketentuan.'], now()->addDays(7), 'Mohon unggah ulang pas foto latar biru.', $admin),
                S::Verified => $status->verifikasi($r, $admin),
                S::Accepted => $status->terima($status->verifikasi($r, $admin), $admin),
                S::ReRegistered => $status->daftarUlang($status->terima($status->verifikasi($r, $admin), $admin), $admin),
                S::Rejected => $status->tolak($status->verifikasi($r, $admin), $admin, 'Kuota rombongan belajar Paket C gelombang ini telah terpenuhi.'),
                default => null,
            };
        }

        Carbon::setTestNow();
    }

    /** PNG sederhana sebagai berkas contoh (agar pratinjau dokumen di admin berfungsi). */
    private function gambarContoh(string $judul, string $nama): string
    {
        $img = imagecreatetruecolor(800, 560);
        imagefill($img, 0, 0, imagecolorallocate($img, 234, 241, 255));
        $biru = imagecolorallocate($img, 29, 78, 216);
        imagefilledrectangle($img, 0, 0, 800, 90, $biru);
        imagestring($img, 5, 30, 35, 'CONTOH DOKUMEN - '.strtoupper($judul), imagecolorallocate($img, 255, 255, 255));
        imagestring($img, 5, 30, 150, 'Nama: '.$nama, imagecolorallocate($img, 11, 27, 58));
        imagestring($img, 4, 30, 190, 'Berkas ini dibuat otomatis oleh seeder demo SPMB PKBM MESRA.', imagecolorallocate($img, 91, 100, 120));
        ob_start();
        imagepng($img);
        imagedestroy($img);

        return (string) ob_get_clean();
    }
}
