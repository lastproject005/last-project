<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimoniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'graduation_year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'title' => ['nullable', 'string', 'max:150'],
            'quote' => ['required', 'string', 'max:600'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'platform' => ['required', 'in:youtube,instagram'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'max:20480'],
            'view_count' => ['nullable', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_featured' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama', 'program_id' => 'paket', 'graduation_year' => 'tahun lulus', 'title' => 'judul video', 'quote' => 'kutipan', 'video_url' => 'URL video', 'view_count' => 'jumlah dilihat'];
    }
}
