@props(['title', 'subtitle' => null, 'crumbs' => []])
<section class="relative overflow-hidden bg-primary pb-16 pt-12 md:pb-[66px] md:pt-[50px]">
    <div aria-hidden="true" class="pointer-events-none absolute -right-[70px] -top-[90px] h-[150px] w-[150px] rounded-full bg-accent md:right-[-130px] md:top-[-130px] md:h-[340px] md:w-[410px]"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-[74px] left-[72px] hidden h-[148px] w-[148px] rounded-full border border-white/50 md:block"></div>
    <div class="container-site relative">
        <x-site.breadcrumb :items="$crumbs" light />
        <h1 class="mt-4 text-4xl font-bold text-white md:text-[46px]">{{ $title }}</h1>
        @if ($subtitle)<p class="mt-4 max-w-[610px] text-base leading-7 text-white/90">{{ $subtitle }}</p>@endif
        {{ $slot }}
    </div>
</section>
