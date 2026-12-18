{{-- Perender satu isian formulir dari definisi config/spmb.php --}}
@props(['f', 'data' => [], 'hideLabel' => false])
@php
    $type = $f['type'] ?? 'text';
    $hasOld = session()->hasOldInput();
    $val = fn ($dot) => $hasOld ? old($dot) : \Illuminate\Support\Arr::get($data, $dot);
    $name = $f['name'];
    $id = field_id($name);
    $required = in_array('required', $f['rules'] ?? [], true);
    $err = $errors->first($name);
    $span = ($f['span'] ?? 1) === 2 ? 'md:col-span-2' : '';
    $labelHtml = (isset($f['no']) ? '<span class="text-primary">'.$f['no'].'.</span> ' : '').e($f['label']);
    $conditional = in_array($name, ['activity_started_at', 'institution_name', 'institution_address'], true);
    $inputCls = fn ($e) => 'input h-[50px]'.($e ? ' input-error' : '');
@endphp
<div class="{{ $span }}" @if ($err) data-has-error @endif @if ($conditional) x-show="act !== 'tidak'" x-transition @endif>
    @if ($type === 'social')
        <span class="label">{{ $f['label'] }}</span>
        <div class="grid gap-3 md:grid-cols-3">
            @foreach ($f['fields'] as $sub)
                @php $e = $errors->first($sub['name']); @endphp
                <div>
                    <label for="{{ field_id($sub['name']) }}" class="sr-only">{{ $sub['summary'] }}</label>
                    <div class="flex">
                        <span class="input-addon min-w-[64px] justify-center rounded-l-[10px] border-r-0 text-xs">{{ $sub['addon'] }}</span>
                        <input id="{{ field_id($sub['name']) }}" name="{{ $sub['name'] }}" value="{{ $val($sub['name']) }}" maxlength="100" placeholder="Username" class="{{ $inputCls($e) }} rounded-l-none">
                    </div>
                    @if ($e)<p class="field-error">{{ $e }}</p>@endif
                </div>
            @endforeach
        </div>
    @elseif ($type === 'child_order')
        @php $e2 = $errors->first('siblings_total'); @endphp
        <span class="label">Anak ke- <span class="text-danger">*</span></span>
        <div class="flex flex-wrap items-center gap-3 text-sm font-semibold text-navy">
            <span>Anak ke-</span>
            <label for="f_child_order" class="sr-only">Anak ke-</label>
            <input id="f_child_order" type="number" inputmode="numeric" min="1" max="30" name="child_order" value="{{ $val('child_order') }}" class="{{ $inputCls($err) }} w-24 text-center" required>
            <span>dari</span>
            <label for="f_siblings_total" class="sr-only">Jumlah bersaudara</label>
            <input id="f_siblings_total" type="number" inputmode="numeric" min="1" max="30" name="siblings_total" value="{{ $val('siblings_total') }}" class="{{ $inputCls($e2) }} w-24 text-center" required>
            <span>bersaudara</span>
        </div>
        @if ($err)<p class="field-error">{{ $err }}</p>@endif
        @if ($e2)<p class="field-error">{{ $e2 }}</p>@endif
    @else
        @unless ($hideLabel)
            <label @if (! in_array($type, ['radio'])) for="{{ $id }}" @endif class="label" @if ($type === 'radio') id="{{ $id }}_lbl" @endif>{!! $labelHtml !!} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
        @endunless
        @switch($type)
            @case('textarea')
                <textarea id="{{ $id }}" name="{{ field_name($name) }}" rows="3" maxlength="500" placeholder="{{ $f['placeholder'] ?? '' }}" @required($required) class="input min-h-[96px] {{ $err ? 'input-error' : '' }}" @if ($err) aria-invalid="true" aria-describedby="{{ $id }}_err" @endif>{{ $val($name) }}</textarea>
                @break
            @case('select')
                <div class="relative">
                    <select id="{{ $id }}" name="{{ field_name($name) }}" @required($required) class="{{ $inputCls($err) }} appearance-none pr-10" @if ($err) aria-invalid="true" aria-describedby="{{ $id }}_err" @endif>
                        <option value="">Pilih</option>
                        @foreach (config('spmb.options.'.$f['options']) as $k => $lbl)
                            <option value="{{ $k }}" @selected((string) $val($name) === (string) $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-navy" />
                </div>
                @break
            @case('radio')
                <div class="flex flex-wrap gap-3" role="radiogroup" aria-labelledby="{{ $id }}_lbl">
                    @foreach (config('spmb.options.'.$f['options']) as $k => $lbl)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="{{ field_name($name) }}" value="{{ $k }}" @checked((string) $val($name) === (string) $k) @required($required) class="peer sr-only"
                                   @if ($name === 'current_activity') x-model="act" @endif>
                            <span class="flex min-h-[48px] items-center gap-3 rounded-xl border bg-white px-5 text-[15px] text-navy transition peer-checked:border-primary peer-checked:bg-primary-50 peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-primary/40 {{ $err ? 'border-danger' : 'border-line' }}">
                                <span class="grid h-[18px] w-[18px] place-items-center rounded-full border-2 border-[#9AA3B5] [.peer:checked~*_&]:border-primary"><span class="h-2 w-2 rounded-full [.peer:checked~*_&]:bg-primary"></span></span>
                                {{ $lbl }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @break
            @case('decimal')
                <div class="flex">
                    <input id="{{ $id }}" name="{{ field_name($name) }}" value="{{ str_contains((string) $val($name), '.') ? rtrim(rtrim((string) $val($name), '0'), '.') : $val($name) }}" inputmode="decimal" maxlength="7" placeholder="{{ $f['placeholder'] ?? '' }}" class="{{ $inputCls($err) }} rounded-r-none" @if ($err) aria-invalid="true" aria-describedby="{{ $id }}_err" @endif>
                    <span class="input-addon min-w-[52px] justify-center rounded-r-[10px] border-l-0 bg-white">{{ $f['addon'] }}</span>
                </div>
                @break
            @case('money')
                <div class="flex" x-data="rupiah(@js((string) $val($name)))">
                    <span class="input-addon rounded-l-[10px] border-r-0 bg-white">Rp</span>
                    <input id="{{ $id }}" name="{{ field_name($name) }}" :value="display" @input="format($event)" value="{{ $val($name) ? number_format((int) preg_replace('/\D/', '', (string) $val($name)), 0, ',', '.') : '' }}" inputmode="numeric" maxlength="15" placeholder="{{ $f['placeholder'] ?? '' }}" class="{{ $inputCls($err) }} rounded-l-none">
                </div>
                @break
            @default
                <input id="{{ $id }}" name="{{ field_name($name) }}" value="{{ $val($name) }}"
                       type="{{ ['date' => 'date', 'number' => 'number', 'tel' => 'tel'][$type] ?? 'text' }}"
                       @if ($type === 'number') inputmode="numeric" min="0" @endif
                       @if ($type === 'digits') inputmode="numeric" maxlength="{{ $f['maxlength'] ?? 16 }}" pattern="[0-9]*" @endif
                       @if ($type === 'tel') inputmode="tel" maxlength="16" autocomplete="tel" @endif
                       @if ($type === 'date') max="{{ in_array('before:today', $f['rules'] ?? []) ? now()->subDay()->toDateString() : '' }}" @endif
                       @if ($type === 'text') maxlength="150" @endif
                       @if ($name === 'full_name') autocomplete="name" @endif
                       placeholder="{{ $f['placeholder'] ?? '' }}" @required($required)
                       class="{{ $inputCls($err) }}" @if ($err) aria-invalid="true" aria-describedby="{{ $id }}_err" @endif>
        @endswitch
        @if ($err)<p id="{{ $id }}_err" class="field-error">{{ $err }}</p>@endif
    @endif
</div>
