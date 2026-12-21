@props([
    'label',
    'value',
    'icon' => 'fa-chart-bar',
    'color' => 'indigo',
    'badge' => null,
    'badgeVariant' => 'success',
    'suffix' => null,
    'href' => null,
])

@php
    $colorMap = [
        'blue' => 'bg-blue-500/12 text-blue-600',
        'indigo' => 'bg-indigo-500/12 text-indigo-600',
        'orange' => 'bg-orange-500/12 text-orange-500',
        'coral' => 'bg-[#E86F51]/15 text-[#E86F51]',
        'green' => 'bg-emerald-500/12 text-emerald-600',
        'teal' => 'bg-teal-500/12 text-teal-600',
        'purple' => 'bg-purple-500/12 text-purple-600',
        'amber' => 'bg-amber-500/12 text-amber-600',
        'rose' => 'bg-rose-500/12 text-rose-600',
    ];
    $iconClasses = $colorMap[$color] ?? $colorMap['indigo'];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'srms-surface srms-surface-hover stat-card block no-underline']) }}>
    <div class="stat-icon {{ $iconClasses }}">
        <i class="fas {{ $icon }}"></i>
    </div>
    <div class="min-w-0 flex-1">
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider truncate">{{ $label }}</p>
        <div class="flex items-baseline gap-2 flex-wrap mt-0.5">
            <h3 class="text-2xl sm:text-3xl font-black text-slate-800 leading-none">{{ $value }}</h3>
            @if($suffix)
                <span class="text-xs font-bold text-slate-400">{{ $suffix }}</span>
            @endif
            @if($badge)
                <x-srms.status-badge :variant="$badgeVariant" size="xs">{{ $badge }}</x-srms.status-badge>
            @endif
        </div>
    </div>
</{{ $tag }}>
