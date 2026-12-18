<?php

use App\Models\Setting;
use App\Services\Shared\WhatsAppLinkService;
use Illuminate\Support\Carbon;

if (! function_exists('setting')) {
    /** Ambil nilai pengaturan situs (tabel settings). */
    function setting(string $key, ?string $default = null): ?string
    {
        $v = Setting::allCached()[$key] ?? null;

        return ($v === null || $v === '') ? $default : $v;
    }
}

if (! function_exists('wa_link')) {
    /** https://wa.me/62...?text=... (PRD 7.7) */
    function wa_link(?string $pesan = null): string
    {
        return app(WhatsAppLinkService::class)->link($pesan);
    }
}

if (! function_exists('media_url')) {
    /** URL gambar konten: aset bawaan (images/...) atau file unggahan di disk public. */
    function media_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        // asset() mengikuti alamat yang sedang dibuka (localhost, 127.0.0.1, atau domain),
        // sehingga foto tetap muncul walau APP_URL di .env berbeda dengan alamat di browser.
        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('tanggal')) {
    /** Format tanggal Indonesia, mis. "5 Oktober 2026". */
    function tanggal($date, string $format = 'j F Y'): string
    {
        if (! $date) {
            return '—';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return $n === null || $n === '' ? '—' : 'Rp '.number_format((int) $n, 0, ',', '.');
    }
}

if (! function_exists('field_name')) {
    /** parents.ayah.name -> parents[ayah][name] */
    function field_name(string $dot): string
    {
        $parts = explode('.', $dot);

        return array_shift($parts).implode('', array_map(fn ($p) => "[$p]", $parts));
    }
}

if (! function_exists('field_id')) {
    function field_id(string $dot): string
    {
        return 'f_'.str_replace('.', '_', $dot);
    }
}

if (! function_exists('talent_url')) {
    /** Foto talent dari menu Admin → Konten → Talent; bila belum diganti memakai foto bawaan. */
    function talent_url(string $key, string $bawaan): string
    {
        return media_url(setting("{$key}_path")) ?? asset($bawaan);
    }
}

if (! function_exists('banner_url')) {
    /** Foto latar hero Beranda dari menu Admin → Konten → Banner Beranda; bawaan: foto gedung PKBM. */
    function banner_url(): string
    {
        return media_url(setting('hero_banner_path')) ?? asset('images/banner-gedung.webp');
    }
}

if (! function_exists('logo_url')) {
    /** Logo situs: unggahan admin (pengaturan) atau logo bawaan. */
    function logo_url(): string
    {
        return media_url(setting('logo_path')) ?? asset('images/logo-mesra.png');
    }
}
