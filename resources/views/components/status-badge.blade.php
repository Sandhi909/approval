@props(['status', 'label' => null])

@php
    $enum = $status instanceof \App\Enums\ApprovalStatus
        ? $status
        : (\App\Enums\ApprovalStatus::tryFrom((string) $status) ?? \App\Enums\ApprovalStatus::Draft);
@endphp

<span {{ $attributes->merge(['class' => $enum->badge()]) }}>
    {{ $label ?? $enum->label() }}
</span>
