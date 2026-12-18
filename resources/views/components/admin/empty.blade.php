@props(['text' => 'Belum ada data.', 'icon' => 'inbox'])
<div class="px-6 py-14 text-center">
    <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-surface-soft text-ink-muted"><x-icon :name="$icon" class="h-6 w-6" /></span>
    <p class="mt-3 text-sm text-ink-soft">{{ $text }}</p>
    {{ $slot }}
</div>
