<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $table = 'notifications';

    protected $fillable = ['user_id', 'type', 'title', 'message', 'action_url', 'data', 'read_at'];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function iconName(): string
    {
        return match ($this->type) {
            'approval_requested' => 'inbox',
            'request_approved' => 'check-circle',
            'request_rejected' => 'x-circle',
            'request_revoked' => 'shield-off',
            'request_cancelled' => 'ban',
            default => 'bell',
        };
    }
}
