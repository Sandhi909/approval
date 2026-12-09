<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrTemplate extends Model
{
    protected $fillable = [
        'name',
        'label',
        'is_active',
        'positions',
        'qr_size',
        'form_size',
        'background_image',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'positions' => 'array',
            'qr_size' => 'array',
            'form_size' => 'array',
        ];
    }

    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }

    public static function getDefault(): ?self
    {
        return static::where('name', 'default')->first() ?? static::getActive();
    }

    public function getPosition(string $signatureArea): ?array
    {
        return $this->positions[$signatureArea] ?? null;
    }

    public function setPosition(string $signatureArea, float $x, float $y): void
    {
        $positions = $this->positions ?? [];
        $positions[$signatureArea] = ['x' => $x, 'y' => $y];
        $this->positions = $positions;
    }

    public function getQrWidth(): float
    {
        return $this->qr_size['width'] ?? 15;
    }

    public function getQrHeight(): float
    {
        return $this->qr_size['height'] ?? 15;
    }

    public function getBackgroundUrl(): ?string
    {
        if (! $this->background_image) {
            return asset('images/form-keluar-masuk.jpg');
        }

        if (str_starts_with((string) $this->background_image, 'images/')) {
            return asset($this->background_image);
        }

        return asset('storage/'.$this->background_image);
    }

    public function getFormWidth(): float
    {
        return $this->form_size['width'] ?? 210;
    }

    public function getFormHeight(): float
    {
        return $this->form_size['height'] ?? 105;
    }
}
