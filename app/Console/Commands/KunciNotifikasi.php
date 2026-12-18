<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

/** Membuat pasangan kunci VAPID (ECDSA P-256) untuk notifikasi push dan menyimpannya di .env. */
class KunciNotifikasi extends Command
{
    protected $signature = 'spmb:kunci-notifikasi {--paksa : Ganti kunci yang sudah ada (perangkat yang sudah berlangganan harus mengaktifkan ulang)}';

    protected $description = 'Buat kunci VAPID untuk notifikasi push dan simpan ke .env';

    public function handle(): int
    {
        if (config('services.webpush.public_key') && ! $this->option('paksa')) {
            $this->info('Kunci notifikasi sudah ada. Pakai --paksa untuk menggantinya.');

            return self::SUCCESS;
        }
        if (PHP_OS_FAMILY === 'Windows' && ! getenv('OPENSSL_CONF')) {
            foreach ([dirname(PHP_BINARY).'/extras/ssl/openssl.cnf', 'C:/xampp/php/extras/ssl/openssl.cnf', 'C:/xampp/apache/conf/openssl.cnf'] as $cnf) {
                if (is_file($cnf)) {
                    putenv('OPENSSL_CONF='.$cnf);
                    break;
                }
            }
        }
        $kunci = VAPID::createVapidKeys();
        $env = base_path('.env');
        $isi = file_get_contents($env);
        foreach (['VAPID_PUBLIC_KEY' => $kunci['publicKey'], 'VAPID_PRIVATE_KEY' => $kunci['privateKey']] as $k => $v) {
            $isi = preg_match("/^{$k}=.*$/m", $isi)
                ? preg_replace("/^{$k}=.*$/m", "{$k}={$v}", $isi)
                : rtrim($isi)."\n{$k}={$v}\n";
        }
        file_put_contents($env, $isi);
        $this->call('config:clear');
        $this->info('Kunci notifikasi dibuat dan disimpan di .env.');

        return self::SUCCESS;
    }
}
