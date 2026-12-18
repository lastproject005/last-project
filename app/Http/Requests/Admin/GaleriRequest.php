<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'gallery_category_id' => ['required', 'exists:gallery_categories,id'],
            'taken_at' => ['nullable', 'date'],
            'image' => [$this->route('item') ? 'nullable' : 'required', 'image', 'max:20480'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'show_on_home' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'gallery_category_id' => 'kategori', 'taken_at' => 'tanggal kegiatan', 'image' => 'foto'];
    }
}
