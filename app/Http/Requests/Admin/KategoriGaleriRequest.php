<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriGaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('gallery_categories', 'name')->ignore($this->route('category'))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
