@props(['token', 'version' => null, 'size' => 'sm'])

@php
    $base = ['token' => $token];
    if ($version !== null) {
        $base['v'] = $version;
    }

    $pngWithName = route('verification.qr.download', $base + ['format' => 'png', 'label' => 1]);
    $pngWithoutName = route('verification.qr.download', $base + ['format' => 'png', 'label' => 0]);
    $jpgWithName = route('verification.qr.download', $base + ['format' => 'jpg', 'label' => 1]);
    $jpgWithoutName = route('verification.qr.download', $base + ['format' => 'jpg', 'label' => 0]);

    $button = $size === 'xs' ? 'btn btn-xs' : 'btn btn-sm';
    $icon = $size === 'xs' ? 'h-3 w-3' : '';
@endphp

<div {{ $attributes->merge(['class' => '']) }}>
    <div class="flex rounded-xl border border-[#e5e9f2] bg-[#f7f8fc] p-1 text-[10px] font-bold">
        <button
            type="button"
            class="flex-1 rounded-lg px-2 py-1.5 transition"
            :class="{ 'bg-white text-brand-900 shadow-sm': withName, 'text-slate-500': !withName }"
            @click="withName = true"
        >
            Dengan nama
        </button>
        <button
            type="button"
            class="flex-1 rounded-lg px-2 py-1.5 transition"
            :class="{ 'bg-white text-brand-900 shadow-sm': !withName, 'text-slate-500': withName }"
            @click="withName = false"
        >
            Tanpa nama
        </button>
    </div>

    <div class="mt-2 grid grid-cols-2 gap-2">
        <a
            href="{{ $pngWithName }}"
            :href="withName ? '{{ $pngWithName }}' : '{{ $pngWithoutName }}'"
            class="{{ $button }} btn-primary"
        >
            <x-icon name="download" class="{{ $icon }}" /> PNG
        </a>
        <a
            href="{{ $jpgWithName }}"
            :href="withName ? '{{ $jpgWithName }}' : '{{ $jpgWithoutName }}'"
            class="{{ $button }} btn-secondary"
        >
            <x-icon name="download" class="{{ $icon }}" /> JPG
        </a>
    </div>

    <p class="mt-2 text-center text-[9px] leading-relaxed text-slate-400" x-text="withName ? 'Nama approver dicetak di bawah QR.' : 'Hanya QR dan inisial, tanpa nama.'">Nama approver dicetak di bawah QR.</p>
</div>
