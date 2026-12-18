<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

/**
 * Membaca definisi formulir di config/spmb.php dan menyediakan:
 * daftar isian datar, aturan validasi, sanitasi draf, dan format tampilan nilai.
 */
class FormSchema
{
    /** @return array<int,array> isian datar (subheading diabaikan, social & child_order dipecah) */
    public static function fields(string $formKey): array
    {
        $out = [];
        foreach (config("spmb.formulir.$formKey") as $section) {
            foreach ($section['items'] as $item) {
                foreach ($item['fields'] as $f) {
                    if (isset($f['subheading'])) {
                        continue;
                    }
                    $f['type'] ??= 'text';
                    $f['section'] = $section['key'];
                    if ($f['type'] === 'social') {
                        foreach ($f['fields'] as $sub) {
                            $out[] = $sub + ['type' => 'text', 'rules' => ['nullable', 'string', 'max:100'], 'section' => $section['key']];
                        }

                        continue;
                    }
                    if ($f['type'] === 'child_order') {
                        $out[] = ['name' => 'child_order', 'type' => 'number', 'rules' => $f['rules'], 'section' => $section['key']];
                        $out[] = ['name' => 'siblings_total', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1', 'max:30'], 'section' => $section['key']];

                        continue;
                    }
                    $out[] = $f;
                }
            }
        }

        return $out;
    }

    public static function rules(string $formKey): array
    {
        $rules = [];
        foreach (self::fields($formKey) as $f) {
            $rules[$f['name']] = $f['rules'] ?? ['nullable', 'string', 'max:150'];
        }

        return $rules;
    }

    /** Nama atribut yang ramah untuk pesan validasi. */
    public static function attributes(string $formKey): array
    {
        $attr = [];
        foreach (config("spmb.formulir.$formKey") as $section) {
            foreach ($section['items'] as $item) {
                foreach ($item['fields'] as $f) {
                    if (isset($f['name'])) {
                        $label = preg_replace('/^[a-z0-9]+\.\s*/i', '', $f['summary'] ?? $f['label']);
                        $attr[$f['name']] = isset($item['title']) && $item['title'] !== '' && in_array($label, ['Ayah', 'Ibu', 'Nama', 'Tanggal', 'Alasan', 'Tempat lahir', 'Tanggal lahir'])
                            ? strtolower($item['title'].' '.$label) : strtolower($label);
                    }
                }
            }
        }
        $attr['nik'] = 'NIK';
        $attr['kk_number'] = 'nomor KK';
        $attr['siblings_total'] = 'jumlah bersaudara';
        $attr['child_order'] = 'anak ke-';

        return $attr;
    }

    /**
     * Sanitasi isian draf tanpa validasi wajib (FR-F04): nilai yang tidak sah dibuang
     * agar tidak memicu galat database, nilai sah disimpan apa adanya.
     *
     * @return array<string,mixed> kunci bertitik
     */
    public static function sanitize(string $formKey, array $input): array
    {
        $out = [];
        foreach (self::fields($formKey) as $f) {
            $v = Arr::get($input, $f['name']);
            $out[$f['name']] = self::coerce($f, $v);
        }

        return $out;
    }

    public static function coerce(array $f, $v)
    {
        if (is_array($v)) {
            return null;
        }
        $v = is_string($v) ? trim($v) : $v;
        if ($v === '' || $v === null) {
            return null;
        }

        switch ($f['type'] ?? 'text') {
            case 'date':
                try {
                    $d = Carbon::createFromFormat('Y-m-d', $v);

                    return $d && $d->year > 1900 && $d->year < 2100 ? $d->format('Y-m-d') : null;
                } catch (\Throwable) {
                    return null;
                }
            case 'number':
                return is_numeric($v) ? max(0, min(self::maksimal($f, 255), (int) $v)) : null;
            case 'decimal':
                $v = str_replace(',', '.', $v);

                return is_numeric($v) ? max(0, min(999, round((float) $v, 2))) : null;
            case 'money':
                $d = preg_replace('/\D/', '', (string) $v);

                return $d === '' ? null : min(4000000000, (int) $d);
            case 'tel':
            case 'digits':
                $d = preg_replace('/\D/', '', (string) $v);

                return $d === '' ? null : substr($d, 0, $f['type'] === 'tel' ? 15 : 16);
            case 'select':
            case 'radio':
                $opts = config('spmb.options.'.$f['options'], []);

                return array_key_exists((string) $v, $opts) ? (string) $v : null;
            case 'textarea':
                return mb_substr((string) $v, 0, self::maksimal($f, 500));
            default:
                return mb_substr((string) $v, 0, self::maksimal($f, 150));
        }
    }

    /** Batas dari aturan "max:N" pada config/spmb.php; draf tidak divalidasi, jadi nilainya dipotong. */
    private static function maksimal(array $f, int $bawaan): int
    {
        foreach ($f['rules'] ?? [] as $aturan) {
            if (is_string($aturan) && str_starts_with($aturan, 'max:')) {
                return (int) substr($aturan, 4);
            }
        }

        return $bawaan;
    }

    /** Format nilai untuk ringkasan Konfirmasi / admin / PDF. Kosong = "—". */
    public static function display(array $f, array $data): string
    {
        $type = $f['type'] ?? 'text';
        if ($type === 'child_order') {
            $a = Arr::get($data, 'child_order');
            $b = Arr::get($data, 'siblings_total');

            return $a ? "Anak ke-{$a} dari ".($b ?: '—').' bersaudara' : '—';
        }

        $v = Arr::get($data, $f['name']);
        if ($v === null || $v === '') {
            return '—';
        }

        return match ($type) {
            'date' => tanggal($v),
            'select', 'radio' => config('spmb.options.'.$f['options'].'.'.$v, (string) $v),
            'money' => rupiah($v),
            'decimal' => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',').(isset($f['addon']) ? ' '.$f['addon'] : ''),
            'tel' => preg_replace('/^(\d{4})(\d{4})(\d+)$/', '$1-$2-$3', (string) $v),
            default => (string) $v,
        };
    }

