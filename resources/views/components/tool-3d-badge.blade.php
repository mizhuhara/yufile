@props([
    'category' => 'pdf',
    'label' => null,
    'size' => 'md',
])

@php
    $themes = [
        'pdf' => 'bg-gradient-to-b from-rose-500 to-rose-700 text-white border-rose-400/40',
        'image' => 'bg-gradient-to-b from-blue-500 to-blue-700 text-white border-blue-400/40',
        'office' => 'bg-gradient-to-b from-emerald-500 to-emerald-700 text-white border-emerald-400/40',
        'archive' => 'bg-gradient-to-b from-amber-500 to-amber-700 text-white border-amber-400/40',
    ];

    $sizes = [
        'sm' => ['box' => 'w-10 h-10 rounded-xl', 'icon' => 'w-5 h-5'],
        'md' => ['box' => 'w-11 h-11 rounded-xl', 'icon' => 'w-5 h-5'],
        'lg' => ['box' => 'w-14 h-14 rounded-2xl', 'icon' => 'w-7 h-7'],
    ];

    $theme = $themes[$category] ?? $themes['pdf'];
    $sz = $sizes[$size] ?? $sizes['md'];
@endphp

<div {{ $attributes->merge(['class' => "emblem-3d inline-flex items-center justify-center border flex-shrink-0 transition-transform duration-200 group-hover:scale-105 {$sz['box']} {$theme}"]) }} aria-hidden="true">
    @if ($category === 'pdf')
        <svg class="{{ $sz['icon'] }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 3v5a1 1 0 001 1h5M9 13h6M9 17h4"/>
        </svg>
    @elseif ($category === 'image')
        <svg class="{{ $sz['icon'] }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="14" rx="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="8.5" cy="10" r="1.5"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-4.5-4.5a1.5 1.5 0 00-2.12 0L7 18"/>
        </svg>
    @elseif ($category === 'office')
        <svg class="{{ $sz['icon'] }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a2 2 0 012-2h8l6 6v10a2 2 0 01-2 2H6a2 2 0 01-2-2V5z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 13h8M8 17h8M8 9h3"/>
        </svg>
    @else
        <svg class="{{ $sz['icon'] }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
    @endif
</div>
