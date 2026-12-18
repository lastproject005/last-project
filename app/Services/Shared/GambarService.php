<?php

namespace App\Services\Shared;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;

/**
 * Pengolah gambar (intervention/image 3).
 * - simpan(): dokumen pendaftar, dikompres maksimal 1600 px dengan format asli (JPG/PNG).
 * - simpanKonten(): gambar situs, dijadikan WebP dalam beberapa lebar untuk srcset (PRD 15).
 */
class GambarService
{
    /** Lebar varian srcset (PRD 15.1). */
    public const LEBAR = [480, 960, 1440];

    /** Ukuran maksimal hasil kompres dokumen (4 MB). */
    public const BATAS_BYTE = 4 * 1024 * 1024;

    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver);
    }

    /** Simpan file unggahan; gambar dikompres, file lain disimpan apa adanya. Nama file diganti UUID. */
    public function simpan(UploadedFile $file, string $folder, string $disk = 'public', int $max = 1600): string
    {
        $mime = $file->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $file->storeAs($folder, Str::uuid().'.'.$file->guessExtension(), $disk);
        }

        $img = $this->baca($file);
        if ($img->width() > $max || $img->height() > $max) {
            $img->scaleDown($max, $max);
        }
        // Hasil dijamin di bawah BATAS_BYTE: kualitas JPEG diturunkan bertahap bila perlu,
        // dan PNG besar (mis. foto layar) diubah ke JPEG.
        $isPng = $mime === 'image/png';
        $encoded = $isPng ? $img->toPng() : $img->toJpeg(82);
        if ($isPng && strlen((string) $encoded) > self::BATAS_BYTE) {
            $isPng = false;
            $encoded = $img->toJpeg(82);
        }
        for ($q = 72; ! $isPng && strlen((string) $encoded) > self::BATAS_BYTE && $q >= 42; $q -= 10) {
            $encoded = $img->toJpeg($q);
        }
        $path = trim($folder, '/').'/'.Str::uuid().($isPng ? '.png' : '.jpg');
        Storage::disk($disk)->put($path, (string) $encoded);

        return $path;
    }

    /**
     * Simpan gambar konten sebagai {uuid}-{lebar}.webp beserta varian yang lebih kecil.
     * Yang disimpan di database adalah path varian terbesar; lihat varian() dan <x-gambar>.
     */
    public function simpanKonten(UploadedFile $file, string $folder): string
    {
        $img = $this->baca($file);
        $img->scaleDown(max(self::LEBAR));
        $lebar = $img->width();
        $dasar = trim($folder, '/').'/'.Str::uuid();

        // Dari besar ke kecil agar tiap varian cukup mengecilkan gambar yang sama.
        foreach ([$lebar, ...array_reverse(array_filter(self::LEBAR, fn ($l) => $l < $lebar))] as $l) {
            Storage::disk('public')->put("$dasar-$l.webp", (string) $img->scaleDown($l)->toWebp(80));
        }

        return "$dasar-$lebar.webp";
    }

    /** @return array<int,string> [lebar => path] seluruh varian sebuah gambar konten; kosong bila tidak ada. */
    public static function varian(?string $path): array
    {
        if ($path && preg_match('/^(.+)-(\d+)\.webp$/', $path, $m)) {
            $lebar = [...array_filter(self::LEBAR, fn ($l) => $l < (int) $m[2]), (int) $m[2]];

            return array_combine($lebar, array_map(fn ($l) => "$m[1]-$l.webp", $lebar));
        }
        // Foto bawaan di public/images: varian WebP dibuat sekali dengan "php artisan spmb:webp-bawaan".
        if ($path && str_starts_with($path, 'images/')) {
            $dasar = preg_replace('/\.\w+$/', '', $path);

            return array_filter(
                array_combine(self::LEBAR, array_map(fn ($l) => "$dasar-$l.webp", self::LEBAR)),
                fn ($p) => is_file(public_path($p))
            );
        }

        return [];
    }

    /** Varian terkecil, untuk kartu dan daftar. */
    public static function thumbnail(string $path): string
    {
        return array_values(self::varian($path))[0] ?? $path;
    }

    public function hapus(?string $path, string $disk = 'public'): void
    {
        if ($path && ! str_starts_with($path, 'images/') && ! str_starts_with($path, 'http')) {
            Storage::disk($disk)->delete([$path, ...array_values(self::varian($path))]);
        }
    }

    /** Berkas rusak yang lolos cek MIME ditolak dengan pesan, bukan galat 500. */
    private function baca(UploadedFile $file): ImageInterface
    {
        try {
            return $this->manager->read($file->getRealPath());
        } catch (\Throwable) {
            throw ValidationException::withMessages(['file' => 'Gambar tidak dapat dibaca. Pastikan file tidak rusak, lalu coba lagi.']);
        }
    }
}
