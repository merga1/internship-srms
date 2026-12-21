@props([
    'title',
    'subtitle' => null,
    'backHref' => null,
    'backLabel' => 'Back to List',
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4']) }}>
    <div class="min-w-0">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight break-words">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-sm sm:text-base text-slate-500 mt-1">{{ $subtitle }}</p>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start sm:self-auto shrink-0">
        @if($backHref)
            <a href="{{ $backHref }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors whitespace-nowrap">
                <i class="fas fa-arrow-left"></i> {{ $backLabel }}
            </a>
        @endif
        @if(isset($actions))
            {{ $actions }}
        @endif
    </div>
</div>
