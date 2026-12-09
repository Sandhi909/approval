<?php

namespace App\Policies;

use App\Enums\ApprovalStatus;
use App\Models\ApprovalRequest;
use App\Models\User;

class ApprovalRequestPolicy
{
    public function view(User $user, ApprovalRequest $request): bool
    {
        return $user->isAdmin()
            || $request->requester_id === $user->id
            || $request->approver_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('create-request') || $user->isAdmin();
    }

    public function update(User $user, ApprovalRequest $request): bool
    {
        return $request->requester_id === $user->id && $request->isDraft();
    }

    public function submit(User $user, ApprovalRequest $request): bool
    {
        return $request->requester_id === $user->id && $request->isDraft();
    }

    public function cancel(User $user, ApprovalRequest $request): bool
    {
        if ($user->isAdmin()) {
            return in_array($request->status, [ApprovalStatus::Draft->value, ApprovalStatus::Pending->value], true);
        }

        return $request->requester_id === $user->id
            && in_array($request->status, [ApprovalStatus::Draft->value, ApprovalStatus::Pending->value], true);
    }

    public function approve(User $user, ApprovalRequest $request): bool
    {
        return $user->isApprover()
            && $request->approver_id === $user->id
            && $request->isPending();
    }

    public function reject(User $user, ApprovalRequest $request): bool
    {
        return $this->approve($user, $request);
    }

    public function downloadAttachment(User $user, ApprovalRequest $request): bool
    {
        return $this->view($user, $request);
    }

    public function revoke(User $user, ApprovalRequest $request): bool
    {
        return $user->isAdmin() && $request->isApproved();
    }
}
