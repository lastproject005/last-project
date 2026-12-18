<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi SPMB PKBM MESRA
|--------------------------------------------------------------------------
| Definisi bagian formulir & dokumen wajib per paket (PRD bagian 8).
| Satu definisi ini dipakai oleh: formulir Langkah 1, validasi Form Request,
| ringkasan Konfirmasi Data, detail pendaftar di admin, dan PDF formulir.
|
| Jenis item di dalam "items":
|   ['group' => '1', 'title' => 'Nama Siswa', 'fields' => [...]]  judul bernomor + isian
|   ['fields' => [...]]                                            isian tanpa judul grup
|   ['subheading' => 'a. ...']  (di dalam fields)                  sub judul biru
| Atribut isian: name (path titik), label, no, type, rules, placeholder,
|   span (1/2), options, addon, addon_left, inputmode, summary.
*/

$wajib = ['required'];
$opsional = ['nullable'];
$teks = ['nullable', 'string', 'max:150'];
$tanggal = ['nullable', 'date'];
$angka = ['nullable', 'numeric', 'min:0', 'max:999'];

/* Bagian Ayah / Ibu / Wali Paket B & C (nomor 20–28, 29–37, 38–46) */
$orangTua = function (string $tipe, int $n, bool $wajibNama) use ($teks, $tanggal) {
    $p = "parents.$tipe.";

    return [
        ['fields' => [
            ['no' => $n, 'name' => $p.'name', 'label' => 'Nama', 'span' => 2,
                'rules' => $wajibNama ? ['required', 'string', 'max:150'] : $teks],
        ]],
        ['group' => $n + 1, 'title' => 'Tempat Tanggal Lahir', 'fields' => [
            ['name' => $p.'birth_place', 'label' => 'Tempat lahir', 'rules' => ['nullable', 'string', 'max:100']],
            ['name' => $p.'birth_date', 'label' => 'Tanggal lahir', 'type' => 'date', 'rules' => array_merge($tanggal, ['before:today'])],
        ]],
        ['fields' => [
            ['no' => $n + 2, 'name' => $p.'religion', 'label' => 'Agama', 'type' => 'select', 'options' => 'religion', 'rules' => ['nullable', 'string', 'max:30']],
            ['no' => $n + 3, 'name' => $p.'citizenship', 'label' => 'Kewarganegaraan', 'type' => 'select', 'options' => 'citizenship', 'rules' => ['nullable', 'in:WNI,WNA']],
            ['no' => $n + 4, 'name' => $p.'education', 'label' => 'Pendidikan', 'type' => 'select', 'options' => 'education', 'rules' => ['nullable', 'string', 'max:30']],
            ['no' => $n + 5, 'name' => $p.'occupation', 'label' => 'Pekerjaan', 'rules' => $teks],
            ['no' => $n + 6, 'name' => $p.'monthly_income', 'label' => 'Penghasilan per Bulan', 'type' => 'money',
                'placeholder' => 'Contoh: 2.500.000', 'rules' => ['nullable', 'integer', 'min:0', 'max:4000000000']],
        ]],
        ['group' => $n + 7, 'title' => 'Alamat / Nomor Telpon', 'fields' => [
            ['name' => $p.'address', 'label' => 'Alamat', 'type' => 'textarea', 'span' => 2, 'rules' => ['nullable', 'string', 'max:500']],
            ['name' => $p.'phone', 'label' => 'Nomor telepon', 'type' => 'tel', 'placeholder' => '08xx-xxxx-xxxx', 'rules' => ['nullable', 'regex:/^(08|628)[0-9]{8,12}$/']],
        ]],
        ['group' => $n + 8, 'title' => 'Masih Hidup / Meninggal Dunia', 'fields' => [
            ['name' => $p.'is_alive', 'label' => 'Status', 'type' => 'radio', 'options' => 'is_alive', 'span' => 2, 'rules' => ['nullable', 'boolean']],
        ]],
    ];
};

/* Identitas kependudukan (tambahan PRD: NIK wajib, Nomor KK opsional) */
$identitas = ['group' => '', 'title' => 'Identitas Kependudukan', 'fields' => [
    ['name' => 'nik', 'label' => 'a. NIK (16 digit)', 'type' => 'digits', 'maxlength' => 16, 'placeholder' => 'Sesuai Kartu Keluarga',
        'rules' => ['required', 'digits:16'], 'summary' => 'NIK'],
    ['name' => 'kk_number', 'label' => 'b. Nomor Kartu Keluarga', 'type' => 'digits', 'maxlength' => 16, 'placeholder' => 'Opsional',
        'rules' => ['nullable', 'digits:16'], 'summary' => 'Nomor KK'],
]];

