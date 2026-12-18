@props(['href', 'label' => 'Ubah'])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-2.5 text-xs font-semibold text-primary hover:bg-primary-50']) }}><x-icon name="pencil" class="h-3.5 w-3.5" /> {{ $label }}</a>
