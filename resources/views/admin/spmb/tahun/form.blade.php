<x-layouts.admin :title="$year->exists ? 'Ubah Tahun Pelajaran' : 'Tambah Tahun Pelajaran'">
    <form method="POST" action="{{ $year->exists ? route('admin.spmb.tahun-pelajaran.update', $year) : route('admin.spmb.tahun-pelajaran.store') }}" class="max-w-xl">
        @csrf @if ($year->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="space-y-4">
                <x-admin.field label="Tahun Pelajaran" name="name" :value="$year->name" placeholder="2027/2028" required />
                <x-admin.field label="Tanggal Mulai Tahun Pelajaran" name="start_date" type="date" :value="$year->start_date" required />
                <x-admin.field label="Jadikan tahun pelajaran aktif (tampil di situs)" name="is_active" type="checkbox" :value="$year->is_active" />
            </div>
        </x-admin.card>
        <div class="mt-5 flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.spmb.tahun-pelajaran.index') }}" class="btn-outline h-11">Batal</a></div>
    </form>
</x-layouts.admin>
