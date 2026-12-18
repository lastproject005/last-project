@props(['action', 'label' => 'Hapus', 'confirm' => 'Yakin ingin menghapus data ini?'])
<form method="POST" action="{{ $action }}" onsubmit="return confirm(@js($confirm))" class="inline">
    @csrf @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-2.5 text-xs font-semibold text-danger hover:bg-danger-50']) }}><x-icon name="trash" class="h-3.5 w-3.5" /> {{ $label }}</button>
</form>
