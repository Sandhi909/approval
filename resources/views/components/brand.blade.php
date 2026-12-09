@props(['variant' => 'default', 'showText' => true, 'size' => 'md'])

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
    <div class="{{ $markSize }} relative flex shrink-0 items-center justify-center overflow-hidden bg-gradient-to-br from-azure-500 via-azure-600 to-brand-900 shadow-[0_8px_20px_-10px_rgba(47,107,255,0.9)] {{ $isLight ? 'ring-1 ring-white/20' : 'ring-1 ring-brand-900/10' }}">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-white/0 via-white/0 to-white/25"></div>
        <svg viewBox="0 0 32 32" class="relative h-[62%] w-[62%]" fill="none" aria-hidden="true">
            <path d="M9 5.5h9.2L24 11.3V24a2.5 2.5 0 0 1-2.5 2.5H9A2.5 2.5 0 0 1 6.5 24V8A2.5 2.5 0 0 1 9 5.5Z" stroke="white" stroke-width="1.55" stroke-linejoin="round"/>
            <path d="M18 5.8V12h6.1" stroke="white" stroke-width="1.55" stroke-linejoin="round"/>
            <path d="m10.6 18.9 3 3 6.1-6.6" stroke="white" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    @if($showText)
        <div class="min-w-0 leading-none">
            <div class="{{ $titleSize }} font-extrabold tracking-[-0.035em] {{ $isLight ? 'text-white' : 'text-brand-900' }}">SIAP</div>
            <div class="mt-1 truncate text-[8.5px] font-semibold uppercase tracking-[0.16em] {{ $isLight ? 'text-white/40' : 'text-slate-400' }}">Persetujuan Dokumen</div>
        </div>
    @endif
</div>
