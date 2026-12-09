@props(['icon' => 'file-text', 'title' => 'Belum ada data', 'description' => null, 'actionLabel' => null, 'actionUrl' => null])

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <div class="empty-icon">
        <x-icon :name="$icon" class="h-6 w-6" />
    </div>
    <h3 class="text-[14px] font-bold text-brand-900">{{ $title }}</h3>
    @if($description)
        <p class="mt-1.5 max-w-sm text-[12px] leading-relaxed text-slate-400">{{ $description }}</p>
    @endif
    @if($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-primary btn-sm mt-5">
            <x-icon name="plus" />
            {{ $actionLabel }}
        </a>
    @endif
</div>
