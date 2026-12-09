<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrinterProfile extends Model
{
    protected $fillable = [
        'name',
        'label',
        'paper_size',
        'offset',
        'scale',
        'print_method',
        'a4_form_position',
        'is_default',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'offset' => 'array',
            'a4_form_position' => 'array',
            'scale' => 'float',
            'is_default' => 'boolean',
        ];
    }

    public static function getDefault(): ?self
    {
        return static::where('is_default', true)->first() ?? static::first();
    }

    public function getOffsetX(): float
    {
        return $this->offset['x'] ?? 0;
    }

    public function getOffsetY(): float
    {
        return $this->offset['y'] ?? 0;
    }

    public function getA4FormX(): float
    {
        return $this->a4_form_position['x'] ?? 0;
    }

    public function getA4FormY(): float
    {
        return $this->a4_form_position['y'] ?? 0;
    }

    public function getA4FormRotation(): float
    {
        return $this->a4_form_position['rotation'] ?? 0;
    }
}
