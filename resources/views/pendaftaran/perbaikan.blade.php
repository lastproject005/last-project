<x-layouts.public title="Unggah Ulang Dokumen" body-class="bg-surface" noindex>
    <section class="border-b border-line bg-white pb-8 pt-10">
        <div class="container-site">
            <x-site.breadcrumb :items="['Cek Status' => route('pendaftaran.cek-status', ['q' => $r->registration_number]), 'Unggah Ulang Dokumen' => null]" />
            <div class="mt-4 rounded-[28px] bg-warning-50 px-6 py-7 md:px-8">
                <p class="text-xs font-bold uppercase text-warning-700">Perbaikan Berkas</p>
                <h1 class="mt-1 text-[26px] font-bold text-navy md:text-[34px]">Unggah Ulang Dokumen</h1>
                <p class="mt-2 text-sm text-ink-soft">{{ $r->registration_number }} · {{ $r->full_name }} · {{ $r->program->fullName() }}</p>
            </div>
        </div>
    </section>
    <section class="pb-24 pt-7">
        <div class="container-site max-w-[860px]">
            <x-site.alert type="warning">Unggah ulang dokumen berikut paling lambat <strong>{{ tanggal($r->revision_deadline) }}</strong>. Lewat dari batas waktu, pendaftaran akan ditolak otomatis.</x-site.alert>
            @if ($r->admin_note)<x-site.alert type="info" class="mt-4"><strong>Catatan panitia:</strong> {{ $r->admin_note }}</x-site.alert>@endif

            <form method="POST" action="{{ request()->fullUrl() }}" enctype="multipart/form-data" class="mt-5 space-y-5" x-data="{ sending: false }" @submit="sending = true">
                @csrf
                @foreach ($docs as $doc)
                    @php $j = $doc->type->value; $e = $errors->first("dokumen.$j"); @endphp
                    <div class="rounded-[22px] border bg-white p-5 {{ $e ? 'border-danger' : 'border-line' }}" x-data="{ name: '' }" @if ($e) data-has-error @endif>
                        <div class="flex gap-4">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-warning-50 text-warning"><x-icon :name="$doc->type->icon()" class="h-5 w-5" /></span>
                            <div>
                                <h2 class="text-base font-bold text-navy">{{ $doc->type->label() }}</h2>
                                <p class="mt-1 flex gap-2 text-sm text-warning-700"><x-icon name="alert-triangle" class="mt-0.5 h-4 w-4" /> {{ $doc->revision_note }}</p>
                            </div>
                        </div>
                        <label class="mt-4 flex cursor-pointer flex-col items-center rounded-2xl border-2 border-dashed border-[#C9D3EA] bg-surface-soft px-4 py-6 text-center hover:border-primary">
                            <span class="grid h-12 w-12 place-items-center rounded-full bg-primary-100 text-primary"><x-icon name="upload" class="h-5 w-5" /></span>
                            <span class="mt-3 text-sm font-semibold text-navy" x-text="name || 'Klik untuk memilih file pengganti'">Klik untuk memilih file pengganti</span>
                            <span class="mt-1 text-xs text-ink-soft">Foto JPG/PNG dikecilkan otomatis · PDF maks. 4 MB</span>
                            <input type="file" name="dokumen[{{ $j }}]" accept="image/jpeg,image/png,image/webp,application/pdf" class="sr-only" @change="name = $event.target.files[0]?.name || ''" required>
                        </label>
                        @if ($e)<p class="field-error">{{ $e }}</p>@endif
                    </div>
                @endforeach
                @error('file')<p class="field-error">{{ $message }}</p>@enderror
                @error('dokumen')<p class="field-error">{{ $message }}</p>@enderror
                <div class="flex flex-col-reverse gap-3 rounded-[22px] border border-line bg-white p-5 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('pendaftaran.cek-status', ['q' => $r->registration_number]) }}" class="inline-flex min-h-[44px] items-center justify-center text-sm font-semibold text-ink-soft hover:text-primary">← Kembali ke Cek Status</a>
                    <button type="submit" :disabled="sending" class="btn-warning h-[52px] px-7"><span x-text="sending ? 'Mengirim…' : 'Kirim Dokumen Perbaikan →'">Kirim Dokumen Perbaikan →</span></button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.public>
