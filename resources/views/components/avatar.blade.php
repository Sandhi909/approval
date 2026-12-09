@props(['user' => null, 'name' => null, 'size' => 'md', 'ring' => false])

@php
    $displayName = $user?->name ?? $name ?? 'Pengguna';
    $initials = $user?->initials() ?? initials($displayName);
    $color = $user?->avatarColor() ?? '#295473';
    $sizes = [
        'xs' => 'h-7 w-7 text-[9px]',
        'sm' => 'h-8 w-8 text-[10px]',
        'md' => 'h-10 w-10 text-[11px]',
        'lg' => 'h-12 w-12 text-[13px]',
        'xl' => 'h-16 w-16 text-[17px]',
    ];
    $class = $sizes[$size] ?? $sizes['md'];
@endphp

<span
    {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center justify-center rounded-full font-extrabold tracking-wide text-white shadow-sm {$class} " . ($ring ? 'ring-2 ring-white' : '')]) }}
    style="background-color: {{ $color }};"
    title="{{ $displayName }}"
>{{ $initials }}</span>
