<?php

use App\Enums\ApprovalStatus;
use App\Models\Setting;

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount, bool $withPrefix = true): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        $value = (float) $amount;
        $decimals = abs($value - round($value)) > 0.001 ? 2 : 0;
        $formatted = number_format($value, $decimals, ',', '.');

        return ($withPrefix ? 'Rp ' : '').$formatted;
    }
}

if (! function_exists('org_name')) {
    function org_name(): string
    {
        return Setting::get('organization_name', 'PT Nusantara Cakrawala');
    }
}

if (! function_exists('org_short_name')) {
    function org_short_name(): string
    {
        return Setting::get('organization_short_name', 'Nusantara');
    }
}

if (! function_exists('initials')) {
    function initials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name));

        return strtoupper(collect($words)->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    }
}

if (! function_exists('status_options')) {
    function status_options(): array
    {
        return ApprovalStatus::options();
    }
}
