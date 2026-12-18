<x-layouts.admin title="Notifikasi">
    <x-admin.page-header title="Notifikasi & Pengumuman" subtitle="Umumkan kegiatan, hari libur, dan informasi. Bisa langsung dikirim sebagai notifikasi ke HP/laptop pengunjung.">
        <x-slot:actions><a href="{{ route('admin.konten.notifikasi.create') }}" class="btn-primary h-11"><x-icon name="plus" class="h-4 w-4" /> Buat Pengumuman</a></x-slot:actions>
    </x-admin.page-header>

    <div class="mb-5 grid gap-4 md:grid-cols-3">
        <div class="card flex items-center gap-4 p-5">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-primary-100 text-primary"><x-icon name="bell" class="h-6 w-6" /></span>
            <div><p class="text-2xl font-bold text-navy">{{ number_format($perangkat, 0, ',', '.') }}</p><p class="text-xs text-ink-soft">perangkat menerima notifikasi</p></div>
        </div>
        <div class="card p-5 text-sm text-ink-soft md:col-span-2">
            @if ($siap)
                <p class="flex items-center gap-2 font-semibold text-success-dark"><x-icon name="circle-check" class="h-4 w-4" /> Notifikasi push aktif</p>
                <p class="mt-1">Pengunjung menekan ikon <strong>lonceng</strong> di situs lalu "Aktifkan" untuk menerima notifikasi. Di HP, situs harus memakai <strong>HTTPS</strong> (setelah di-hosting). iPhone: situs perlu ditambahkan ke Layar Utama dulu.</p>
            @else
                <p class="flex items-center gap-2 font-semibold text-danger"><x-icon name="alert-triangle" class="h-4 w-4" /> Kunci notifikasi belum dibuat</p>
                <p class="mt-1">Jalankan <code class="rounded bg-surface-soft px-1.5 py-0.5">php artisan spmb:kunci-notifikasi</code> sekali, lalu muat ulang halaman ini. Pengumuman tetap tampil di situs walau push belum aktif.</p>
            @endif
        </div>
    </div>

    <x-admin.card :padding="false">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Pengumuman</th><th>Kategori</th><th>Status</th><th>Notifikasi</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($items as $p)
                        <tr>
                            <td class="max-w-[420px]"><p class="font-semibold text-navy">{{ $p->judul }}</p><p class="line-clamp-1 text-xs text-ink-soft">{{ $p->isi }}</p><p class="mt-0.5 text-[11px] text-ink-muted">{{ tanggal($p->created_at, 'j M Y H:i') }}</p></td>
                            <td><span class="badge {{ $p->warna() }}">{{ $p->label() }}</span></td>
                            <td>@if ($p->terbit)<span class="badge bg-success-100 text-success-dark">Tampil</span>@else<span class="badge bg-[#EEF1F6] text-ink-soft">Disembunyikan</span>@endif</td>
                            <td class="whitespace-nowrap text-xs">
                                @if ($p->dikirim_at)<span class="text-success-dark">Terkirim ke {{ $p->terkirim }} perangkat</span><br><span class="text-ink-muted">{{ tanggal($p->dikirim_at, 'j M H:i') }}</span>@else<span class="text-ink-muted">Belum dikirim</span>@endif
                            </td>
                            <td class="whitespace-nowrap text-right">
                                @if ($p->terbit && $siap)
                                    <form method="POST" action="{{ route('admin.konten.notifikasi.kirim', $p) }}" class="inline" onsubmit="return confirm('Kirim notifikasi ini ke semua perangkat?')">@csrf
                                        <button class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-2.5 text-xs font-semibold text-success-dark hover:bg-success-50"><x-icon name="send" class="h-3.5 w-3.5" /> {{ $p->dikirim_at ? 'Kirim Ulang' : 'Kirim' }}</button>
                                    </form>
                                @endif
                                <x-admin.edit-link :href="route('admin.konten.notifikasi.edit', $p)" /><x-admin.delete :action="route('admin.konten.notifikasi.destroy', $p)" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-admin.empty text="Belum ada pengumuman." icon="bell" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-admin.card>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.admin>
