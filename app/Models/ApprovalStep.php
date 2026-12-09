<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalStep extends Model
{
    protected $fillable = ['approval_request_id', 'approver_id', 'sequence', 'status', 'decided_at', 'notes'];

    protected function casts(): array
    {
        return ['decided_at' => 'datetime', 'sequence' => 'integer'];
    }

    public function request()
    {
        return $this->belongsTo(ApprovalRequest::class, 'approval_request_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
