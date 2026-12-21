@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'iconColor' => 'text-accent',
    'flush' => false,
])

<div {{ $attributes->merge(['class' => 'srms-surface ' . ($flush ? '!p-0 overflow-hidden' : '')]) }}>
    @if($title || isset($headerActions))
        <div class="flex flex-wrap items-center justify-between gap-3 {{ $flush ? 'p-5 sm:p-6 border-b border-slate-100' : 'mb-5' }}">
            <div class="min-w-0">
                @if($title)
                    <h3 class="text-lg sm:text-xl font-bold text-slate-800 flex items-center gap-2">
                        @if($icon)
                            <i class="fas {{ $icon }} {{ $iconColor }} shrink-0"></i>
                        @endif
                        <span class="truncate">{{ $title }}</span>
                    </h3>
                @endif
                @if($subtitle)
                    <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if(isset($headerActions))
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    {{ $headerActions }}
                </div>
            @endif
        </div>
    @endif

    {{ $slot }}
</div>
