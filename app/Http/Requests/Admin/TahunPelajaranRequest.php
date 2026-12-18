<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TahunPelajaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/', Rule::unique('academic_years', 'name')->ignore($this->route('academicYear'))],
            'start_date' => ['required', 'date'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['name.regex' => 'Format tahun pelajaran: 2027/2028.'];
    }

    public function attributes(): array
    {
        return ['name' => 'tahun pelajaran', 'start_date' => 'tanggal mulai'];
    }
}
