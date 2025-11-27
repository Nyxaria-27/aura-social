@props(['size' => 'md', 'class' => ''])

@php
    $sizeClasses = [
        'xs' => 'w-6 h-6',
        'sm' => 'w-8 h-8',
        'md' => 'w-12 h-12',
        'lg' => 'w-16 h-16',
        'xl' => 'w-24 h-24',
    ];
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
    $uniqueId = uniqid();
@endphp

<svg {{ $attributes->merge(['class' => $sizeClass . ' ' . $class]) }} viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <!-- Modern gradient for the A letter -->
        <linearGradient id="letterGradient-{{ $uniqueId }}" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#4A90E2;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#87D3F6;stop-opacity:1" />
        </linearGradient>
    </defs>
    
    <!-- Modern, bold letter 'A' with clean lines -->
    <path d="M 50 15 L 80 85 L 68 85 L 62 70 L 38 70 L 32 85 L 20 85 L 50 15 Z" fill="url(#letterGradient-{{ $uniqueId }})"/>
    
    <!-- Horizontal bar of 'A' - slightly elevated for modern look -->
    <rect x="40" y="60" width="20" height="6" fill="white" rx="1"/>
    
    <!-- Subtle accent dot above A - representing energy/aura -->
    <circle cx="50" cy="8" r="3" fill="#87D3F6" opacity="0.8"/>
</svg>
