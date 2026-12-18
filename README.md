# Website SPMB PKBM MESRA

Situs Sistem Penerimaan Murid Baru PKBM MESRA untuk Program Kesetaraan Paket A, B, dan C: halaman publik,
pendaftaran online tiga langkah, cek status, dan panel admin.

Dibangun dengan Laravel 12, MySQL/MariaDB, Blade, Tailwind CSS, dan Alpine.js.

## Kebutuhan

- PHP 8.2 atau lebih baru dengan ekstensi `gd` (dukungan WebP), `zip`, `mbstring`, `pdo_mysql`, `fileinfo`
- MySQL 8 atau MariaDB 10.4+
- Composer 2 dan Node.js 20.19+ (Node hanya untuk membangun CSS/JS)

## Menjalankan di komputer sendiri

1. Nyalakan MySQL (di XAMPP: tombol Start pada baris MySQL) dan buat database `spmb_pkbm_mesra`.
2. Di folder proyek:

   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   php artisan serve
   ```

3. Buka <http://127.0.0.1:8000>. Panel admin ada di <http://127.0.0.1:8000/admin>.

Bila proyek sudah terpasang, cukup nyalakan MySQL lalu jalankan `php artisan serve`.

Di Windows, bila `php artisan serve` gagal, klik dua kali **`jalankan.bat`** di folder proyek, atau jalankan:
`php -S 127.0.0.1:8000 -t public server.php` (jangan lupa `server.php` di akhir, supaya foto unggahan tampil).

`migrate --seed` mengisi konten awal. Di lingkungan `local` juga ditambahkan beberapa pendaftar contoh.

### Akun admin awal

| Email | Kata sandi |
| --- | --- |
| `admin@pkbmmesra.sch.id` | `MesraAdmin2027` |

**Ganti kata sandi ini sebelum situs dipublikasikan**: masuk ke panel, klik nama di kanan atas, lalu *Ganti Kata Sandi*.
Jangan menjalankan `db:seed` lagi di server yang sudah dipakai, karena kata sandi akun ini akan kembali ke nilai di atas.

## Tugas admin sehari-hari

| Keperluan | Menu |
| --- | --- |
| Memeriksa berkas, meminta perbaikan, menerima, menolak | Pendaftar → Detail |
| Mengumumkan hasil untuk banyak pendaftar sekaligus | Pendaftar → centang baris → Umumkan |
| Mengunduh data ke Excel | Pendaftar → Ekspor Excel |
| Mengubah jadwal dan gelombang | Tahun & Gelombang |
| Mengubah kontak, logo, dan brosur | Pengaturan |

Alur status: Pendaftaran Terkirim → Menunggu Verifikasi → Berkas Terverifikasi → Diterima → Daftar Ulang Selesai.
Admin dapat meminta perbaikan berkas saat verifikasi. Bila batas waktu perbaikan lewat, sistem menolak pendaftaran secara otomatis.

## Nomor pendaftaran

Formatnya `MESRA-{tahun}-XXXX-XXXX`, misalnya `MESRA-2026-7K4P-Q9XD`. Delapan karakter terakhir acak dan tidak berurutan,
sehingga nomor orang lain tidak dapat ditebak.

## Aturan yang dapat diubah

Di `config/spmb.php`: batas usia gratis, usia minimal per paket, lama draf disimpan, batas hari perbaikan berkas,
isian formulir, dan daftar dokumen.

## Memasang di server

1. Arahkan domain ke folder `public/`, bukan ke folder proyek. Wajib memakai HTTPS.
2. Di `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, `SESSION_SECURE_COOKIE=true`,
   data koneksi database, dan `BACKUP_NOTIFY_EMAIL` beserta pengaturan `MAIL_*` bila ingin diberi tahu saat pencadangan gagal.
