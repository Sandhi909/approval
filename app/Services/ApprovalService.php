<?php

namespace App\Services;

use App\Enums\ApprovalStatus;
use App\Models\ApprovalLog;
use App\Models\ApprovalRequest;
use App\Models\ApprovalStep;
use App\Models\QrVerification;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ApprovalService
{
    public function __construct(
        private AuditService $audit,
        private NotificationService $notifications,
    ) {}

    public function assignRequestNumber(ApprovalRequest $request): string
    {
        $date = $request->created_at ?? now();
        $number = sprintf('REQ/%s/%05d', $date->format('Y/m'), $request->id);

        $request->forceFill(['request_number' => $number])->save();

        return $number;
    }

    public function submit(ApprovalRequest $request, User $actor, ?CarbonInterface $at = null): ApprovalRequest
    {
        if (! $request->isDraft()) {
            throw ValidationException::withMessages(['status' => 'Hanya pengajuan berstatus draft yang dapat dikirim.']);
        }

        $at ??= now();

        return DB::transaction(function () use ($request, $actor, $at) {
            $request = ApprovalRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if (! $request->isDraft()) {
                throw ValidationException::withMessages(['status' => 'Pengajuan ini sudah pernah dikirim.']);
            }

            $request->forceFill([
                'status' => ApprovalStatus::Pending->value,
                'submitted_at' => $at,
                'current_step' => 1,
                'total_steps' => max(1, $request->total_steps),
            ])->save();

            if ($request->request_number === null) {
                $this->assignRequestNumber($request);
            }

            if (! $request->steps()->exists()) {
                ApprovalStep::create([
                    'approval_request_id' => $request->id,
                    'approver_id' => $request->approver_id,
                    'sequence' => 1,
                    'status' => 'pending',
                ]);
            }

            $this->log($request, $actor, 'submitted', 'Pengajuan dikirim untuk mendapatkan persetujuan.');
            $this->audit->record($actor, 'submitted', 'requests', 'Mengirim pengajuan '.$request->request_number.' untuk persetujuan.', $request);

            $this->notifications->notify(
                $request->approver,
                'approval_requested',
                'Pengajuan baru menunggu persetujuan',
                $actor->name.' mengirim pengajuan "'.$request->title.'" untuk Anda tinjau.',
                route('requests.show', $request),
                ['request_id' => $request->id]
            );

            return $request->fresh();
        });
    }

    public function approve(ApprovalRequest $request, User $approver, ?string $notes = null, ?CarbonInterface $at = null): ApprovalRequest
    {
        $this->ensureDecisionAllowed($request, $approver);
        $at ??= now();

        return DB::transaction(function () use ($request, $approver, $notes, $at) {
            $request = ApprovalRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();
            $this->ensureDecisionAllowed($request, $approver);

            $request->forceFill([
                'status' => ApprovalStatus::Approved->value,
                'approved_at' => $at,
                'rejected_at' => null,
                'rejection_reason' => null,
            ])->save();

            $request->steps()->where('sequence', $request->current_step)->update([
                'status' => 'approved',
                'decided_at' => $at,
                'notes' => $notes,
            ]);

            $token = bin2hex(random_bytes(32));

            QrVerification::create([
                'approval_request_id' => $request->id,
                'token' => $token,
                'document_hash' => hash('sha256', implode('|', [
                    $request->request_number,
                    $request->title,
                    $request->requester_id,
                    $request->approver_id,
                    $at->toIso8601String(),
                ])),
                'issued_at' => $at,
            ]);

            $this->log($request, $approver, 'approved', $notes ?: 'Pengajuan disetujui.');
            $this->audit->record($approver, 'approved', 'approvals', 'Menyetujui pengajuan '.$request->request_number.'.', $request, [
                'amount' => $request->amount,
                'qr_token' => $token,
            ]);

            $message = $approver->name.' menyetujui pengajuan "'.$request->title.'". QR Code persetujuan sudah tersedia dan dapat diunduh.';
            if (is_string($notes) && trim($notes) !== '') {
                $message .= ' Catatan: '.trim($notes);
            }

            $this->notifications->notify(
                $request->requester,
                'request_approved',
                'Pengajuan Anda telah disetujui',
                $message,
                route('requests.show', $request),
                ['request_id' => $request->id, 'notes' => $notes]
            );

            return $request->fresh();
        });
    }

    public function reject(ApprovalRequest $request, User $approver, string $reason, ?CarbonInterface $at = null): ApprovalRequest
    {
        $this->ensureDecisionAllowed($request, $approver);
        $at ??= now();

        if (trim($reason) === '') {
            throw ValidationException::withMessages(['rejection_reason' => 'Alasan penolakan wajib diisi.']);
        }

        return DB::transaction(function () use ($request, $approver, $reason, $at) {
            $request = ApprovalRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();
            $this->ensureDecisionAllowed($request, $approver);

            $request->forceFill([
                'status' => ApprovalStatus::Rejected->value,
                'rejected_at' => $at,
                'rejection_reason' => $reason,
            ])->save();

            $request->steps()->where('sequence', $request->current_step)->update([
                'status' => 'rejected',
                'decided_at' => $at,
                'notes' => $reason,
            ]);

            $this->log($request, $approver, 'rejected', $reason);
            $this->audit->record($approver, 'rejected', 'approvals', 'Menolak pengajuan '.$request->request_number.'.', $request, [
                'reason' => $reason,
            ]);

            $this->notifications->notify(
                $request->requester,
                'request_rejected',
                'Pengajuan Anda ditolak',
                $approver->name.' menolak pengajuan "'.$request->title.'". Silakan periksa catatan penolakan.',
                route('requests.show', $request),
                ['request_id' => $request->id]
            );

            return $request->fresh();
        });
    }

    public function cancel(ApprovalRequest $request, User $actor, ?string $reason = null): ApprovalRequest
    {
        if (! in_array($request->status, [ApprovalStatus::Draft->value, ApprovalStatus::Pending->value], true)) {
            throw ValidationException::withMessages(['status' => 'Pengajuan dengan status ini tidak dapat dibatalkan.']);
        }

        return DB::transaction(function () use ($request, $actor, $reason) {
            $request = ApprovalRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            $request->forceFill([
                'status' => ApprovalStatus::Cancelled->value,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ])->save();

            $request->steps()->where('status', 'pending')->update(['status' => 'cancelled']);

            $this->log($request, $actor, 'cancelled', $reason ?: 'Pengajuan dibatalkan oleh pemohon.');
            $this->audit->record($actor, 'cancelled', 'requests', 'Membatalkan pengajuan '.$request->request_number.'.', $request, [
                'reason' => $reason,
            ]);

            if ($request->submitted_at) {
                $this->notifications->notify(
                    $request->approver,
                    'request_cancelled',
                    'Pengajuan dibatalkan',
                    $request->requester->name.' membatalkan pengajuan "'.$request->title.'".',
                    route('requests.show', $request),
                    ['request_id' => $request->id]
                );
            }

            return $request->fresh();
        });
    }

    public function revoke(ApprovalRequest $request, User $admin, string $reason): ApprovalRequest
    {
        if (! $admin->isAdmin()) {
            throw new AccessDeniedHttpException('Hanya administrator yang dapat mencabut persetujuan.');
        }

        if (! $request->isApproved()) {
            throw ValidationException::withMessages(['status' => 'Hanya persetujuan aktif yang dapat dicabut.']);
        }

        if (trim($reason) === '') {
            throw ValidationException::withMessages(['reason' => 'Alasan pencabutan wajib diisi.']);
        }

        return DB::transaction(function () use ($request, $admin, $reason) {
            $request = ApprovalRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            $request->forceFill([
                'status' => ApprovalStatus::Revoked->value,
                'revoked_at' => now(),
                'revoked_by' => $admin->id,
                'revocation_reason' => $reason,
            ])->save();

            if ($request->qrVerification) {
                $request->qrVerification->forceFill(['revoked_at' => now()])->save();
            }

            $this->log($request, $admin, 'revoked', $reason);
            $this->audit->record($admin, 'revoked', 'approvals', 'Mencabut persetujuan pengajuan '.$request->request_number.'.', $request, [
                'reason' => $reason,
            ]);

            $this->notifications->notify(
                $request->requester,
                'request_revoked',
                'Persetujuan pengajuan dicabut',
                'Persetujuan untuk "'.$request->title.'" telah dicabut oleh administrator. Alasan: '.$reason,
                route('requests.show', $request),
                ['request_id' => $request->id]
            );

            return $request->fresh();
        });
    }

    private function ensureDecisionAllowed(ApprovalRequest $request, User $approver): void
    {
        if (! $approver->isApprover() || $request->approver_id !== $approver->id) {
            throw new AccessDeniedHttpException('Anda tidak berwenang menyetujui pengajuan ini.');
        }

        if (! $request->isPending()) {
            throw ValidationException::withMessages(['decision' => 'Pengajuan ini sudah tidak berada pada status menunggu persetujuan.']);
        }
    }

    private function log(ApprovalRequest $request, ?User $actor, string $action, ?string $notes): void
    {
        ApprovalLog::create([
            'approval_request_id' => $request->id,
            'user_id' => $actor?->id,
            'action' => $action,
            'notes' => $notes,
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
        ]);
    }
}
