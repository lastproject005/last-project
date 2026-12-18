<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:60'],
            'alamat' => ['required', 'string', 'max:255'],
            'alamat_singkat' => ['nullable', 'string', 'max:100'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'elearning_url' => ['nullable', 'url', 'max:255'],
            'maps_koordinat' => ['nullable', 'regex:/^-?\d{1,3}\.\d+,\s*-?\d{1,3}\.\d+$/'],
            'telepon' => ['required', 'string', 'max:30'],
            'whatsapp' => ['required', 'regex:/^62\d{8,13}$/'],
            'email' => ['required', 'email', 'max:100'],
            'jam_operasional' => ['required', 'string', 'max:100'],
            'jam_tutup' => ['nullable', 'string', 'max:100'],
            'hero_judul_1' => ['nullable', 'string', 'max:60'],
            'hero_judul_2' => ['nullable', 'string', 'max:60'],
            'hero_poin' => ['nullable', 'string', 'max:500'],
            'footer_deskripsi' => ['nullable', 'string', 'max:300'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'ketua_panitia' => ['nullable', 'string', 'max:100'],
            'copyright_tahun' => ['nullable', 'digits:4'],
            'brosur' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'whatsapp.regex' => 'Nomor WhatsApp diawali 62 tanpa spasi, contoh 6281260074354.',
            'maps_koordinat.regex' => 'Format koordinat: -3.5952, 98.6722',
        ];
    }
}
