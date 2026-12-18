<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Program;
use App\Models\Reason;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class KontenSeeder extends Seeder
{
    public function run(): void
    {
        $this->alasan();
        $this->faq();
        $this->testimoni();
        $this->artikel();
        $this->galeri();
    }

    private function alasan(): void
    {
        $data = [
            ['Terakreditasi B', 'Standar mutu pendidikan yang terjamin dan diakui.'],
            ['Ijazah Resmi Diakui Negara', 'Legalitas setara dengan sekolah formal negeri/swasta.'],
            ['Bisa Untuk Melamar Kerja & ASN', 'Persyaratan administrasi yang sah untuk karir Anda.'],
            ['Bisa Melanjutkan Kuliah', 'Akses terbuka untuk mendaftar ke Perguruan Tinggi.'],
            ['Gratis di bawah 21 Tahun', 'Dukungan penuh untuk usia sekolah (S&K berlaku).'],
            ['Belajar Online & Fleksibel', 'Tidak mengganggu aktivitas atau pekerjaan utama Anda.'],
        ];
        foreach ($data as $i => [$title, $desc]) {
            Reason::updateOrCreate(['title' => $title], ['number' => $i + 1, 'description' => $desc, 'sort_order' => $i + 1]);
        }
    }

    private function faq(): void
    {
        $data = [
            ['Apakah ijazah Kejar Paket C bisa untuk kuliah di PTN atau tes CPNS?', 'Tentu saja bisa dan 100% sah secara hukum negara! Ijazah Pendidikan Kesetaraan (Paket A, B, dan C) diterbitkan resmi oleh Kemendikbudristek. Lulusan Paket C berhak mendaftar ke PTN (SNBP, SNBT, Jalur Mandiri) dan PTS, mengikuti seleksi CPNS/PPPK, TNI/Polri, serta melamar kerja di instansi pemerintah maupun swasta/BUMN.'],
            ['Apakah ada batas usia untuk mendaftar?', 'Tidak ada batas usia maksimal. Program kesetaraan terbuka untuk anak usia sekolah maupun warga belajar dewasa. Pendaftaran gratis untuk peserta berusia di bawah 21 tahun; untuk usia 21 tahun ke atas, silakan konsultasikan biaya dengan admin (S&K berlaku).'],
            ['Bagaimana sistem belajarnya (apakah bisa sambil kerja)?', 'Bisa. Pembelajaran dilaksanakan secara online dan tatap muka terbatas dengan jadwal yang fleksibel, sehingga tetap dapat diikuti sambil bekerja atau mondok. Materi dan modul dapat diakses kapan saja.'],
            ['Bagaimana jika ijazah atau rapor sekolah sebelumnya hilang atau rusak?', 'Anda dapat meminta Surat Keterangan Pengganti Ijazah atau Surat Keterangan Pernah Bersekolah dari sekolah asal. Bila mengalami kesulitan, hubungi admin PKBM MESRA melalui WhatsApp untuk dibantu.'],
            ['Apa saja syarat dokumen yang harus disiapkan untuk mendaftar?', 'Siapkan scan/foto Akta Kelahiran, Kartu Keluarga (KK), dan pas foto terbaru (latar merah untuk Paket A, latar biru untuk Paket B & C). Untuk Paket B dan C, tambahkan ijazah jenjang sebelumnya. Format JPG, PNG, atau PDF dengan ukuran maksimal 2 MB per berkas.'],
            ['Berapa lama durasi belajar hingga mendapatkan ijazah?', 'Lama belajar menyesuaikan hasil evaluasi masuk. Umumnya 3 tahun jika mulai dari awal jenjang; peserta yang membawa rapor atau pernah bersekolah dapat melanjutkan dari tingkat terakhir yang telah ditempuh.'],
        ];
        foreach ($data as $i => [$q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['answer' => $a, 'sort_order' => $i + 1, 'is_active' => true]);
        }
    }

    private function testimoni(): void
    {
        $c = Program::where('code', 'C')->value('id');
        $data = [
            ['Muhammad Rizky Pratama', 2024, 'Kisah Sukses Lulus Paket C & Diterima Bekerja di BUMN', 'Sempat putus sekolah saat kelas 2 SMA karena kendala biaya. Di PKBM MESRA, saya dapat melanjutkan pendidikan dengan jadwal belajar yang sangat fleksibel sambil bekerja. Ijazahnya 100% resmi dari dinas pendidikan. Alhamdulillah sekarang saya sudah diterima bekerja di perusahaan BUMN!', 'youtube', 242],
            ['Siti Rahmawati', 2024, 'Cerita Lolos Seleksi Masuk Perguruan Tinggi', 'Tutor dan pengajar di PKBM MESRA sangat ramah, sabar, dan selalu membimbing sampai tuntas. Modul belajarnya lengkap dan mudah dipahami. Terima kasih PKBM MESRA, ijazah Paket C saya sekarang bisa digunakan untuk kuliah di universitas impian.', 'instagram', 280],
            ['Bambang Kurniawan', 2023, 'Bukti Ijazah Resmi PKBM MESRA Lolos Verifikasi CPNS', 'Awalnya saya sempat ragu apakah ijazah kesetaraan bisa untuk melamar CPNS. Ternyata berkas saya lolos verifikasi administrasi tanpa hambatan sama sekali. Sekolah di sini legalitasnya terjamin karena sudah terakreditasi dan ber-NPSN.', 'youtube', 419],
        ];
        foreach ($data as $i => [$name, $year, $title, $quote, $platform, $views]) {
            Testimonial::updateOrCreate(['name' => $name], [
                'program_id' => $c, 'graduation_year' => $year, 'title' => $title, 'quote' => $quote,
                'rating' => 5, 'platform' => $platform, 'view_count' => $views, 'is_featured' => true, 'sort_order' => $i + 1,
            ]);
        }
    }

    private function artikel(): void
    {
        $kategori = [];
        foreach ([
            ['Panduan', 'biru', 'file-text'], ['Wawasan', 'kuning', 'graduation-cap'], ['Pengumuman', 'navy', 'calendar'],
            ['Tips Belajar', 'biru_muda', 'lightbulb'], ['Kegiatan', 'kuning', 'camera'], ['Info PPDB', 'kuning', 'megaphone'],
        ] as $i => [$name, $color, $icon]) {
            $kategori[$name] = PostCategory::updateOrCreate(['name' => $name], ['color' => $color, 'icon' => $icon, 'sort_order' => $i + 1])->id;
        }

        $admin = User::orderBy('id')->value('id');
        $p = fn (string ...$par) => implode("\n", array_map(fn ($x) => str_starts_with($x, '<') ? $x : "<p>{$x}</p>", $par));

        $posts = [
            ['Cara Mendaftar Program Kejar Paket C Secara Online', 'Panduan', '2026-11-25', 5, null,
                'Langkah demi langkah mengisi formulir SPMB, mengunggah dokumen, hingga mengecek status pendaftaran Anda.',
                $p('Pendaftaran Program Kejar Paket C di PKBM MESRA kini dapat dilakukan sepenuhnya secara online. Anda tidak perlu datang ke kantor untuk mengisi formulir — cukup siapkan dokumen dan ikuti langkah berikut.',
                    '<h2>1. Pilih paket dan isi formulir</h2>', 'Buka menu <strong>Program Paket</strong>, pilih Paket C (Setara SMA), lalu tekan tombol <em>Daftar</em>. Isi data diri, data orang tua/wali, dan riwayat pendidikan. Data tersimpan otomatis sebagai draf, sehingga Anda dapat melanjutkan kapan saja.',
                    '<h2>2. Unggah dokumen</h2>', 'Unggah Akta Kelahiran, Kartu Keluarga, pas foto latar biru, dan ijazah SMP/sederajat atau Paket B. Format JPG, PNG, atau PDF dengan ukuran maksimal 2 MB.',
                    '<h2>3. Konfirmasi dan kirim</h2>', 'Periksa kembali ringkasan data, centang pernyataan, lalu kirim. Anda akan menerima <strong>nomor pendaftaran</strong> dan dapat mengunduh bukti pendaftaran dalam format PDF.',
                    '<h2>4. Pantau status</h2>', 'Gunakan menu <strong>Cek Status Pendaftaran</strong> dengan nomor pendaftaran atau NIK untuk memantau proses verifikasi hingga pengumuman.')],
            ['Ijazah Paket C Bisa untuk Kuliah? Ini Faktanya', 'Wawasan', '2026-11-22', 4, null,
                'Ijazah Paket C setara SMA/MA. Simak bagaimana lulusan kesetaraan bisa melanjutkan ke perguruan tinggi.',
                $p('Masih banyak yang bertanya apakah ijazah Paket C dapat digunakan untuk kuliah. Jawabannya: <strong>bisa</strong>. Ijazah Paket C memiliki kedudukan setara dengan ijazah SMA/MA sesuai Undang-Undang Sistem Pendidikan Nasional.',
                    'Lulusan Paket C dapat mendaftar ke perguruan tinggi negeri melalui jalur SNBT maupun jalur mandiri, serta ke perguruan tinggi swasta. Pastikan data Anda tercatat di Dapodik dan ijazah diterbitkan oleh lembaga yang terakreditasi.',
                    'PKBM MESRA telah terakreditasi dan memiliki NPSN, sehingga ijazah lulusannya sah dan dapat diverifikasi.')],
            ['Jadwal Ujian Kesetaraan Semester Genap 2026', 'Pengumuman', '2026-11-19', 3, null,
                'Catat tanggal ujian, lokasi, dan berkas yang perlu dibawa oleh warga belajar Paket A, B, dan C.',
                $p('Ujian kesetaraan semester genap akan dilaksanakan di gedung PKBM MESRA. Seluruh warga belajar diharapkan hadir 30 menit sebelum ujian dimulai.',
                    '<ul><li>Membawa kartu peserta ujian</li><li>Membawa alat tulis sendiri</li><li>Berpakaian rapi dan sopan</li></ul>',
                    'Jadwal per mata pelajaran akan dibagikan melalui grup WhatsApp masing-masing kelas.')],
            ['5 Cara Belajar Efektif Sambil Bekerja', 'Tips Belajar', '2026-11-15', 4, null,
                'Atur waktu, manfaatkan kelas online, dan tetap konsisten meski jadwal kerja padat.',
                $p('Belajar sambil bekerja memang menantang, tetapi bukan tidak mungkin. Berikut lima kiat yang bisa Anda coba:',
                    '<ol><li>Buat jadwal belajar tetap, walau hanya 30 menit sehari.</li><li>Manfaatkan modul online saat waktu luang.</li><li>Catat poin penting agar mudah diulang.</li><li>Bergabung dengan grup belajar.</li><li>Jangan ragu bertanya kepada tutor.</li></ol>')],
            ['Dokumen yang Perlu Disiapkan Sebelum Mendaftar', 'Panduan', '2026-11-10', 3, null,
                'Akta kelahiran, KK, ijazah terakhir, rapor, dan pas foto. Cek detail lengkapnya di sini.',
                $p('Agar proses pendaftaran lancar, siapkan dokumen berikut dalam bentuk scan atau foto yang jelas:',
                    '<ul><li>Akta Kelahiran</li><li>Kartu Keluarga (KK)</li><li>Pas foto terbaru (latar merah untuk Paket A, latar biru untuk Paket B & C)</li><li>Ijazah jenjang sebelumnya (Paket B & C)</li></ul>',
                    'Setiap berkas berformat JPG, PNG, atau PDF dengan ukuran maksimal 2 MB.')],
            ['Perbedaan Paket A, B, dan C yang Perlu Diketahui', 'Wawasan', '2026-11-05', 4, null,
                'Paket A setara SD, Paket B setara SMP, dan Paket C setara SMA. Pilih jenjang yang tepat untuk Anda.',
                $p('Program kesetaraan terdiri dari tiga jenjang. <strong>Paket A</strong> setara SD, <strong>Paket B</strong> setara SMP, dan <strong>Paket C</strong> setara SMA.',
                    'Pilih jenjang berdasarkan pendidikan terakhir yang telah Anda selesaikan. Jika belum menamatkan SD, pilih Paket A; jika sudah lulus SD, pilih Paket B; dan jika sudah lulus SMP, pilih Paket C.')],
            ['Senin, 5 Oktober 2026, Siswa Paket C PKBM MESRA Ikuti Gladi Bersih TKA', 'Kegiatan', '2026-10-05', 2, 'images/belajar-laptop.jpg',
                'Siswa Paket C PKBM MESRA mengikuti kegiatan Gladi Bersih Tes Kemampuan Akademik (TKA) sebagai persiapan pelaksanaan TKA.',
                $p('Senin, 5 Oktober 2026, siswa Paket C PKBM MESRA mengikuti kegiatan Gladi Bersih Tes Kemampuan Akademik (TKA) sebagai salah satu tahapan persiapan sebelum pelaksanaan TKA.',
                    'Kegiatan ini dilaksanakan untuk memastikan para peserta didik memahami teknis dan alur pelaksanaan TKA. Melalui gladi bersih, siswa diberikan kesempatan untuk mengenal proses ujian serta membiasakan diri menggunakan perangkat yang akan digunakan dalam pelaksanaan tes.',
                    'Selain sebagai persiapan teknis, kegiatan gladi bersih juga bertujuan untuk membangun kesiapan mental siswa. Dengan mengikuti simulasi secara langsung, siswa diharapkan dapat lebih percaya diri, fokus, dan tidak merasa canggung ketika nantinya mengikuti pelaksanaan TKA yang sebenarnya.',
                    'Selama kegiatan berlangsung, siswa Paket C PKBM MESRA mengikuti arahan dan tata tertib yang telah ditentukan. Para tutor turut memberikan pendampingan untuk memastikan seluruh peserta dapat mengikuti setiap tahapan kegiatan dengan baik dan lancar.',
                    'PKBM MESRA berkomitmen untuk terus mendampingi dan mempersiapkan peserta didik agar mampu menghadapi setiap tahapan pendidikan dengan sebaik-baiknya. Gladi bersih TKA ini menjadi salah satu bentuk persiapan agar siswa lebih siap dalam menghadapi ujian dan dapat menunjukkan kemampuan terbaiknya.',
                    'Semangat untuk seluruh siswa Paket C PKBM MESRA. Tetap belajar, tetap percaya diri, dan berikan yang terbaik dalam menghadapi TKA!')],
            ['Informasi Pembukaan Pendaftaran Siswa Baru Paket A, B, & C Tahun 2026/2027', 'Info PPDB', '2026-09-15', 2, 'images/gedung.jpg',
                'PKBM MESRA membuka pendaftaran siswa baru Program Kejar Paket A, B, dan C.',
                $p('PKBM MESRA membuka pendaftaran siswa baru untuk Program Kejar Paket A (Setara SD), Paket B (Setara SMP), dan Paket C (Setara SMA).',
                    'Pendaftaran dapat dilakukan secara online melalui website ini atau datang langsung ke sekretariat PKBM MESRA pada jam operasional. Program gratis untuk usia di bawah 21 tahun (S&K berlaku).')],
            ['Tips Efektif Belajar Mandiri untuk Peserta Didik Paket B dan Paket C', 'Tips Belajar', '2026-09-10', 3, 'images/belajar-mandiri.jpg',
                'Belajar mandiri menjadi kunci keberhasilan warga belajar kesetaraan. Simak kiat-kiatnya.',
                $p('Sebagian besar pembelajaran kesetaraan menuntut kemandirian. Tetapkan target harian, siapkan tempat belajar yang nyaman, dan manfaatkan modul yang dibagikan tutor.',
                    'Jangan lupa untuk aktif bertanya di grup kelas dan mengikuti sesi tatap muka agar pemahaman semakin kuat.')],
        ];

        foreach ($posts as [$title, $cat, $date, $min, $cover, $excerpt, $body]) {
            Post::updateOrCreate(['title' => $title], [
                'post_category_id' => $kategori[$cat], 'user_id' => $admin, 'excerpt' => $excerpt, 'body' => $body,
                'cover_image' => $cover, 'reading_minutes' => $min, 'is_featured' => false, 'status' => 'published',
                'published_at' => Carbon::parse($date.' 08:00'), 'view_count' => random_int(40, 400),
            ]);
        }
    }

    private function galeri(): void
    {
        $kat = [];
        foreach (['Kegiatan Belajar', 'Wisuda', 'Fasilitas', 'Ekstrakurikuler'] as $i => $name) {
            $kat[$name] = GalleryCategory::updateOrCreate(['name' => $name], ['sort_order' => $i + 1])->id;
        }
        $items = [
            ['Kegiatan Belajar Paket C', 'Kegiatan Belajar', '2026-12-01', 'images/kelas-tka.jpg', true],
            ['Belajar Kelompok Paket C', 'Kegiatan Belajar', '2026-10-05', 'images/belajar-mandiri.jpg', true],
            ['Wisuda Angkatan 2026', 'Wisuda', '2026-10-08', null, true],
            ['Ruang Kelas Nyaman', 'Fasilitas', '2026-10-11', 'images/belajar-laptop.jpg', true],
            ['Kegiatan Pramuka', 'Ekstrakurikuler', '2026-10-14', null, false],
            ['Gedung PKBM MESRA', 'Fasilitas', '2026-10-17', 'images/gedung.jpg', true],
            ['Penyerahan Ijazah', 'Wisuda', '2026-10-20', null, false],
        ];
        foreach ($items as $i => [$title, $cat, $date, $img, $home]) {
            GalleryItem::updateOrCreate(['title' => $title], [
                'gallery_category_id' => $kat[$cat], 'taken_at' => $date, 'image' => $img, 'thumbnail' => null,
                'show_on_home' => $home, 'sort_order' => $i + 1,
            ]);
        }
    }
}
