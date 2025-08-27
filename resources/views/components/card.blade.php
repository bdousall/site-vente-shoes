@props(['title' => null, 'subtitle' => null, 'variant' => 'default'])

@php
    $baseClasses = 'bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden';
    
    $variants = [
        'default' => '',
        'elevated' => 'shadow-lg hover:shadow-xl transition-shadow duration-300',
        'gradient' => 'bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900',
        'bordered' => 'border-2 border-gray-200 dark:border-gray-700',
        'glass' => 'bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm border border-gray-200/50 dark:border-gray-700/50',
    ];
    
    $classes = $baseClasses . ' ' . $variants[$variant];
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if($title || $subtitle)
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            @if($title)
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
            @endif
            @if($subtitle)
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $subtitle }}</p>
            @endif
        </div>
    @endif
    
    <div class="p-6">
        {{ $slot }}
    </div>
</div>

