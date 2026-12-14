@props(['variant' => 'default', 'showText' => true, 'size' => 'md', 'compact' => false])

@php
    $isLight = $variant === 'light';
    $markSize = match ($size) {
        'sm' => 'h-8 w-8 rounded-[9px]',
        'lg' => 'h-11 w-11 rounded-[13px]',
        default => 'h-10 w-10 rounded-[11px]',
    };
    $titleSize = match ($size) {
        'sm' => 'text-[16px]',
        'lg' => 'text-[20px]',
        default => 'text-[18px]',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-2.5']) }}>
    <div class="{{ $markSize }} relative flex shrink-0 items-center justify-center overflow-hidden">
        <img
            src="{{ asset('images/siap-icon.png') }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="h-full w-full object-contain"
        >
    </div>
    @if($showText)
        <div class="min-w-0 leading-none">
            <div class="{{ $titleSize }} font-extrabold tracking-[-0.035em] {{ $isLight ? 'text-white' : 'text-brand-900' }}">SIAP</div>
            <div class="mt-1 truncate text-[8.5px] font-semibold uppercase tracking-[0.16em] {{ $isLight ? 'text-white/40' : 'text-slate-400' }} {{ $compact ? 'hidden min-[360px]:block' : '' }}">Sistem Informasi Approval</div>
        </div>
    @endif
</div>
