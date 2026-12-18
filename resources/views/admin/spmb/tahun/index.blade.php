<x-layouts.admin title="Tahun Pelajaran & Gelombang">
    <x-admin.page-header title="Tahun Pelajaran & Gelombang" subtitle="Atur jadwal pendaftaran, pengumuman, daftar ulang, dan mulai belajar.">
        <x-slot:actions>
            <a href="{{ route('admin.spmb.tahun-pelajaran.create') }}" class="btn-outline h-11"><x-icon name="plus" class="h-4 w-4" /> Tahun Pelajaran</a>
            <a href="{{ route('admin.spmb.gelombang.create') }}" class="btn-primary h-11"><x-icon name="plus" class="h-4 w-4" /> Gelombang</a>
        </x-slot:actions>
    </x-admin.page-header>
    <div class="space-y-5">
        @forelse ($years as $y)
            <x-admin.card :padding="false">
                <x-slot:title><a href="{{ route('admin.spmb.tahun-pelajaran.edit', $y) }}" class="hover:text-primary hover:underline" title="Klik untuk mengatur tahun pelajaran">TA {{ $y->name }}</a> @if ($y->is_active)<span class="badge ml-2 bg-success-100 text-success-dark">Aktif</span>@endif</x-slot:title>
                <x-slot:actions>
                    <div class="flex gap-1">
                        <a href="{{ route('admin.spmb.gelombang.create', ['tahun' => $y->id]) }}" class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-2.5 text-xs font-semibold text-primary hover:bg-primary-50"><x-icon name="plus" class="h-3.5 w-3.5" /> Gelombang</a>
                        <x-admin.delete :action="route('admin.spmb.tahun-pelajaran.destroy', $y)" confirm="Hapus tahun pelajaran beserta gelombangnya?" />
                    </div>
                </x-slot:actions>
                <div class="overflow-x-auto">
                    <table class="admin-table">
                        <thead><tr><th>Gelombang</th><th>Buka – Tutup</th><th>Pengumuman</th><th>Batas Daftar Ulang</th><th>Mulai Belajar</th><th>Kuota</th><th>Pendaftar</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($y->waves as $w)
                                @php $ph = $w->phase(); @endphp
                                <tr>
                                    <td class="font-semibold text-navy"><a href="{{ route('admin.spmb.gelombang.edit', $w) }}" class="hover:text-primary hover:underline" title="Klik untuk mengatur jadwal gelombang">{{ $w->name }}</a></td>
                                    <td class="whitespace-nowrap">{{ $w->rangeLabel() }}</td>
                                    <td class="whitespace-nowrap">{{ tanggal($w->announcement_date, 'j M Y') }}</td>
                                    <td class="whitespace-nowrap">{{ tanggal($w->re_registration_deadline, 'j M Y') }}</td>
                                    <td class="whitespace-nowrap">{{ tanggal($w->classes_start_date, 'j M Y') }}</td>
                                    <td>{{ $w->quota ?? '—' }}</td>
                                    <td>{{ $w->registrations_count }}</td>
                                    <td>
                                        @if (! $w->is_active)<span class="badge bg-[#EEF1F6] text-ink-soft">Nonaktif</span>
                                        @else<span @class(['badge', 'bg-success-100 text-success-dark' => $ph === 'dibuka', 'bg-primary-100 text-primary' => $ph === 'selesai', 'bg-accent-100 text-[#8A6100]' => $ph === 'akan_datang'])>{{ ['dibuka' => 'Dibuka', 'selesai' => 'Selesai', 'akan_datang' => 'Akan datang'][$ph] }}</span>@endif
                                    </td>
                                    <td class="whitespace-nowrap text-right"><x-admin.edit-link :href="route('admin.spmb.gelombang.edit', $w)" /><x-admin.delete :action="route('admin.spmb.gelombang.destroy', $w)" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center text-ink-soft">Belum ada gelombang.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-admin.card>
        @empty
            <x-admin.card><x-admin.empty text="Belum ada tahun pelajaran." icon="calendar" /></x-admin.card>
        @endforelse
    </div>
</x-layouts.admin>
