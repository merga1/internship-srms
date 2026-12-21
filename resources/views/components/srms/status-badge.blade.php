@props([
    'variant' => 'neutral',
    'size' => 'sm',
])

@php
    $variants = [
        'success' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'danger' => 'bg-red-100 text-red-700 border-red-200',
        'warning' => 'bg-amber-100 text-amber-800 border-amber-200',
        'info' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'teal' => 'bg-teal-50 text-teal-700 border-teal-200',
        'coral' => 'bg-[#E86F51]/12 text-[#d95f41] border-[#E86F51]/25',
        'neutral' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];
    $sizes = [
        'xs' => 'px-2 py-0.5 text-[10px]',
        'sm' => 'px-2.5 py-1 text-[11px]',
    ];
    $classes = ($variants[$variant] ?? $variants['neutral']) . ' ' . ($sizes[$size] ?? $sizes['sm']);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full border font-bold uppercase tracking-wider whitespace-nowrap $classes"]) }}>
    {{ $slot }}
</span>
