<x-layouts.admin title="Pesan Masuk">
    <x-admin.page-header title="Pesan Masuk" subtitle="Pesan dari formulir “Hubungi Kami”. Pengirim juga diarahkan ke WhatsApp panitia." />
    <div class="mb-4 flex flex-wrap gap-2">
        @foreach (['' => 'Semua', 'baru' => 'Belum dibalas', 'dibalas' => 'Sudah dibalas'] as $k => $v)
            <a href="{{ route('admin.konten.pesan.index', array_filter(['status' => $k])) }}" @class(['pill min-h-[38px] text-xs', 'pill-active' => request('status', '') === $k])>{{ $v }}</a>
        @endforeach
    </div>
    <div class="space-y-3">
        @forelse ($messages as $m)
            <x-admin.card>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <p class="font-semibold text-navy">{{ $m->name }} <span class="ml-1 text-xs font-normal text-ink-soft">· @if (in_array($m->program_interest, ['A', 'B', 'C'], true))minat Paket {{ $m->program_interest }} · @endif{{ tanggal($m->created_at, 'j M Y, H:i') }}</span></p>
                        <p class="mt-2 whitespace-pre-line text-sm text-ink">{{ $m->message }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1">
                        <form method="POST" action="{{ route('admin.konten.pesan.update', $m) }}">@csrf @method('PATCH')
                            <button @class(['inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-3 text-xs font-semibold', 'bg-success-100 text-success-dark' => $m->is_handled, 'bg-accent-100 text-navy' => ! $m->is_handled])>
                                <x-icon :name="$m->is_handled ? 'check-circle' : 'clock'" class="h-3.5 w-3.5" /> {{ $m->is_handled ? 'Sudah dibalas' : 'Tandai dibalas' }}
                            </button>
                        </form>
                        <x-admin.delete :action="route('admin.konten.pesan.destroy', $m)" />
                    </div>
                </div>
            </x-admin.card>
        @empty
            <x-admin.card><x-admin.empty text="Belum ada pesan." icon="mail" /></x-admin.card>
        @endforelse
    </div>
    <div class="mt-5">{{ $messages->links() }}</div>
</x-layouts.admin>
