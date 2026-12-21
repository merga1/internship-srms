@props([
    'icon' => 'fa-folder-open',
    'title' => 'Nothing here yet',
    'description' => null,
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center ' . ($compact ? 'py-8 px-4' : 'py-12 sm:py-16 px-6')]) }}>
    <div class="{{ $compact ? 'w-12 h-12 text-xl mb-3' : 'w-16 h-16 text-2xl mb-4' }} rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
        <i class="fas {{ $icon }}"></i>
    </div>
    <h4 class="text-base sm:text-lg font-bold text-slate-700">{{ $title }}</h4>
    @if($description)
        <p class="text-xs sm:text-sm text-slate-500 max-w-md mt-1 leading-relaxed">{{ $description }}</p>
    @endif
    @if($slot->isNotEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>
