@props(['faqs'])
<div x-data="{ open: 0 }" {{ $attributes->merge(['class' => 'space-y-3']) }}>
    @foreach ($faqs as $i => $faq)
        <div class="rounded-2xl border bg-white transition" :class="open === {{ $i }} ? 'border-primary' : 'border-line'">
            <h3>
                <button type="button" class="flex min-h-[64px] w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-navy md:text-base"
                        @click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="open === {{ $i }}" aria-controls="faq-{{ $i }}">
                    <span>{{ $faq->question }}</span>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full transition" :class="open === {{ $i }} ? 'bg-primary text-white' : 'bg-[#EEF1F6] text-navy'">
                        <x-icon x-show="open === {{ $i }}" name="minus" class="h-4 w-4" stroke="3" />
                        <x-icon x-show="open !== {{ $i }}" name="plus" class="h-4 w-4" stroke="3" />
                    </span>
                </button>
            </h3>
            <div id="faq-{{ $i }}" x-show="open === {{ $i }}" x-collapse @if ($i !== 0) x-cloak @endif>
                <div class="px-5 pb-5 text-[15px] leading-7 text-ink-soft">{!! nl2br(e($faq->answer)) !!}</div>
            </div>
        </div>
    @endforeach
</div>
