<x-layouts.admin :title="$wave->exists ? 'Ubah Gelombang' : 'Tambah Gelombang'">
    <form method="POST" action="{{ $wave->exists ? route('admin.spmb.gelombang.update', $wave) : route('admin.spmb.gelombang.store') }}" class="max-w-3xl">
        @csrf @if ($wave->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.field label="Tahun Pelajaran" name="academic_year_id" type="select" :options="$years->pluck('name', 'id')" :value="$wave->academic_year_id" required />
                <x-admin.field label="Nama Gelombang" name="name" :value="$wave->name" placeholder="Gelombang 1" required />
                <x-admin.field label="Tanggal Buka" name="opens_at" type="date" :value="$wave->opens_at" required />
                <x-admin.field label="Tanggal Tutup" name="closes_at" type="date" :value="$wave->closes_at" required />
                <x-admin.field label="Tanggal Pengumuman" name="announcement_date" type="date" :value="$wave->announcement_date" />
                <x-admin.field label="Batas Daftar Ulang" name="re_registration_deadline" type="date" :value="$wave->re_registration_deadline" />
                <x-admin.field label="Mulai Belajar" name="classes_start_date" type="date" :value="$wave->classes_start_date" />
                <x-admin.field label="Kuota (opsional)" name="quota" type="number" min="1" :value="$wave->quota" />
                <x-admin.field label="Aktif (formulir dapat diakses pada rentang tanggal buka–tutup)" name="is_active" type="checkbox" :value="$wave->is_active" span />
            </div>
        </x-admin.card>
        <div class="mt-5 flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.spmb.tahun-pelajaran.index') }}" class="btn-outline h-11">Batal</a></div>
    </form>
</x-layouts.admin>
