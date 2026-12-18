<?php

namespace App\Console\Commands;

use App\Services\Shared\GambarService;
use Illuminate\Console\Command;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/** Membuat varian WebP untuk foto bawaan di public/images. Jalankan ulang setelah mengganti fotonya. */
class BuatWebpBawaan extends Command
{
    protected $signature = 'spmb:webp-bawaan';

    protected $description = 'Membuat varian WebP (480/960/1440 px) dari foto JPG di public/images';

    public function handle(): int
    {
        $manager = new ImageManager(new Driver);

        foreach (glob(public_path('images/*.jpg')) as $file) {
            $asli = $manager->read($file)->width();
            foreach (GambarService::LEBAR as $lebar) {
                if ($lebar > $asli) {
                    continue;
                }
                $manager->read($file)->scaleDown($lebar)->toWebp(80)->save(preg_replace('/\.jpg$/', "-$lebar.webp", $file));
            }
            $this->info(basename($file)." ({$asli} px)");
        }

        return self::SUCCESS;
    }
}
