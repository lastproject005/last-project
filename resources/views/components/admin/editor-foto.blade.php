@props(['name', 'src', 'hapusLatar' => false, 'rasio' => null, 'tinggi' => 'h-72', 'kotak' => true])
{{-- Pratinjau + editor foto (crop, putar, balik, hapus latar otomatis). Hasil edit dimasukkan ke input file "{{ $name }}". --}}
<div x-data="editorFoto({ src: @js($src), hapusLatar: @js((bool) $hapusLatar), rasio: @js($rasio), model: @js(asset('vendor/mediapipe')) })">
    <div @class(['mb-4 grid place-items-center overflow-hidden rounded-2xl', $tinggi, 'bg-[repeating-conic-gradient(#EEF1F6_0%_25%,#fff_0%_50%)] bg-[length:22px_22px]' => $kotak, 'bg-primary' => ! $kotak])>
        {{ $slot->isEmpty() ? '' : $slot }}
        @if ($slot->isEmpty())
            <img x-show="src" :src="src" alt="Pratinjau" @class(['w-auto object-contain', 'max-h-72' => $tinggi === 'h-72', 'max-h-full'])>
        @endif
    </div>

    <input type="file" x-ref="pilihan" class="hidden" accept="image/png,image/webp,image/jpeg" data-kompres="tidak" @change="pilih($event)">
    <input type="file" name="{{ $name }}" x-ref="hasil" class="hidden" data-kompres="tidak">

    <div class="flex flex-wrap gap-2">
        <button type="button" class="btn-primary h-10 px-4 text-sm" @click="$refs.pilihan.click()"><x-icon name="upload" class="h-4 w-4" /> Pilih foto baru</button>
        <button type="button" class="btn h-10 border border-line bg-white px-4 text-sm text-navy hover:bg-surface-soft" @click="editSekarang()"><x-icon name="crop" class="h-4 w-4" /> Edit foto ini</button>
    </div>
    <p x-show="siap" x-cloak class="mt-3 flex items-center gap-2 rounded-xl bg-success-50 px-3 py-2 text-sm font-semibold text-success"><x-icon name="circle-check" class="h-4 w-4" /> Hasil edit siap. Klik tombol <strong>Simpan</strong> di bawah.</p>
    <p x-show="galat && !buka" x-cloak class="mt-3 text-sm font-semibold text-danger" x-text="galat"></p>
    @error($name)<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror

    <template x-teleport="body">
        <div x-show="buka" x-cloak x-transition.opacity class="fixed inset-0 z-[80] flex items-center justify-center bg-navy/80 p-3 backdrop-blur-sm" @keydown.escape.window="buka && !sibuk && tutup()">
            <div class="flex max-h-[96vh] w-full max-w-6xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl" @click.stop>
                <div class="flex items-center justify-between border-b border-line px-5 py-3">
                    <h3 class="flex items-center gap-2 text-lg font-bold text-navy"><x-icon name="crop" class="h-5 w-5 text-primary" /> Edit Foto</h3>
                    <button type="button" class="grid h-9 w-9 place-items-center rounded-full hover:bg-surface-soft" @click="tutup()" :disabled="sibuk" aria-label="Tutup"><x-icon name="x" class="h-5 w-5" /></button>
                </div>
                <div class="grid min-h-0 flex-1 gap-0 md:grid-cols-[1fr_280px]">
                    <div class="relative min-h-[50vh] bg-[repeating-conic-gradient(#E5E9F0_0%_25%,#fff_0%_50%)] bg-[length:20px_20px] md:h-[72vh]">
                        <div class="h-[50vh] md:h-full"><img x-ref="kanvas" alt="Foto yang diedit" class="block max-w-full"></div>
                        <div x-show="sibuk" x-transition.opacity class="absolute inset-0 z-10 grid place-items-center bg-white/75 backdrop-blur-[2px]">
                            <div class="text-center">
                                <div class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-primary/20 border-t-primary"></div>
                                <p class="mt-3 max-w-xs text-sm font-semibold text-navy" x-text="pesan"></p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-5 overflow-y-auto border-t border-line p-5 md:border-l md:border-t-0">
                        @if ($hapusLatar)
                            <div class="rounded-2xl bg-gradient-to-br from-primary to-[#3B6BFF] p-4 text-white">
                                <p class="text-sm font-bold">Hapus latar otomatis</p>
                                <p class="mt-1 text-xs text-white/80">AI memisahkan orang dari latar langsung di browser ini, foto tidak dikirim ke mana pun.</p>
                                <button type="button" class="btn mt-3 h-10 w-full bg-accent text-sm font-bold text-navy hover:brightness-95" @click="hapusLatar()" :disabled="sibuk"><x-icon name="sparkles" class="h-4 w-4" /> <span x-text="latarDihapus ? 'Ulangi hapus latar' : 'Hapus latar'"></span></button>
                                <label class="mt-3 block text-xs font-semibold">Kehalusan tepi: <span x-text="kehalusan"></span>%
                                    <input type="range" min="0" max="100" x-model.number="kehalusan" class="mt-1 w-full accent-accent">
                                </label>
                                <button type="button" x-show="latarDihapus" class="mt-2 text-xs font-semibold underline" @click="kembalikanLatar()">Kembalikan latar asli</button>
                            </div>
                        @endif
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-wide text-ink-muted">Potong (rasio)</p>
                            <div class="grid grid-cols-4 gap-2">
                                <template x-for="[label, r] in rasioPilihan" :key="label">
                                    <button type="button" class="h-9 rounded-lg border text-xs font-bold transition" :class="(Number.isNaN(r) ? Number.isNaN(rasio) : r === rasio) ? 'border-primary bg-primary text-white' : 'border-line text-navy hover:border-primary'" @click="aturRasio(r)" x-text="label"></button>
                                </template>
                            </div>
                        </div>
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-wide text-ink-muted">Putar &amp; balik</p>
                            <div class="grid grid-cols-4 gap-2">
                                <button type="button" class="grid h-10 place-items-center rounded-lg border border-line hover:border-primary" @click="putar(-90)" title="Putar kiri"><x-icon name="rotate-ccw" class="h-4 w-4" /></button>
                                <button type="button" class="grid h-10 place-items-center rounded-lg border border-line hover:border-primary" @click="putar(90)" title="Putar kanan"><x-icon name="rotate-cw" class="h-4 w-4" /></button>
                                <button type="button" class="grid h-10 place-items-center rounded-lg border border-line hover:border-primary" @click="balik()" title="Balik cermin"><x-icon name="flip" class="h-4 w-4" /></button>
                                <button type="button" class="grid h-10 place-items-center rounded-lg border border-line hover:border-primary" @click="ulang()" title="Atur ulang"><x-icon name="refresh-cw" class="h-4 w-4" /></button>
                            </div>
                            <p class="mt-2 text-xs text-ink-muted">Geser foto untuk memindah, gulir/cubit untuk memperbesar, tarik sudut kotak untuk memotong.</p>
                        </div>
                        <p x-show="galat" class="rounded-xl bg-danger-50 px-3 py-2 text-sm font-semibold text-danger" x-text="galat"></p>
                    </div>
                </div>
                <div class="flex justify-end gap-3 border-t border-line px-5 py-3">
                    <button type="button" class="btn h-11 border border-line bg-white px-5 text-sm text-navy" @click="tutup()" :disabled="sibuk">Batal</button>
                    <button type="button" class="btn-primary h-11 px-6 text-sm" @click="pakai()" :disabled="sibuk"><x-icon name="check" class="h-4 w-4" /> Pakai foto ini</button>
                </div>
            </div>
        </div>
    </template>
</div>
