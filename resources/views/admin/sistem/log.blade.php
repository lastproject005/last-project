<x-layouts.admin title="Log Aktivitas">
    <x-admin.page-header title="Log Aktivitas" subtitle="Riwayat tindakan admin dan perubahan status pendaftar." />
    <form method="GET" class="mb-4 flex flex-wrap gap-2.5">
        <select name="jenis" class="input h-11 w-56 text-sm" aria-label="Jenis log" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            @foreach ($jenis as $j)<option value="{{ $j }}" @selected(request('jenis') === $j)>{{ \Illuminate\Support\Str::headline($j) }}</option>@endforeach
        </select>
    </form>
    <x-admin.card :padding="false">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Waktu</th><th>Pelaku</th><th>Jenis</th><th>Aktivitas</th><th>Detail</th></tr></thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap">{{ tanggal($log->created_at, 'j M Y, H:i') }}</td>
                            <td>{{ $log->causer?->name ?? 'Sistem' }}</td>
                            <td><span class="badge bg-primary-100 text-primary">{{ \Illuminate\Support\Str::headline($log->log_name) }}</span></td>
                            <td class="max-w-md">{{ $log->description }}</td>
                            <td class="max-w-xs text-xs text-ink-soft">
                                @if ($log->properties->isNotEmpty())
                                    @foreach ($log->properties->except(['attributes', 'old'])->take(4) as $k => $v)
                                        <span class="block truncate">{{ $k }}: {{ is_scalar($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE) }}</span>
                                    @endforeach
                                @else — @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-admin.empty text="Belum ada aktivitas." icon="history" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line px-4 py-4">{{ $logs->links() }}</div>
    </x-admin.card>
</x-layouts.admin>
