<x-layouts.admin :title="$faq->exists ? 'Ubah FAQ' : 'Tambah FAQ'">
    <form method="POST" action="{{ $faq->exists ? route('admin.konten.faq.update', $faq) : route('admin.konten.faq.store') }}" class="max-w-3xl">
        @csrf @if ($faq->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="space-y-4">
                <x-admin.field label="Pertanyaan" name="question" :value="$faq->question" required />
                <x-admin.field label="Jawaban" name="answer" type="textarea" rows="5" :value="$faq->answer" required />
                <x-admin.field label="Tampilkan di website" name="is_active" type="checkbox" :value="$faq->is_active" />
            </div>
        </x-admin.card>
        <div class="mt-5 flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.konten.faq.index') }}" class="btn-outline h-11">Batal</a></div>
    </form>
</x-layouts.admin>
