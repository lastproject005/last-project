{{-- Lonceng notifikasi: daftar pengumuman terbaru, aktifkan notifikasi perangkat, dan pop-up pengumuman baru --}}
<div x-data="lonceng(@js(['data' => route('public.notifikasi.terbaru'), 'langganan' => route('public.notifikasi.langganan'), 'berhenti' => route('public.notifikasi.berhenti'), 'semua' => route('public.pengumuman')]))"
     class="relative" @keydown.escape.window="terbuka = false" @click.outside="terbuka = false" @buka-notifikasi.window="terbuka = true">
    <button type="button" @click="bukaTutup()" class="relative grid h-11 w-11 place-items-center rounded-xl border border-line bg-white text-navy transition hover:border-primary hover:text-primary" :aria-expanded="terbuka" aria-label="Notifikasi">
        <x-icon name="bell" class="h-5 w-5" x-bind:class="belumDibaca ? 'lonceng-goyang' : ''" />
        <span x-cloak x-show="belumDibaca > 0" x-text="belumDibaca > 9 ? '9+' : belumDibaca" class="absolute -right-1.5 -top-1.5 grid h-5 min-w-[20px] place-items-center rounded-full bg-danger px-1 text-[10px] font-bold text-white ring-2 ring-white"></span>
    </button>

    <div x-cloak x-show="terbuka" x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 -translate-y-2 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0 scale-95"
         class="absolute right-0 top-[calc(100%+10px)] z-[60] w-[min(92vw,380px)] origin-top-right overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
        <div class="flex items-center justify-between border-b border-line px-4 py-3">
            <p class="font-bold text-navy">Pengumuman</p>
            <a :href="cfg.semua" class="text-xs font-semibold text-primary hover:underline">Lihat semua</a>
        </div>

        {{-- Status notifikasi perangkat --}}
        <div class="border-b border-line bg-surface-soft px-4 py-3 text-xs">
            <template x-if="status === 'aktif'">
                <div class="flex items-center justify-between gap-2"><span class="flex items-center gap-1.5 font-semibold text-success-dark"><x-icon name="circle-check" class="h-4 w-4" /> Notifikasi aktif di perangkat ini</span><button type="button" class="font-semibold text-ink-soft hover:text-danger" @click="matikan()">Matikan</button></div>
            </template>
            <template x-if="status === 'belum'">
                <div class="flex items-center justify-between gap-3"><span class="text-ink-soft">Dapatkan pemberitahuan kegiatan &amp; libur langsung di HP/laptop.</span><button type="button" class="btn-primary btn-sm shrink-0" :disabled="sibuk" @click="aktifkan()"><span x-text="sibuk ? 'Memproses…' : 'Aktifkan'"></span></button></div>
            </template>
            <template x-if="status === 'ditolak'"><p class="text-warning-700">Notifikasi diblokir di browser ini. Izinkan lewat ikon gembok di sebelah alamat situs.</p></template>
            <template x-if="status === 'tidak-https'"><p class="text-ink-soft">Notifikasi ke perangkat aktif setelah situs memakai HTTPS. Pengumuman tetap tampil di sini.</p></template>
            <template x-if="status === 'tidak-didukung'"><p class="text-ink-soft">Browser ini belum mendukung notifikasi. Di iPhone, tambahkan situs ke Layar Utama dulu (Bagikan → Tambah ke Layar Utama).</p></template>
            <template x-if="status === 'tidak-siap'"><p class="text-ink-soft">Notifikasi perangkat belum diaktifkan oleh admin.</p></template>
            <p x-cloak x-show="galat" x-text="galat" class="mt-1.5 text-danger"></p>
        </div>

        <ul class="max-h-[360px] divide-y divide-line overflow-y-auto">
            <template x-for="p in items" :key="p.id">
                <li><a :href="p.url" class="flex gap-3 px-4 py-3 transition hover:bg-surface-soft" @click="tandaiDibaca()">
                    <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-xl" :class="warna(p.kode)"><x-icon name="bell" class="h-4 w-4" /></span>
                    <span class="min-w-0">
                        <span class="flex items-center gap-2 text-[11px] text-ink-muted"><span class="font-semibold" x-text="p.kategori"></span> · <span x-text="p.waktu"></span><span x-show="p.id > dibaca" class="h-2 w-2 rounded-full bg-danger"></span></span>
                        <span class="block text-sm font-semibold text-navy" x-text="p.judul"></span>
                        <span class="line-clamp-2 block text-xs text-ink-soft" x-text="p.isi"></span>
                    </span>
                </a></li>
            </template>
            <li x-show="!items.length" class="px-4 py-10 text-center text-sm text-ink-soft">Belum ada pengumuman.</li>
        </ul>
    </div>

    {{-- Pop-up pengumuman baru --}}
    <template x-teleport="body">
        <div x-cloak x-show="toast" x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition duration-300" x-transition:leave-end="opacity-0 translate-y-4"
             class="fixed bottom-24 left-4 right-4 z-[75] mx-auto max-w-[400px] md:bottom-24 md:left-8 md:right-auto md:mx-0" role="status" aria-live="polite">
            <div class="relative overflow-hidden rounded-2xl border border-line bg-white p-4 pr-10 shadow-[0_20px_45px_-15px_rgba(11,27,58,.45)]">
                <span class="absolute inset-y-0 left-0 w-1.5 bg-accent"></span>
                <button type="button" class="absolute right-2 top-2 grid h-8 w-8 place-items-center rounded-lg text-ink-muted hover:bg-surface-soft" @click="toast = null" aria-label="Tutup"><x-icon name="x" class="h-4 w-4" /></button>
                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wide text-primary"><x-icon name="bell" class="lonceng-goyang h-4 w-4" /> Pengumuman baru · <span x-text="toast?.kategori"></span></p>
                <p class="mt-1.5 font-bold text-navy" x-text="toast?.judul"></p>
                <p class="mt-1 line-clamp-2 text-sm text-ink-soft" x-text="toast?.isi"></p>
                <div class="mt-3 flex gap-2">
                    <a :href="toast?.url" class="btn-primary btn-sm" @click="tandaiDibaca()">Lihat</a>
                    <button type="button" x-show="status === 'belum'" class="btn-outline btn-sm" @click="aktifkan(); toast = null"><x-icon name="bell" class="h-3.5 w-3.5" /> Aktifkan notifikasi</button>
                </div>
            </div>
        </div>
    </template>
</div>
