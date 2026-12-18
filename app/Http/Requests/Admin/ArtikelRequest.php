<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArtikelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Sanitasi HTML isi artikel (mews/purifier) agar aman dari XSS
        $this->merge([
            'body' => clean((string) $this->input('body')),
            'slug' => $this->filled('slug') ? \Illuminate\Support\Str::slug($this->input('slug')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('posts', 'slug')->ignore($this->route('post'))],
            'post_category_id' => ['required', 'exists:post_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'min:20'],
            'cover_image' => ['nullable', 'image', 'max:20480'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'post_category_id' => 'kategori', 'excerpt' => 'ringkasan', 'body' => 'isi artikel', 'cover_image' => 'gambar sampul', 'published_at' => 'tanggal terbit'];
    }
}
