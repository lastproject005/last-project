{{-- Isian form admin serbaguna --}}
@props(['label', 'name', 'type' => 'text', 'value' => null, 'options' => [], 'help' => null, 'required' => false, 'rows' => 4, 'placeholder' => null, 'span' => false])
@php
    $dot = str_replace(['[', ']'], ['.', ''], $name);
    $id = 'a_'.str_replace(['.', '[', ']'], '_', $name);
    $err = $errors->first($dot);
    $val = old($dot, $value instanceof \DateTimeInterface ? $value->format($type === 'datetime-local' ? 'Y-m-d\TH:i' : 'Y-m-d') : $value);
@endphp
<div @class(['md:col-span-2' => $span]) @if ($err) data-has-error @endif>
    @if ($type === 'checkbox')
        <label class="flex min-h-[44px] cursor-pointer items-center gap-3 text-sm font-medium text-navy">
            <input type="hidden" name="{{ $name }}" value="0">
            <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" @checked($val) class="h-5 w-5 rounded border-[#9AA3B5] text-primary focus:ring-primary">
            {{ $label }}
        </label>
    @else
        <label for="{{ $id }}" class="label">{{ $label }} @if ($required)<span class="text-danger">*</span>@endif</label>
        @switch($type)
            @case('textarea')
                <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}" @required($required) {{ $attributes->merge(['class' => 'input '.($err ? 'input-error' : '')]) }}>{{ $val }}</textarea>
                @break
            @case('select')
                <select id="{{ $id }}" name="{{ $name }}" @required($required) {{ $attributes->merge(['class' => 'input h-12 '.($err ? 'input-error' : '')]) }}>
                    @if ($placeholder)<option value="">{{ $placeholder }}</option>@endif
                    @foreach ($options as $k => $lbl)
                        <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
                @break
            @case('file')
                <input id="{{ $id }}" type="file" name="{{ $name }}" {{ $attributes->merge(['class' => 'block w-full rounded-xl border border-line bg-white text-sm text-ink file:mr-3 file:min-h-[44px] file:border-0 file:bg-primary-100 file:px-4 file:text-sm file:font-semibold file:text-primary hover:file:bg-primary-200 '.($err ? 'border-danger' : '')]) }}>
                @break
            @default
                <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $val }}" placeholder="{{ $placeholder }}" @required($required) {{ $attributes->merge(['class' => 'input h-12 '.($err ? 'input-error' : '')]) }}>
        @endswitch
    @endif
    @if ($help)<p class="mt-1.5 text-xs text-ink-soft">{{ $help }}</p>@endif
    @if ($err)<p class="field-error">{{ $err }}</p>@endif
</div>
