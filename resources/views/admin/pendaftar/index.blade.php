@use('App\Enums\RegistrationStatus', 'S')
<x-layouts.admin title="Pendaftar">
    <x-admin.page-header title="Data Pendaftar" subtitle="Filter, cari, verifikasi, dan umumkan hasil SPMB.">
        <x-slot:actions>
            <a href="{{ route('admin.pendaftar.ekspor', request()->query()) }}" class="btn-outline h-11"><x-icon name="file-spreadsheet" class="h-4 w-4 text-success" /> Ekspor Excel</a>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="GET" class="mb-5 grid gap-3 rounded-[20px] border border-line bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="relative sm:col-span-2 lg:col-span-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft" />
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama / nomor / NIK" class="input h-11 pl-10 text-sm" aria-label="Cari">
        </div>
        <select name="paket" class="input h-11 text-sm" aria-label="Paket"><option value="">Semua paket</option>@foreach ($programs as $p)<option value="{{ $p->code }}" @selected(request('paket') === $p->code)>{{ $p->name }}</option>@endforeach</select>
        <select name="gelombang" class="input h-11 text-sm" aria-label="Gelombang"><option value="">Semua gelombang</option>@foreach ($waves as $w)<option value="{{ $w->id }}" @selected(request('gelombang') == $w->id)>{{ $w->name }} · {{ $w->academicYear?->name }}</option>@endforeach</select>
        <select name="status" class="input h-11 text-sm" aria-label="Status"><option value="">Semua status</option>@foreach (S::options() as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select>
        <input type="date" name="dari" value="{{ request('dari') }}" class="input h-11 text-sm" aria-label="Dari tanggal">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="input h-11 text-sm" aria-label="Sampai tanggal">
        <div class="flex gap-2"><button class="btn-primary h-11 flex-1 px-4"><x-icon name="filter" class="h-4 w-4" /> Filter</button>@if (request()->query())<a href="{{ route('admin.pendaftar.index') }}" class="btn-outline h-11 px-3" aria-label="Reset filter"><x-icon name="x" class="h-4 w-4" /></a>@endif</div>
    </form>

    <div x-data="bulkSelect" class="overflow-hidden rounded-[20px] border border-line bg-white">
        {{-- Pengumuman massal (FR-A05) --}}
        <form method="POST" action="{{ route('admin.pengumuman') }}" x-show="selected.length" x-cloak x-data="{ aksi: 'terima' }" class="flex flex-wrap items-end gap-3 border-b border-line bg-accent-50 px-4 py-3" onsubmit="return confirm('Umumkan hasil untuk pendaftar terpilih?')">
            @csrf
            <template x-for="id in selected" :key="id"><input type="hidden" name="ids[]" :value="id"></template>
            <p class="self-center text-sm font-semibold text-navy"><span x-text="selected.length"></span> dipilih</p>
            <select name="aksi" x-model="aksi" class="input h-10 w-auto text-sm" aria-label="Aksi"><option value="terima">Terima</option><option value="tolak">Tolak</option></select>
            <input type="date" name="tanggal" value="{{ now()->toDateString() }}" class="input h-10 w-auto text-sm" aria-label="Tanggal pengumuman">
            <input x-show="aksi === 'tolak'" name="alasan" placeholder="Alasan penolakan" class="input h-10 w-64 text-sm" aria-label="Alasan">
            <button class="btn-navy h-10 px-4 text-sm"><x-icon name="megaphone" class="h-4 w-4" /> Umumkan</button>
            <p class="w-full text-xs text-ink-soft">Hanya pendaftar berstatus <strong>Berkas Terverifikasi</strong> yang diproses.</p>
        </form>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr>
                    <th class="w-10"><input type="checkbox" class="h-4 w-4 rounded border-[#9AA3B5] text-primary" aria-label="Pilih semua" @change="toggleAll($event, @js($rows->getCollection()->pluck('uuid')))"></th>
                    <th>Nomor</th><th>Nama</th><th>Paket</th><th>Gelombang</th><th>Status</th><th>Tanggal Daftar</th><th class="text-right">Aksi</th>
                </tr></thead>
                <tbody>
                    @forelse ($rows as $r)
                        <tr class="hover:bg-surface-soft">
                            <td><input type="checkbox" value="{{ $r->uuid }}" x-model="selected" class="h-4 w-4 rounded border-[#9AA3B5] text-primary" aria-label="Pilih {{ $r->full_name }}"></td>
                            <td class="whitespace-nowrap font-semibold"><a href="{{ route('admin.pendaftar.show', $r) }}" class="text-primary hover:underline">{{ $r->registration_number }}</a></td>
                            <td><p class="font-semibold text-navy">{{ $r->full_name }}</p><p class="text-xs text-ink-soft">NIK {{ $r->nik }}</p></td>
                            <td>{{ $r->program?->name }}</td>
                            <td class="whitespace-nowrap">{{ $r->wave?->name }}</td>
                            <td><x-admin.status-badge :status="$r->status" /></td>
                            <td class="whitespace-nowrap text-ink-soft">{{ tanggal($r->submitted_at, 'j M Y, H.i') }}</td>
                            <td class="text-right"><a href="{{ route('admin.pendaftar.show', $r) }}" class="inline-flex min-h-[36px] items-center gap-1 rounded-lg px-2.5 text-xs font-semibold text-primary hover:bg-primary-50">Detail <x-icon name="chevron-right" class="h-3.5 w-3.5" /></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><x-admin.empty text="Tidak ada pendaftar yang cocok dengan filter." icon="users" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line px-4 py-4 sm:flex-row">
            <p class="text-xs text-ink-soft">Menampilkan {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} dari {{ $rows->total() }} pendaftar</p>
            {{ $rows->links() }}
        </div>
    </div>
</x-layouts.admin>
