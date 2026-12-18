<x-layouts.admin :title="$user->exists ? 'Ubah Akun' : 'Tambah Akun'">
    <form method="POST" action="{{ $user->exists ? route('admin.sistem.akun.update', $user) : route('admin.sistem.akun.store') }}" class="max-w-2xl">
        @csrf @if ($user->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.field label="Nama" name="name" :value="$user->name" required />
                <x-admin.field label="Email" name="email" type="email" :value="$user->email" required />
                <x-admin.field :label="$user->exists ? 'Kata Sandi Baru (kosongkan jika tidak diubah)' : 'Kata Sandi'" name="password" type="password" autocomplete="new-password" :required="! $user->exists" help="Minimal 8 karakter, berisi huruf dan angka." />
                <x-admin.field label="Ulangi Kata Sandi" name="password_confirmation" type="password" autocomplete="new-password" :required="! $user->exists" />
                @unless ($user->is(auth()->user()))
                    <x-admin.field label="Akun aktif" name="is_active" type="checkbox" :value="$user->is_active" />
                @else
                    <input type="hidden" name="is_active" value="1">
                @endunless
            </div>
        </x-admin.card>
        <div class="mt-5 flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.sistem.akun.index') }}" class="btn-outline h-11">Batal</a></div>
    </form>
</x-layouts.admin>