return [

    'cek_status' => [
        'maks_gagal' => 20,    // pencarian gagal berturut-turut sebelum IP diblokir
        'blokir_menit' => 15,
    ],
    'usia_gratis' => 21, // di bawah usia ini gratis (dihitung pada tanggal mulai belajar)
    'usia_minimal' => ['A' => 7, 'B' => 12, 'C' => 15], // di bawah ini muncul peringatan kesesuaian jenjang
    'draf_cookie' => 'spmb_draf',
    'draf_hari' => 30,
    'batas_perbaikan_hari' => 6,
    'tempat_default' => 'Tanjung Selamat',
    'whatsapp' => env('SPMB_WHATSAPP', '6281260074354'),

    'options' => [
        'gender' => ['L' => 'Laki-Laki', 'P' => 'Perempuan'],
        'religion' => [
            'Islam' => 'Islam', 'Kristen Protestan' => 'Kristen Protestan', 'Katolik' => 'Katolik',
            'Hindu' => 'Hindu', 'Buddha' => 'Buddha', 'Konghucu' => 'Konghucu',
        ],
        'citizenship' => ['WNI' => 'WNI', 'WNA' => 'WNA'],
        'blood_type' => ['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O', 'tidak_tahu' => 'Tidak tahu'],
        'education' => [
            'tidak_sekolah' => 'Tidak sekolah', 'sd' => 'SD / Sederajat', 'smp' => 'SMP / Sederajat',
            'sma' => 'SMA / Sederajat', 'd1_d3' => 'D1–D3', 's1' => 'S1', 's2' => 'S2', 's3' => 'S3',
        ],
        'orphan_status' => ['tidak' => 'Tidak', 'yatim' => 'Yatim', 'piatu' => 'Piatu', 'yatim_piatu' => 'Yatim Piatu'],
        'is_alive' => ['1' => 'Masih Hidup', '0' => 'Meninggal Dunia'],
        'current_activity' => ['bekerja' => 'Bekerja', 'mondok' => 'Mondok', 'tidak' => 'Tidak keduanya'],
    ],

    /* Dokumen persyaratan (PRD 8.4). Deskripsi foto & ijazah menyesuaikan paket. */
    'dokumen' => [
        'akta' => ['label' => 'Foto Akta Kelahiran', 'short' => 'Akta Kelahiran', 'icon' => 'file-text',
            'desc' => 'Foto halaman akta kelahiran yang memuat nama dan tanggal lahir.'],
        'kk' => ['label' => 'Foto Kartu Keluarga (KK)', 'short' => 'Kartu Keluarga', 'icon' => 'id-card',
            'desc' => 'Pastikan nama siswa dan nomor KK terlihat jelas.'],
        'foto' => ['label' => 'Foto Siswa Formal', 'short' => 'Pas Foto', 'icon' => 'user',
            'desc' => 'Pakaian rapi, wajah menghadap depan, latar :warna.'],
        'ijazah' => ['label' => 'Foto Ijazah Terakhir', 'short' => 'Ijazah Terakhir', 'icon' => 'graduation-cap',
            'desc' => 'Ijazah :jenjang.'],
    ],

    /* Bagian formulir Paket A (Frame) — 6 bagian, 21 nomor isian */
    'formulir' => [

        'a' => [
            ['key' => 'a', 'title' => 'Keterangan Peserta Didik', 'items' => [
                ['group' => 1, 'title' => 'Nama Siswa', 'fields' => [
                    ['name' => 'full_name', 'label' => 'a. Nama Lengkap', 'span' => 2, 'placeholder' => 'Sesuai akta kelahiran',
                        'rules' => ['required', 'string', 'max:150']],
                    ['name' => 'nickname', 'label' => 'b. Panggilan', 'rules' => ['nullable', 'string', 'max:50']],
                ]],
                $identitas,
                ['group' => 2, 'title' => 'Jenis Kelamin', 'fields' => [
                    ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'radio', 'options' => 'gender', 'span' => 2, 'rules' => ['required', 'in:L,P']],
                ]],
                ['group' => 3, 'title' => 'Tempat Tanggal Lahir', 'fields' => [
                    ['name' => 'birth_place', 'label' => 'Tempat lahir', 'rules' => ['required', 'string', 'max:100']],
                    ['name' => 'birth_date', 'label' => 'Tanggal lahir', 'type' => 'date', 'rules' => ['required', 'date', 'before:today']],
                ]],
                ['fields' => [
                    ['no' => 4, 'name' => 'religion', 'label' => 'Agama', 'type' => 'select', 'options' => 'religion', 'rules' => ['required', 'string', 'max:30']],
                    ['no' => 5, 'name' => 'citizenship', 'label' => 'Kewarganegaraan', 'type' => 'select', 'options' => 'citizenship', 'rules' => ['required', 'in:WNI,WNA']],
                    ['no' => 6, 'name' => 'sibling_count', 'label' => 'Jumlah Saudara', 'type' => 'number', 'placeholder' => 'Contoh: 2', 'rules' => ['nullable', 'integer', 'min:0', 'max:30']],
                    ['no' => 7, 'name' => 'daily_language', 'label' => 'Bahasa Sehari-hari', 'placeholder' => 'Contoh: Bahasa Indonesia', 'rules' => ['nullable', 'string', 'max:50']],
                    ['no' => 8, 'name' => 'blood_type', 'label' => 'Golongan Darah', 'type' => 'select', 'options' => 'blood_type', 'rules' => ['nullable', 'in:A,B,AB,O,tidak_tahu']],
                    ['no' => 9, 'name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'span' => 2, 'placeholder' => 'Jalan, RT/RW, desa/kelurahan, kecamatan', 'rules' => ['required', 'string', 'max:500']],
                    ['no' => 10, 'name' => 'phone', 'label' => 'Nomor HP', 'type' => 'tel', 'placeholder' => '08xx-xxxx-xxxx', 'rules' => ['required', 'regex:/^(08|628)[0-9]{8,12}$/']],
                    ['no' => 11, 'name' => 'living_with', 'label' => 'Bertempat Tinggal Dengan', 'placeholder' => 'Orang tua / wali / lainnya', 'rules' => ['nullable', 'string', 'max:50']],
                    ['no' => 12, 'name' => 'distance_km', 'label' => 'Jarak Ke Sekolah', 'type' => 'decimal', 'addon' => 'km', 'placeholder' => 'Contoh: 2', 'rules' => $angka],
                ]],
            ]],
            ['key' => 'b', 'title' => 'Keterangan Orang Tua / Wali Siswa', 'items' => [
                ['group' => 13, 'title' => 'Nama Orang Tua', 'fields' => [
                    ['name' => 'parents.ayah.name', 'label' => 'a. Ayah', 'rules' => $teks],
                    ['name' => 'parents.ibu.name', 'label' => 'b. Ibu', 'rules' => ['required', 'string', 'max:150']],
                ]],
                ['group' => 14, 'title' => 'Pendidikan Tertinggi', 'fields' => [
                    ['name' => 'parents.ayah.education', 'label' => 'a. Ayah', 'type' => 'select', 'options' => 'education', 'rules' => ['nullable', 'string', 'max:30']],
                    ['name' => 'parents.ibu.education', 'label' => 'b. Ibu', 'type' => 'select', 'options' => 'education', 'rules' => ['nullable', 'string', 'max:30']],
                ]],
                ['group' => 15, 'title' => 'Pekerjaan', 'fields' => [
                    ['name' => 'parents.ayah.occupation', 'label' => 'a. Ayah', 'rules' => $teks],
                    ['name' => 'parents.ibu.occupation', 'label' => 'b. Ibu', 'rules' => $teks],
                ]],
                ['group' => 16, 'title' => 'Wali Murid', 'fields' => [
                    ['name' => 'parents.wali.name', 'label' => 'a. Nama', 'rules' => $teks],
                    ['name' => 'parents.wali.relationship', 'label' => 'b. Hubungan Keluarga', 'rules' => ['nullable', 'string', 'max:50']],
                    ['name' => 'parents.wali.education', 'label' => 'c. Pendidikan Terakhir', 'type' => 'select', 'options' => 'education', 'rules' => ['nullable', 'string', 'max:30']],
                    ['name' => 'parents.wali.occupation', 'label' => 'd. Pekerjaan', 'rules' => $teks],
                ]],
            ]],
            ['key' => 'c', 'title' => 'Perkembangan Siswa', 'items' => [
                ['group' => 17, 'title' => 'Pendidikan Sebelumnya', 'fields' => [
                    ['subheading' => 'a. Masuk menjadi siswa baru tingkat I'],
                    ['name' => 'school.new_school_name', 'label' => '1. Asal Sekolah', 'rules' => $teks],
                    ['name' => 'school.sttb_date_number', 'label' => '2. Tanggal dan Nomor STTB', 'rules' => $teks],
                    ['subheading' => 'b. Pindah dari sekolah lain'],
                    ['name' => 'school.transfer_school', 'label' => '1. Asal Sekolah', 'rules' => $teks],
                    ['name' => 'school.transfer_grade', 'label' => '2. Dari Tingkat', 'rules' => ['nullable', 'string', 'max:50']],
                    ['name' => 'school.transfer_accepted_date', 'label' => '3. Diterima Tanggal', 'type' => 'date', 'rules' => $tanggal],
                ]],
                ['group' => 18, 'title' => 'Keadaan Jasmani', 'fields' => [
                    ['name' => 'weight_kg', 'label' => 'a. Berat Badan', 'type' => 'decimal', 'addon' => 'Kg', 'rules' => $angka],
                    ['name' => 'height_cm', 'label' => 'b. Tinggi Badan', 'type' => 'decimal', 'addon' => 'Cm', 'rules' => $angka],
                    ['name' => 'illness', 'label' => 'c. Penyakit', 'rules' => $teks],
                    ['name' => 'physical_skill', 'label' => 'd. Keahlian Jasmani', 'rules' => $teks],
                ]],
            ]],
            ['key' => 'd', 'title' => 'Bea Siswa', 'optional' => true, 'items' => [
                ['fields' => [
                    ['no' => 19, 'name' => 'school.scholarship', 'label' => 'Jenis Bea Siswa', 'span' => 2, 'rules' => $teks],
                ]],
            ]],
            ['key' => 'e', 'title' => 'Meninggalkan Sekolah', 'optional' => true, 'items' => [
                ['group' => 20, 'title' => 'Tamat Belajar', 'fields' => [
                    ['name' => 'school.graduation_year', 'label' => 'a. Tahun Tamat', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:1950', 'max:2100']],
                    ['name' => 'school.certificate_number', 'label' => 'b. Nomor Ijazah / STTB', 'rules' => $teks],
                    ['name' => 'school.continued_to', 'label' => 'c. Melanjutkan ke Sekolah', 'span' => 2, 'rules' => $teks],
                ]],
                ['group' => 21, 'title' => 'Keluar Sekolah', 'fields' => [
                    ['name' => 'school.left_date', 'label' => 'a. Tanggal', 'type' => 'date', 'rules' => $tanggal],
                    ['name' => 'school.left_reason', 'label' => 'b. Alasan', 'rules' => $teks],
                ]],
            ]],
            ['key' => 'f', 'title' => 'Kegemaran Siswa', 'items' => [
                ['fields' => [
                    ['name' => 'hobby', 'label' => 'a. Hobi', 'summary' => 'Hobi', 'rules' => ['nullable', 'string', 'max:100']],
                    ['name' => 'ambition', 'label' => 'b. Cita-Cita', 'summary' => 'Cita-Cita', 'rules' => ['nullable', 'string', 'max:100']],
                ]],
            ]],
        ],

        /* Bagian formulir Paket B & C (Frame 4, Frame 8) — 10 bagian, 52 nomor isian */
        'bc' => [
            ['key' => 'a', 'title' => 'Keterangan Tentang Diri Siswa', 'items' => [
                ['group' => 1, 'title' => 'Nama Siswa', 'fields' => [
                    ['name' => 'full_name', 'label' => 'a. Nama Lengkap', 'span' => 2, 'placeholder' => 'Sesuai akta kelahiran',
                        'rules' => ['required', 'string', 'max:150']],
                    ['name' => 'nickname', 'label' => 'b. Nama Panggilan', 'rules' => ['nullable', 'string', 'max:50']],
                ]],
                $identitas,
                ['group' => 2, 'title' => 'Jenis Kelamin', 'fields' => [
                    ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'radio', 'options' => 'gender', 'span' => 2, 'rules' => ['required', 'in:L,P']],
                ]],
                ['group' => 3, 'title' => 'Tempat Tanggal Lahir', 'fields' => [
                    ['name' => 'birth_place', 'label' => 'Tempat lahir', 'rules' => ['required', 'string', 'max:100']],
                    ['name' => 'birth_date', 'label' => 'Tanggal lahir', 'type' => 'date', 'rules' => ['required', 'date', 'before:today']],
                ]],
                ['fields' => [
                    ['no' => 4, 'name' => 'religion', 'label' => 'Agama', 'type' => 'select', 'options' => 'religion', 'rules' => ['required', 'string', 'max:30']],
                    ['no' => 5, 'name' => 'citizenship', 'label' => 'Kewarganegaraan', 'type' => 'select', 'options' => 'citizenship', 'rules' => ['required', 'in:WNI,WNA']],
                ]],
                ['group' => 6, 'title' => 'Anak Keberapa', 'fields' => [
                    ['name' => 'child_order', 'label' => 'Anak ke- / dari', 'type' => 'child_order', 'span' => 2,
                        'summary' => 'Anak ke- dari bersaudara', 'rules' => ['required', 'integer', 'min:1', 'max:30', 'lte:siblings_total']],
                    ['name' => 'step_siblings', 'label' => 'a. Jumlah Saudara Tiri', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:30']],
                    ['name' => 'adopted_siblings', 'label' => 'b. Jumlah Saudara Angkat', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:30']],
                ]],
                ['fields' => [
                    ['no' => 7, 'name' => 'orphan_status', 'label' => 'Anak Yatim / Piatu / Yatim Piatu', 'type' => 'select', 'options' => 'orphan_status', 'rules' => ['nullable', 'in:tidak,yatim,piatu,yatim_piatu']],
                    ['no' => 8, 'name' => 'daily_language', 'label' => 'Bahasa Sehari-hari di Rumah', 'placeholder' => 'Contoh: Bahasa Indonesia', 'rules' => ['nullable', 'string', 'max:50']],
                ]],
            ]],
            ['key' => 'b', 'title' => 'Keterangan Tempat Tinggal', 'items' => [
                ['fields' => [
                    ['no' => 9, 'name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'span' => 2, 'placeholder' => 'Jalan, RT/RW, desa/kelurahan, kecamatan', 'rules' => ['required', 'string', 'max:500']],
                    ['no' => 10, 'name' => 'phone', 'label' => 'Nomor Telepon', 'type' => 'tel', 'placeholder' => '08xx-xxxx-xxxx', 'rules' => ['required', 'regex:/^(08|628)[0-9]{8,12}$/']],
                    ['no' => 11, 'name' => 'living_with', 'label' => 'Tinggal Bersama', 'placeholder' => 'Orang tua / wali / lainnya', 'rules' => ['nullable', 'string', 'max:50']],
                    ['no' => 12, 'name' => 'distance_km', 'label' => 'Jarak Ke Sekolah', 'type' => 'decimal', 'addon' => 'km', 'placeholder' => 'Contoh: 2', 'rules' => $angka],
                ]],
            ]],
            ['key' => 'c', 'title' => 'Keterangan Kesehatan', 'items' => [
                ['fields' => [
                    ['no' => 13, 'name' => 'blood_type', 'label' => 'Golongan Darah', 'type' => 'select', 'options' => 'blood_type', 'rules' => ['nullable', 'in:A,B,AB,O,tidak_tahu']],
                    ['no' => 14, 'name' => 'illness', 'label' => 'Penyakit yang Pernah Diderita', 'span' => 2, 'placeholder' => 'TBC / Cacar / Malaria / dll', 'rules' => $teks],
                    ['no' => 15, 'name' => 'physical_abnormality', 'label' => 'Kelainan Jasmani', 'span' => 2, 'placeholder' => 'Kosongkan jika tidak ada', 'rules' => $teks],
                ]],
                ['group' => 16, 'title' => 'Tinggi dan Berat Badan', 'fields' => [
                    ['name' => 'height_cm', 'label' => 'Tinggi badan', 'type' => 'decimal', 'addon' => 'Cm', 'rules' => $angka],
                    ['name' => 'weight_kg', 'label' => 'Berat badan', 'type' => 'decimal', 'addon' => 'Kg', 'rules' => $angka],
                ]],
            ]],
            ['key' => 'd', 'title' => 'Keterangan Pendidikan', 'items' => [
                ['group' => 17, 'title' => 'Pendidikan Sebelumnya', 'fields' => [
                    ['name' => 'school.graduated_from', 'label' => 'a. Lulusan dari', 'rules' => ['required', 'string', 'max:150']],
                    ['name' => 'school.sttb_date_number', 'label' => 'b. Tanggal & Nomor STTB', 'rules' => $teks],
                    ['name' => 'school.study_length', 'label' => 'c. Lama Belajar', 'rules' => ['nullable', 'string', 'max:50']],
                ]],
                ['group' => 18, 'title' => 'Pindahan', 'fields' => [
                    ['name' => 'school.transfer_school', 'label' => 'a. Dari Sekolah', 'rules' => $teks],
                    ['name' => 'school.transfer_reason', 'label' => 'b. Alasan', 'rules' => $teks],
                ]],
                ['group' => 19, 'title' => 'Diterima di Sekolah Ini', 'fields' => [
                    ['name' => 'school.accepted_grade', 'label' => 'a. Di Tingkat', 'rules' => ['nullable', 'string', 'max:50']],
                    ['name' => 'school.accepted_group', 'label' => 'b. Kelompok', 'rules' => ['nullable', 'string', 'max:50']],
                    ['name' => 'school.accepted_date', 'label' => 'c. Tanggal', 'type' => 'date', 'rules' => $tanggal],
                ]],
            ]],
            ['key' => 'e', 'title' => 'Keterangan Ayah Kandung', 'items' => $orangTua('ayah', 20, true)],
            ['key' => 'f', 'title' => 'Keterangan Ibu Kandung', 'items' => $orangTua('ibu', 29, true)],
            ['key' => 'g', 'title' => 'Keterangan Tentang Wali', 'optional' => true, 'items' => $orangTua('wali', 38, false)],
            ['key' => 'h', 'title' => 'Kegemaran Siswa', 'items' => [
                ['fields' => [
                    ['no' => 47, 'name' => 'hobby', 'label' => 'Hobi', 'rules' => ['nullable', 'string', 'max:100']],
                    ['no' => 48, 'name' => 'ambition', 'label' => 'Cita-cita', 'rules' => ['nullable', 'string', 'max:100']],
                ]],
            ]],
            ['key' => 'i', 'title' => 'Keterangan Perkembangan Siswa', 'optional' => true, 'items' => [
                ['fields' => [
                    ['no' => 49, 'name' => 'school.scholarship', 'label' => 'Menerima Bea Siswa', 'span' => 2, 'rules' => $teks],
                ]],
                ['group' => 50, 'title' => 'Meninggalkan Sekolah', 'fields' => [
                    ['name' => 'school.left_date', 'label' => 'a. Tanggal', 'type' => 'date', 'rules' => $tanggal],
                    ['name' => 'school.left_reason', 'label' => 'b. Alasan', 'rules' => $teks],
                ]],
                ['group' => 51, 'title' => 'Akhir Pendidikan', 'fields' => [
                    ['name' => 'school.graduation_status', 'label' => 'a. Tamat Belajar', 'rules' => ['nullable', 'string', 'max:50']],
                    ['name' => 'school.certificate_number', 'label' => 'b. STTB Nomor', 'rules' => $teks],
                ]],
            ]],
            ['key' => 'j', 'title' => 'Keterangan Saat Ini', 'items' => [
                ['group' => 52, 'title' => 'Bekerja / Mondok', 'fields' => [
                    ['name' => 'current_activity', 'label' => 'Status saat ini', 'type' => 'radio', 'options' => 'current_activity', 'span' => 2,
                        'rules' => ['required', 'in:bekerja,mondok,tidak']],
                    ['name' => 'activity_started_at', 'label' => 'a. Mulai Bekerja / Mondok', 'type' => 'date',
                        'rules' => ['nullable', 'required_unless:current_activity,tidak', 'date']],
                    ['name' => 'institution_name', 'label' => 'b. Nama Instansi / Pesantren',
                        'rules' => ['nullable', 'required_unless:current_activity,tidak', 'string', 'max:150']],
                    ['name' => 'institution_address', 'label' => 'c. Alamat Instansi / Pesantren', 'type' => 'textarea', 'span' => 2,
                        'rules' => ['nullable', 'string', 'max:500']],
                    ['name' => 'social', 'label' => 'd. Akun Sosial Media', 'type' => 'social', 'span' => 2, 'fields' => [
                        ['name' => 'social_facebook', 'addon' => 'FB', 'summary' => 'Facebook'],
                        ['name' => 'social_instagram', 'addon' => 'IG', 'summary' => 'Instagram'],
                        ['name' => 'social_tiktok', 'addon' => 'TIKTOK', 'summary' => 'TikTok'],
                    ]],
                ]],
            ]],
        ],
    ],
];
