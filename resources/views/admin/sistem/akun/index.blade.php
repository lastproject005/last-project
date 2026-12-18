<x-layouts.admin title="Akun Admin">
    <x-admin.page-header title="Akun Admin" subtitle="Akun nonaktif tidak dapat masuk ke panel admin.">
        <x-slot:actions><a href="{{ route('admin.sistem.akun.create') }}" class="btn-primary h-11"><x-icon name="user-plus" class="h-4 w-4" /> Tambah Akun</a></x-slot:actions>
    </x-admin.page-header>
    <x-admin.card :padding="false">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Login Terakhir</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td class="font-semibold text-navy">{{ $u->name }} @if ($u->is(auth()->user()))<span class="badge ml-1 bg-primary-100 text-primary">Anda</span>@endif</td>
                            <td>{{ $u->email }}</td>
                            <td>@if ($u->is_active)<span class="badge bg-success-100 text-success-dark">Aktif</span>@else<span class="badge bg-danger-100 text-danger-700">Nonaktif</span>@endif</td>
                            <td class="whitespace-nowrap">{{ $u->last_login_at ? tanggal($u->last_login_at, 'j M Y, H:i') : '—' }}</td>
                            <td class="whitespace-nowrap text-right"><x-admin.edit-link :href="route('admin.sistem.akun.edit', $u)" />@unless ($u->is(auth()->user()))<x-admin.delete :action="route('admin.sistem.akun.destroy', $u)" />@endunless</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-admin.card>
</x-layouts.admin>
