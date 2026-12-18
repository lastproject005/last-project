<?php

namespace App\Services\Shared;

/** Tautan wa.me dengan pesan terisi otomatis (bukan WhatsApp API). */
class WhatsAppLinkService
{
    public function number(): string
    {
        $raw = preg_replace('/\D/', '', (string) (setting('whatsapp') ?: config('spmb.whatsapp')));

        return str_starts_with($raw, '0') ? '62'.substr($raw, 1) : $raw;
    }

    public function link(?string $pesan = null): string
    {
        $url = 'https://wa.me/'.$this->number();

        return $pesan ? $url.'?text='.rawurlencode($pesan) : $url;
    }
}
