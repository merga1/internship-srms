@props([
    'badge' => null,
    'badgeIcon' => 'fa-sparkles',
    'title' => '',
    'subtitle' => null,
    'illustration' => null,
    'illustrationAlt' => 'Portal Illustration',
])

<section {{ $attributes->merge(['class' => 'srms-hero']) }}>
    <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-white/10 blur-2xl pointer-events-none" aria-hidden="true"></div>
    <div class="absolute -left-10 -bottom-16 w-48 h-48 rounded-full bg-sky-300/20 blur-2xl pointer-events-none" aria-hidden="true"></div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="max-w-xl min-w-0">
            @if($badge)
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-bold uppercase tracking-wider mb-3">
                    <i class="fas {{ $badgeIcon }} text-amber-200"></i>
                    {{ $badge }}
                </span>
            @endif

            <h2 class="text-2xl sm:text-3xl font-black tracking-tight !text-white leading-tight">
                {{ $title }}
            </h2>

            @if($subtitle)
                <p class="text-sm sm:text-base text-white/85 mt-2 leading-relaxed">
                    {{ $subtitle }}
                </p>
            @endif

            @if(isset($actions) && !$illustration)
                <div class="mt-5 flex flex-wrap items-center gap-2.5 sm:gap-3 lg:hidden">
                    {{ $actions }}
                </div>
            @elseif(isset($actions) && $illustration)
                <div class="mt-6 flex flex-wrap items-center gap-2.5 sm:gap-3">
                    {{ $actions }}
                </div>
            @endif
        </div>

        @if(isset($actions) && !$illustration)
            <div class="hidden lg:flex flex-wrap items-center gap-3 shrink-0">
                {{ $actions }}
            </div>
        @endif
    </div>

    @if($illustration)
        <div class="absolute -right-4 -bottom-4 sm:right-4 sm:bottom-0 w-32 h-32 sm:w-44 sm:h-44 lg:w-56 lg:h-56 z-0 opacity-15 sm:opacity-30 lg:opacity-95 pointer-events-none">
            <img src="{{ $illustration }}" alt="{{ $illustrationAlt }}" class="w-full h-full object-contain drop-shadow-2xl">
        </div>
    @endif
</section>
