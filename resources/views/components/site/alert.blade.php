@props(['type' => 'info', 'icon' => null])
@php
    $s = [
        'info' => ['bg-primary-50 border-primary-200 text-navy', 'info', 'text-primary'],
        'success' => ['bg-success-50 border-success-100 text-success-dark', 'circle-check', 'text-success'],
        'warning' => ['bg-cream border-accent-100 text-[#7A5600]', 'alert-triangle', 'text-[#D97706]'],
        'danger' => ['bg-danger-50 border-danger-100 text-danger-700', 'alert-circle', 'text-danger'],
    ][$type];
@endphp
<div {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-2xl border px-4 py-3.5 text-sm leading-6 {$s[0]}"]) }} role="{{ $type === 'danger' ? 'alert' : 'status' }}">
    <x-icon :name="$icon ?? $s[1]" class="mt-0.5 h-5 w-5 {{ $s[2] }}" />
    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
