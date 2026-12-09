<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'department_id',
        'position_id',
        'phone',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(ApprovalRequest::class, 'requester_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(ApprovalRequest::class, 'approver_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function unreadNotifications(): HasMany
    {
        return $this->appNotifications()->whereNull('read_at');
    }

    public function isAdmin(): bool
    {
        return $this->role?->slug === 'admin';
    }

    public function isRequester(): bool
    {
        return $this->role?->slug === 'requester';
    }

    public function isApprover(): bool
    {
        return $this->role?->slug === 'approver';
    }

    public function roleLabel(): string
    {
        return $this->role?->name ?? 'Pengguna';
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return in_array($permission, $this->role?->permissions ?? [], true);
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));

        return strtoupper(collect($words)->take(2)->map(fn ($word) => mb_substr($word, 0, 1))->implode(''));
    }

    public function avatarColor(): string
    {
        $palette = ['#163A5F', '#2E6F6A', '#7A5C2E', '#5A4B81', '#7A3E48', '#2D5C7E', '#4F6B3A'];

        return $palette[$this->id % count($palette)];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeApprovers($query)
    {
        return $query->whereHas('role', fn ($role) => $role->where('slug', 'approver'))->where('is_active', true);
    }

    public static function activeAdminCount(): int
    {
        return Cache::remember('active_admin_count', 60, fn () => static::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->where('is_active', true)->count());
    }
}
