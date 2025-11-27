@props(['user', 'size' => 'md'])

@php
    $sizes = [
        'xs' => 'w-6 h-6 text-xs',
        'sm' => 'w-8 h-8 text-sm',
        'md' => 'w-10 h-10 text-base',
        'lg' => 'w-12 h-12 text-lg',
        'xl' => 'w-16 h-16 text-xl',
        '2xl' => 'w-20 h-20 text-2xl',
        '3xl' => 'w-32 h-32 text-4xl',
    ];
    
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    
    // Generate color from user ID or name for consistency
    $colors = [
        'bg-red-500',
        'bg-orange-500',
        'bg-amber-500',
        'bg-yellow-500',
        'bg-lime-500',
        'bg-green-500',
        'bg-emerald-500',
        'bg-teal-500',
        'bg-cyan-500',
        'bg-sky-500',
        'bg-blue-500',
        'bg-indigo-500',
        'bg-violet-500',
        'bg-purple-500',
        'bg-fuchsia-500',
        'bg-pink-500',
        'bg-rose-500',
        'bg-aura-primary',
    ];
    
    $colorIndex = ($user->id ?? 0) % count($colors);
    $bgColor = $colors[$colorIndex];
    
    $initial = strtoupper(substr($user->name, 0, 1));
@endphp

@if($user->avatar)
    <img src="{{ Storage::url($user->avatar) }}" 
         alt="{{ $user->name }}" 
         {{ $attributes->merge(['class' => $sizeClass . ' rounded-full object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => $sizeClass . ' rounded-full ' . $bgColor . ' text-white flex items-center justify-center font-semibold']) }}>
        {{ $initial }}
    </div>
@endif
