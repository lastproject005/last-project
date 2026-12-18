<?php

namespace App\Http\Requests\Admin;

use App\Models\PostCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriArtikelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('post_categories', 'name')->ignore($this->route('category'))],
            'color' => ['required', Rule::in(array_keys(PostCategory::COLORS))],
            'icon' => ['required', Rule::in(array_keys(PostCategory::ICONS))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