3. Jalankan:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force --seed     # --seed hanya pada pemasangan pertama
   php artisan storage:link
   php artisan optimize
   ```

4. Pasang satu cron agar tugas otomatis berjalan:

   ```
   * * * * * cd /lokasi/proyek && php artisan schedule:run >> /dev/null 2>&1
   ```

5. Pastikan folder `storage` dan `bootstrap/cache` dapat ditulis, serta batas unggah PHP
   (`upload_max_filesize`, `post_max_size`) minimal 12 MB (brosur boleh sampai 10 MB).

### Tugas otomatis

| Waktu | Tugas |
| --- | --- |
| 01.00 | Menolak pendaftaran yang melewati batas perbaikan dan menghapus draf kedaluwarsa |
| 02.00 | Mencadangkan database dan berkas unggahan (hanya `production`) |
| 02.30 | Menghapus cadangan yang lebih lama dari 14 hari (hanya `production`) |

Cadangan tersimpan di `storage/app/cadangan`. Salin berkala ke tempat lain, karena cadangan di server yang sama ikut hilang
bila server rusak. Untuk mencadangkan manual: `php artisan backup:run`. Bila `mysqldump` tidak ditemukan, isi `DB_DUMP_PATH`
di `.env` (XAMPP: `C:/xampp/mysql/bin`).

Cadangan berisi NIK, KK, dan akta pendaftar. Batasi siapa yang dapat membukanya.

## Notifikasi (pengumuman kegiatan, libur, info)

Admin → Konten → **Notifikasi**: buat pengumuman, centang *Kirim notifikasi ke semua perangkat*.
Pengunjung menekan ikon **lonceng** di situs lalu **Aktifkan** agar menerima notifikasi di HP/laptop, walau situs sedang tidak dibuka.

- Pengumuman selalu tampil di lonceng, pop-up situs, dan halaman `/pengumuman`.
- Notifikasi ke perangkat (push) butuh **HTTPS**. Di laptop sendiri berfungsi lewat `http://127.0.0.1:8000`; HP baru bisa setelah situs di-hosting dengan HTTPS.
- iPhone/iPad (iOS 16.4+): buka situs di Safari → Bagikan → *Tambah ke Layar Utama*, buka dari ikon itu, lalu Aktifkan.
- Kunci notifikasi (VAPID) ada di `.env`. Bila kosong: `php artisan spmb:kunci-notifikasi`.

## Keamanan data pribadi

- **Enkripsi database**: NIK, nomor KK, alamat, telepon, akun sosial media, riwayat penyakit/kelainan, serta alamat, telepon,
  dan penghasilan orang tua disimpan terenkripsi **AES-256-CBC + HMAC-SHA256**. Bila database bocor, isinya tidak terbaca.
- **Pencarian NIK** memakai *blind index* HMAC-SHA256, jadi NIK asli tidak pernah tersimpan polos. Di admin, cari NIK dengan 16 digit lengkap.
- **Dokumen** (akta, KK, ijazah, pas foto) dienkripsi di disk dan hanya didekripsi di memori saat dibuka admin/pendaftar.
- **Notifikasi** dienkripsi ujung-ke-ujung (RFC 8291); data perangkat pelanggan disimpan terenkripsi.
- **Sesi** terenkripsi, header keamanan aktif (anti-clickjacking, nosniff, HSTS saat HTTPS), cadangan zip bersandi (`BACKUP_ARCHIVE_PASSWORD`).

> **PENTING — kunci enkripsi ada di `APP_KEY` pada file `.env`.**
> Simpan salinan `.env` di tempat aman (mis. flashdisk/brankas sandi). Jangan menjalankan `php artisan key:generate`
> setelah ada data pendaftar: data lama tidak bisa dibuka lagi. Untuk server sungguhan, buat `APP_KEY` baru **sebelum**
> data asli masuk, lalu jalankan `php artisan migrate:fresh --seed`.

## Pengembangan

```bash
npm run dev          # CSS/JS dengan muat ulang otomatis
php artisan test     # seluruh tes, memakai SQLite di memori sehingga database asli aman
```

Bila mengganti foto bawaan di `public/images`, jalankan `php artisan spmb:webp-bawaan` untuk membuat ulang versi ringannya.

Dokumen pendaftar disimpan di `storage/app/private`, tidak dapat dibuka langsung lewat alamat web.

## Banner & editor foto (update 5)
- **Admin → Konten → Banner Beranda**: ganti foto gedung di belakang hero, atur kejelasan (transparansi) dan posisi foto.
- **Admin → Konten → Talent**: tombol *Edit foto ini* / *Pilih foto baru* membuka editor (potong, putar, balik) dan **Hapus latar** otomatis.
  Penghapus latar berjalan di browser (MediaPipe, file di `public/vendor/mediapipe/`), foto tidak dikirim ke layanan luar.
