@props(['label', 'value', 'icon' => 'layers', 'tone' => 'brand'])

@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-700',
        'azure' => 'bg-azure-50 text-azure-600',
        'accent' => 'bg-accent-50 text-accent-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'rose' => 'bg-rose-50 text-rose-500',
        'slate' => 'bg-slate-100 text-slate-500',
        'gold' => 'bg-gold-50 text-gold-600',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card']) }}>
    <div class="flex items-center justify-between gap-2">
        <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">{{ $label }}</div>
        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $tones[$tone] ?? $tones['brand'] }}">
            <x-icon :name="$icon" class="h-3.5 w-3.5" />
        </div>
    </div>
    <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $value }}</div>
</div>
