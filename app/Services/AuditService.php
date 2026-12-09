<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public function record(
        User|int|null $actor,
        string $action,
        string $module,
        string $description,
        ?Model $subject = null,
        array $metadata = []
    ): AuditLog {
        $userId = $actor instanceof User ? $actor->id : $actor;

        return AuditLog::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'module' => $module,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
            'user_agent' => app()->runningInConsole() ? 'Seeder' : substr((string) request()->userAgent(), 0, 255),
            'metadata' => $metadata ?: null,
        ]);
    }
}
