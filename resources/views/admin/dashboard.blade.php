@use('App\Enums\RegistrationStatus', 'S')
<x-layouts.admin title="Dashboard">
    @php $max = max(1, $grafik->max('n')); @endphp
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Total Pendaftar', $total, 'users', 'bg-primary text-white', route('admin.pendaftar.index')],
            ['Perlu Diproses', $perluTindakan, 'clipboard-list', 'bg-accent text-navy', route('admin.pendaftar.index', ['status' => 'submitted'])],
            ['Diterima', ($perStatus['accepted'] ?? 0) + ($perStatus['re_registered'] ?? 0), 'badge-check', 'bg-success text-white', route('admin.pendaftar.index', ['status' => 'accepted'])],
            ['Draf Aktif (30 hari)', $drafAktif, 'file', 'bg-navy text-accent', null],
        ] as [$lbl, $n, $ic, $cls, $href])
            <div class="relative rounded-[20px] border border-line bg-white p-5">
                <span class="grid h-11 w-11 place-items-center rounded-xl {{ $cls }}"><x-icon :name="$ic" class="h-5 w-5" /></span>
                <p class="mt-4 text-3xl font-bold text-navy">{{ number_format($n, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-ink-soft">{{ $lbl }}</p>
                @if ($href)<a href="{{ $href }}" class="absolute inset-0" aria-label="Lihat {{ $lbl }}"></a>@endif
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
        <x-admin.card title="Pendaftar per Hari (30 hari terakhir)">
            <div class="flex h-48 items-end gap-1" role="img" aria-label="Grafik jumlah pendaftar per hari">
                @foreach ($grafik as $g)
                    <div class="group relative flex-1">
                        <div class="w-full rounded-t bg-primary/80 transition group-hover:bg-accent" style="height: {{ max(2, round($g['n'] / $max * 180)) }}px"></div>
                        <span class="pointer-events-none absolute -top-8 left-1/2 hidden -translate-x-1/2 whitespace-nowrap rounded bg-navy px-2 py-1 text-[10px] text-white group-hover:block">{{ tanggal($g['tanggal'], 'j M') }}: {{ $g['n'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-[11px] text-ink-soft"><span>{{ tanggal($grafik->first()['tanggal'], 'j M') }}</span><span>{{ tanggal($grafik->last()['tanggal'], 'j M') }}</span></div>
        </x-admin.card>

        <x-admin.card title="Per Status">
            <ul class="space-y-2.5">
                @foreach (S::options() as $val => $lbl)
                    <li><a href="{{ route('admin.pendaftar.index', ['status' => $val]) }}" class="flex items-center justify-between gap-3 rounded-lg px-1 py-1 hover:bg-surface-soft">
                        <x-admin.status-badge :status="S::from($val)" />
                        <span class="text-sm font-bold text-navy">{{ $perStatus[$val] ?? 0 }}</span>
                    </a></li>
                @endforeach
            </ul>
        </x-admin.card>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
        <x-admin.card title="10 Pendaftar Terbaru" :padding="false">
            <x-slot:actions><a href="{{ route('admin.pendaftar.index') }}" class="text-xs font-semibold text-primary hover:underline">Lihat semua →</a></x-slot:actions>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead><tr><th>Nomor</th><th>Nama</th><th>Paket</th><th>Status</th><th>Tanggal</th></tr></thead>
                    <tbody>
                        @forelse ($terbaru as $r)
                            <tr class="hover:bg-surface-soft">
                                <td class="whitespace-nowrap font-semibold"><a href="{{ route('admin.pendaftar.show', $r) }}" class="text-primary hover:underline">{{ $r->registration_number }}</a></td>
                                <td>{{ $r->full_name }}</td><td class="whitespace-nowrap">{{ $r->program->name }}</td>
                                <td><x-admin.status-badge :status="$r->status" /></td>
                                <td class="whitespace-nowrap text-ink-soft">{{ tanggal($r->submitted_at, 'j M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-admin.empty text="Belum ada pendaftar." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>

        <div class="space-y-6">
            <x-admin.card title="Per Paket">
                <ul class="space-y-3">
                    @foreach ($perPaket as $p)
                        @php $pct = $total ? round($p->registrations_count / $total * 100) : 0; @endphp
                        <li>
                            <div class="flex justify-between text-sm"><span class="font-semibold text-navy">{{ $p->fullName() }}</span><span class="font-bold text-navy">{{ $p->registrations_count }}</span></div>
                            <div class="mt-1.5 h-2 rounded-full bg-[#EEF1F6]"><div class="h-full rounded-full {{ $p->code === 'C' ? 'bg-accent' : 'bg-primary' }}" style="width: {{ $pct }}%"></div></div>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>
            <x-admin.card title="Gelombang Aktif">
                @forelse ($gelombang as $w)
                    @php $ph = $w->phase(); @endphp
                    <div class="flex items-start justify-between gap-3 border-b border-line py-2.5 last:border-0">
                        <div><p class="text-sm font-semibold text-navy">{{ $w->name }} · {{ $w->academicYear?->name }}</p><p class="text-xs text-ink-soft">{{ $w->rangeLabel() }}</p></div>
                        <span @class(['badge', 'bg-success-100 text-success-dark' => $ph === 'dibuka', 'bg-primary-100 text-primary' => $ph === 'selesai', 'bg-[#EEF1F6] text-ink-soft' => $ph === 'akan_datang'])>{{ ['dibuka' => 'Dibuka', 'selesai' => 'Selesai', 'akan_datang' => 'Akan datang'][$ph] }}</span>
                    </div>
                @empty
                    <p class="text-sm text-ink-soft">Belum ada gelombang aktif.</p>
                @endforelse
            </x-admin.card>
        </div>
    </div>
</x-layouts.admin>
