<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const PERMISSIONS = [
        'create-request' => ['group' => 'Pengajuan', 'label' => 'Membuat pengajuan baru'],
        'view-own-request' => ['group' => 'Pengajuan', 'label' => 'Melihat pengajuan sendiri'],
        'cancel-request' => ['group' => 'Pengajuan', 'label' => 'Membatalkan pengajuan'],
        'view-assigned-request' => ['group' => 'Persetujuan', 'label' => 'Melihat pengajuan yang ditujukan'],
        'approve-request' => ['group' => 'Persetujuan', 'label' => 'Menyetujui pengajuan'],
        'reject-request' => ['group' => 'Persetujuan', 'label' => 'Menolak pengajuan'],
        'download-proof' => ['group' => 'Dokumen', 'label' => 'Mengunduh QR persetujuan'],
        'view-all-requests' => ['group' => 'Administrasi', 'label' => 'Melihat seluruh pengajuan'],
        'manage-users' => ['group' => 'Administrasi', 'label' => 'Mengelola pengguna'],
        'manage-roles' => ['group' => 'Administrasi', 'label' => 'Mengelola role & hak akses'],
        'manage-categories' => ['group' => 'Administrasi', 'label' => 'Mengelola kategori dokumen'],
        'view-reports' => ['group' => 'Administrasi', 'label' => 'Mengakses laporan & ekspor'],
        'view-audit-logs' => ['group' => 'Administrasi', 'label' => 'Melihat audit log'],
        'manage-settings' => ['group' => 'Administrasi', 'label' => 'Mengelola pengaturan sistem'],
    ];

    protected $fillable = ['name', 'slug', 'description', 'permissions', 'is_system'];

    protected function casts(): array
    {
        return [
            'permissions' => 'array',
            'is_system' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
