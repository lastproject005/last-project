<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TolakRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['alasan' => ['required', 'string', 'max:500'], 'tanggal' => ['nullable', 'date']];
    }
}
