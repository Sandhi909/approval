<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ApprovalRequest extends Model
{
    protected $fillable = [
        'request_number',
        'requester_id',
        'category_id',
        'approver_id',
        'title',
        'document_number',
        'document_date',
        'description',
        'amount',
        'notes',
        'status',
        'priority',
        'current_step',
        'total_steps',
        'submitted_at',
        'approved_at',
        'rejected_at',
        'cancelled_at',
        'revoked_at',
        'revoked_by',
        'rejection_reason',
        'revocation_reason',
        'cancellation_reason',
        'proof_path',
        'proof_hash',
    ];

    protected function casts(): array
    {
        return [
            'document_date' => 'date',
            'amount' => 'decimal:2',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'revoked_at' => 'datetime',
            'current_step' => 'integer',
            'total_steps' => 'integer',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function revokedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ApprovalAttachment::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ApprovalLog::class)->latest();
    }

    public function steps(): HasMany
    {
        return $this->hasMany(ApprovalStep::class)->orderBy('sequence');
    }

    public function qrVerification(): HasOne
    {
        return $this->hasOne(QrVerification::class);
    }

    public function qrTemplate(): BelongsTo
    {
        return $this->belongsTo(QrTemplate::class);
    }

    public function printerProfile(): BelongsTo
    {
        return $this->belongsTo(PrinterProfile::class);
    }

    public function status(): ApprovalStatus
    {
        return ApprovalStatus::tryFrom($this->status) ?? ApprovalStatus::Draft;
    }

    public function isDraft(): bool
    {
        return $this->status === ApprovalStatus::Draft->value;
    }

    public function isPending(): bool
    {
        return $this->status === ApprovalStatus::Pending->value;
    }

    public function isApproved(): bool
    {
        return $this->status === ApprovalStatus::Approved->value;
    }

    public function isRejected(): bool
    {
        return $this->status === ApprovalStatus::Rejected->value;
    }

    public function isCancelled(): bool
    {
        return $this->status === ApprovalStatus::Cancelled->value;
    }

    public function isRevoked(): bool
    {
        return $this->status === ApprovalStatus::Revoked->value;
    }

    public function amountFormatted(): string
    {
        return $this->amount !== null ? format_rupiah((float) $this->amount) : '—';
    }

    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isApprover()) {
            return $query->where('approver_id', $user->id);
        }

        return $query->where('requester_id', $user->id);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('request_number', 'like', "%{$term}%")
                ->orWhere('title', 'like', "%{$term}%")
                ->orWhere('document_number', 'like', "%{$term}%")
                ->orWhereHas('requester', fn ($u) => $u->where('name', 'like', "%{$term}%"));
        });
    }

    /**
     * Catatan yang ditulis approver saat menyetujui pengajuan.
     * Null bila approver tidak mengisi catatan (bukan teks default log).
     */
    public function approvalNote(): ?string
    {
        $stepNote = $this->steps->firstWhere('status', 'approved')?->notes;

        if (is_string($stepNote) && trim($stepNote) !== '') {
            return trim($stepNote);
        }

        $logNote = $this->logs->firstWhere('action', 'approved')?->notes;

        if (is_string($logNote) && trim($logNote) !== '' && trim($logNote) !== 'Pengajuan disetujui.') {
            return trim($logNote);
        }

        return null;
    }

    public function timeline(): array
    {
        $items = [];

        if ($this->created_at) {
            $items[] = [
                'title' => 'Pengajuan dibuat',
                'actor' => $this->requester?->name,
                'at' => $this->created_at,
                'type' => 'created',
            ];
        }

        if ($this->submitted_at) {
            $items[] = [
                'title' => 'Dikirim untuk persetujuan',
                'actor' => $this->requester?->name,
                'at' => $this->submitted_at,
                'type' => 'submitted',
            ];
        }

        if ($this->approved_at) {
            $items[] = [
                'title' => 'Disetujui',
                'actor' => $this->approver?->name,
                'at' => $this->approved_at,
                'type' => 'approved',
                'notes' => $this->approvalNote(),
            ];
        }

        if ($this->rejected_at) {
            $items[] = [
                'title' => 'Ditolak',
                'actor' => $this->approver?->name,
                'at' => $this->rejected_at,
                'type' => 'rejected',
                'notes' => $this->rejection_reason,
            ];
        }

        if ($this->cancelled_at) {
            $items[] = [
                'title' => 'Pengajuan dibatalkan',
                'actor' => $this->requester?->name,
                'at' => $this->cancelled_at,
                'type' => 'cancelled',
                'notes' => $this->cancellation_reason,
            ];
        }

        if ($this->revoked_at) {
            $items[] = [
                'title' => 'Persetujuan dicabut',
                'actor' => $this->revokedBy?->name,
                'at' => $this->revoked_at,
                'type' => 'revoked',
                'notes' => $this->revocation_reason,
            ];
        }

        return collect($items)->sortBy('at')->values()->all();
    }
}