    /**
     * Baris ringkasan per bagian: [['heading' => ...] | ['label' => ..., 'value' => ..., 'span' => 1|2]]
     */
    public static function summary(array $section, array $data): array
    {
        $rows = [];
        foreach ($section['items'] as $item) {
            $groupNo = $item['group'] ?? null;
            $groupTitle = $item['title'] ?? null;
            foreach ($item['fields'] as $f) {
                if (isset($f['subheading'])) {
                    $rows[] = ['heading' => $f['subheading']];

                    continue;
                }
                $f['type'] ??= 'text';
                if ($f['type'] === 'social') {
                    foreach ($f['fields'] as $sub) {
                        $rows[] = ['label' => ($groupNo ? "$groupNo. " : '').'Akun Sosial Media — '.$sub['summary'], 'value' => self::display($sub + ['type' => 'text'], $data), 'span' => 1];
                    }

                    continue;
                }
                $plain = preg_replace('/^[a-z0-9]+\.\s*/i', '', $f['summary'] ?? $f['label']);
                if (isset($f['no'])) {
                    $label = $f['no'].'. '.($f['summary'] ?? $f['label']);
                } elseif ($groupTitle) {
                    $label = ($groupNo !== null && $groupNo !== '' ? $groupNo.'. ' : '').$groupTitle.($plain !== $groupTitle ? ' — '.$plain : '');
                } else {
                    $label = $plain;
                }
                $rows[] = ['label' => $label, 'value' => self::display($f, $data), 'span' => ($f['type'] === 'textarea' || ($f['span'] ?? 1) === 2 && in_array($f['type'], ['textarea'])) ? 2 : 1];
            }
        }

        return $rows;
    }

    /** Apakah bagian ini sudah diisi minimal satu nilai (untuk navigasi & admin). */
    public static function sectionFilled(array $section, array $data): bool
    {
        foreach ($section['items'] as $item) {
            foreach ($item['fields'] as $f) {
                if (isset($f['name']) && filled(Arr::get($data, $f['name']))) {
                    return true;
                }
            }
        }

        return false;
    }
}
