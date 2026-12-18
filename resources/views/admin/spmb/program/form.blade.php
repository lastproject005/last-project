<x-layouts.admin :title="'Ubah '.$program->fullName()">
    <form method="POST" action="{{ route('admin.spmb.program.update', $program) }}" enctype="multipart/form-data" class="max-w-4xl space-y-5">
        @csrf @method('PUT')
        <x-admin.card title="Informasi Paket">
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.field label="Nama Paket" name="name" :value="$program->name" required />
                <x-admin.field label="Label Jenjang" name="level_label" :value="$program->level_label" placeholder="Setara SD" required />
                <x-admin.field label="Teks singkat di foto kartu" name="short_description" :value="$program->short_description" span />
                <x-admin.field label="Deskripsi" name="description" type="textarea" :value="$program->description" required span />
                <x-admin.field label="Lama Belajar" name="study_duration" :value="$program->study_duration" required />
                <x-admin.field label="Metode" name="method" :value="$program->method" required />
                <x-admin.field label="Fasilitas & Keunggulan (satu per baris, maks. 3 tampil di Beranda)" name="facilities_text" type="textarea" rows="4" :value="implode(PHP_EOL, $program->facilities ?? [])" span />
                <x-admin.field label="Persyaratan Pendaftaran (satu per baris)" name="requirements_text" type="textarea" rows="7" :value="implode(PHP_EOL, $program->requirements ?? [])" span help="Baris yang memuat kata “pas foto” otomatis diberi badge warna latar." />
            </div>
        </x-admin.card>
        <x-admin.card title="Pendaftaran">
            <div class="grid gap-4 md:grid-cols-2">
                <fieldset class="md:col-span-2">
                    <legend class="label">Dokumen wajib diunggah</legend>
                    <div class="flex flex-wrap gap-4">
                        @php $req = old('required_documents', $program->required_documents ?: collect($program->documentTypes())->map->value->all()); @endphp
                        @foreach (\App\Enums\DocumentType::cases() as $t)
                            <label class="flex min-h-[44px] items-center gap-2.5 text-sm text-navy"><input type="checkbox" name="required_documents[]" value="{{ $t->value }}" @checked(in_array($t->value, $req)) class="h-5 w-5 rounded text-primary"> {{ $t->label() }}</label>
                        @endforeach
                    </div>
                </fieldset>
                <x-admin.field label="Warna latar pas foto" name="photo_background" type="select" :options="['merah' => 'Merah', 'biru' => 'Biru']" :value="$program->photo_background" required />
                <x-admin.field label="Tautan grup WhatsApp kelas" name="whatsapp_group_url" type="url" :value="$program->whatsapp_group_url" placeholder="https://chat.whatsapp.com/..." />
                <div x-data="imagePreview(@js(media_url($program->image)))" class="md:col-span-2">
                    <x-admin.field label="Foto kartu paket (JPG/PNG, maks. 20 MB — dikompres otomatis)" name="image" type="file" accept="image/*" @change="pick($event)" />
                    <img x-show="src" :src="src" alt="" class="mt-3 h-36 rounded-xl object-cover">
                </div>
                <x-admin.field label="Paket aktif (tampil & bisa didaftar)" name="is_active" type="checkbox" :value="$program->is_active" span />
            </div>
        </x-admin.card>
        <div class="flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.spmb.program.index') }}" class="btn-outline h-11">Batal</a></div>
    </form>
</x-layouts.admin>
