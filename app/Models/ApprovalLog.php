<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalLog extends Model
{
    protected $fillable = ['approval_request_id', 'user_id', 'action', 'notes', 'ip_address'];

    public function request()
    {
        return $this->belongsTo(ApprovalRequest::class, 'approval_request_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'created' => 'Pengajuan dibuat',
            'submitted' => 'Dikirim untuk persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            'revoked' => 'Persetujuan dicabut',
            'updated' => 'Pengajuan diperbarui',
            default => ucfirst($this->action),
        };
    }
}
