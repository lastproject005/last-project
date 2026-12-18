@props(['id'])
{{-- Pengganti seret-lepas untuk layar sentuh dan papan ketik (FR-A11, FR-A16) --}}
<span class="flex shrink-0 flex-col">
    <button type="button" @click="geser({{ $id }}, -1)" class="grid h-9 w-9 place-items-center rounded-lg text-ink-soft hover:bg-primary-50 hover:text-primary" aria-label="Naikkan urutan"><x-icon name="chevron-up" class="h-4 w-4" /></button>
    <button type="button" @click="geser({{ $id }}, 1)" class="grid h-9 w-9 place-items-center rounded-lg text-ink-soft hover:bg-primary-50 hover:text-primary" aria-label="Turunkan urutan"><x-icon name="chevron-down" class="h-4 w-4" /></button>
</span>
