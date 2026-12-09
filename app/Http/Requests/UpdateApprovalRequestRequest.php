<?php

namespace App\Http\Requests;

class UpdateApprovalRequestRequest extends StoreApprovalRequestRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('approvalRequest'));
    }
}
