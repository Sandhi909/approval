<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'module',
        'subject_type',
        'subject_id',
        'description',
        'ip_address',
        'user_agent',
        'metadata',
    ];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'login' => 'Login',
            'logout' => 'Logout',
            'created' => 'Membuat data',
            'updated' => 'Memperbarui data',
            'deleted' => 'Menghapus data',
            'approved' => 'Menyetujui',
            'rejected' => 'Menolak',
            'submitted' => 'Mengirim pengajuan',
            'cancelled' => 'Membatalkan',
            'revoked' => 'Mencabut persetujuan',
            'activated' => 'Mengaktifkan',
            'deactivated' => 'Menonaktifkan',
            'password_reset' => 'Reset password',
            'exported' => 'Ekspor laporan',
            'settings_updated' => 'Memperbarui pengaturan',
            default => ucfirst(str_replace('_', ' ', $this->action)),
        };
    }

    public function moduleLabel(): string
    {
        return match ($this->module) {
            'auth' => 'Autentikasi',
            'requests' => 'Pengajuan',
            'users' => 'Pengguna',
            'roles' => 'Role & Hak Akses',
            'categories' => 'Kategori',
            'organization' => 'Struktur Organisasi',
            'settings' => 'Pengaturan',
            'reports' => 'Laporan',
            'approvals' => 'Persetujuan',
            default => ucfirst($this->module),
        };
    }
}
