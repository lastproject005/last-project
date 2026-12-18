@props(['status'])
@php
    $cls = [
        'blue' => 'bg-primary-100 text-primary', 'yellow' => 'bg-accent-100 text-[#8A6100]', 'orange' => 'bg-warning-100 text-warning-700',
        'green' => 'bg-success-100 text-success-dark', 'red' => 'bg-danger-100 text-danger-700', 'gray' => 'bg-[#EEF1F6] text-ink-soft',
    ][$status->tone()];
@endphp
<span {{ $attributes->merge(['class' => "badge whitespace-nowrap $cls"]) }}>{{ $status->label() }}</span>
