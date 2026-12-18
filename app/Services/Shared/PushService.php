<?php

namespace App\Services\Shared;

use App\Models\LanggananPush;
use App\Models\Pengumuman;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

/**
 * Mengirim notifikasi push (standar Web Push + VAPID) ke semua perangkat yang berlangganan.
 * Isi notifikasi dienkripsi ujung-ke-ujung (ECDH P-256 + AES-128-GCM, RFC 8291), jadi layanan push
 * Google/Apple/Mozilla yang meneruskannya tidak bisa membaca isinya.
 */
class PushService
{
    public function siap(): bool
    {
        return (bool) (config('services.webpush.public_key') && config('services.webpush.private_key'));
    }

    /** @return array{terkirim:int, gagal:int} */
    public function kirim(Pengumuman $p): array
    {
        if (! $this->siap() || ! LanggananPush::exists()) {
            return ['terkirim' => 0, 'gagal' => 0];
        }
        $this->aturOpenSslWindows();

        // web-push memberi E_USER_NOTICE bila GMP/BCMath tidak ada (hanya soal kecepatan); jangan jadikan galat.
        set_error_handler(fn (int $no) => $no === E_USER_NOTICE, E_USER_NOTICE);
        try {
            $push = $this->buat($p);
        } finally {
            restore_error_handler();
        }

        $payload = json_encode([
            'title' => $p->judul,
            'body' => \Illuminate\Support\Str::limit($p->isi, 180),
            'url' => $p->url(),
            'tag' => 'pengumuman-'.$p->id,
            'icon' => asset('images/favicon.png'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $peta = [];
        LanggananPush::query()->each(function (LanggananPush $l) use ($push, $payload, &$peta) {
            $peta[$l->endpoint] = $l->id;
            $push->queueNotification(Subscription::create([
                'endpoint' => $l->endpoint,
                'publicKey' => $l->kunci_p256dh,
                'authToken' => $l->kunci_auth,
                'contentEncoding' => 'aes128gcm',
            ]), $payload);
        });

        $ok = 0;
        $gagal = 0;
        foreach ($push->flush() as $hasil) {
            if ($hasil->isSuccess()) {
                $ok++;

                continue;
            }
            $gagal++;
            // Perangkat yang sudah mencabut izin / tidak aktif dihapus dari daftar.
            if ($hasil->isSubscriptionExpired() && ($id = $peta[$hasil->getEndpoint()] ?? null)) {
                LanggananPush::whereKey($id)->delete();
            }
        }
        $p->forceFill(['dikirim_at' => now(), 'terkirim' => $ok])->save();

        return ['terkirim' => $ok, 'gagal' => $gagal];
    }

    private function buat(Pengumuman $p): WebPush
    {
        return new WebPush(['VAPID' => [
            'subject' => config('services.webpush.subject') ?: config('app.url'),
            'publicKey' => config('services.webpush.public_key'),
            'privateKey' => config('services.webpush.private_key'),
        ]], ['TTL' => 86400, 'urgency' => $p->kategori === 'penting' ? 'high' : 'normal', 'topic' => 'pengumuman'], 20);
    }

    /** PHP di Windows/XAMPP sering tidak menemukan openssl.cnf sehingga pembuatan kunci EC gagal. */
    private function aturOpenSslWindows(): void
    {
        if (PHP_OS_FAMILY !== 'Windows' || getenv('OPENSSL_CONF')) {
            return;
        }
        foreach ([dirname(PHP_BINARY).'/extras/ssl/openssl.cnf', 'C:/xampp/php/extras/ssl/openssl.cnf', 'C:/xampp/apache/conf/openssl.cnf'] as $cnf) {
            if (is_file($cnf)) {
                putenv('OPENSSL_CONF='.$cnf);

                return;
            }
        }
    }
}
