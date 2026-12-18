<?php

namespace App\Http\Requests\Pendaftaran;

use App\Models\Program;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Support\FormSchema;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

/**
 * Validasi penuh Langkah 1 (FR-F07). Aturan dibaca dari config/spmb.php
 * sehingga Paket A dan Paket B/C cukup menurunkan kelas ini.
 */
abstract class FormulirPendaftaranRequest extends FormRequest
{
    abstract protected function formKey(): string;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $input = $this->all();
        foreach (FormSchema::fields($this->formKey()) as $f) {
            $v = Arr::get($input, $f['name']);
            if (! is_string($v)) {
                continue;
            }
            $v = trim($v);
            $v = match ($f['type'] ?? 'text') {
                'tel', 'digits', 'money' => preg_replace('/\D/', '', $v),
                'decimal' => str_replace(',', '.', $v),
                default => $v,
            };
            Arr::set($input, $f['name'], $v === '' ? null : $v);
        }
        $this->replace($input);
    }

    public function rules(): array
    {
        $rules = FormSchema::rules($this->formKey());
        $rules['nik'][] = $this->nikBelumTerdaftar();

        return $rules + self::pernyataanRules();
    }

    public static function pernyataanRules(): array
    {
        return [
            'signed_place' => ['required', 'string', 'max:100'],
            'signed_date' => ['required', 'date'],
            'signer_name' => ['required', 'string', 'max:150'],
            'statement' => ['accepted'],
        ];
    }

    /** NIK unik per gelombang untuk pendaftaran yang sudah dikirim dan belum ditolak. */
    protected function nikBelumTerdaftar(): Closure
    {
        return function (string $attr, $value, Closure $fail) {
            $wave = RegistrationWave::current();
            $ada = Registration::nikTerdaftar($value, $wave?->id);
            if ($ada) {
                $fail('NIK ini sudah terdaftar pada gelombang ini. Silakan cek status pendaftaran Anda.');
            }
        };
    }

    public function attributes(): array
    {
        return FormSchema::attributes($this->formKey()) + [
            'signed_place' => 'tempat', 'signed_date' => 'tanggal', 'signer_name' => 'nama orang tua/wali', 'statement' => 'pernyataan',
        ];
    }

    public function messages(): array
    {
        return [
            'statement.accepted' => 'Centang pernyataan terlebih dahulu.',
            'phone.regex' => 'Nomor HP harus diawali 08 atau 628 dan berisi 10–14 angka.',
            'parents.*.phone.regex' => 'Nomor telepon harus diawali 08 atau 628 dan berisi 10–14 angka.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'kk_number.digits' => 'Nomor KK harus 16 digit angka.',
            'child_order.lte' => 'Anak ke- tidak boleh lebih besar dari jumlah bersaudara.',
            '*.required_unless' => 'Wajib diisi jika sedang bekerja atau mondok.',
        ];
    }

    public function program(): Program
    {
        return $this->route('program');
    }
}
