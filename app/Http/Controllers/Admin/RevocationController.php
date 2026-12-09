<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApprovalRequest;
use App\Services\ApprovalService;
use Illuminate\Http\Request;

class RevocationController extends Controller
{
    public function store(Request $request, ApprovalRequest $approvalRequest, ApprovalService $approvalService)
    {
        $this->authorize('revoke', $approvalRequest);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1500'],
        ], [
            'reason.required' => 'Alasan pencabutan wajib diisi.',
            'reason.min' => 'Alasan pencabutan minimal 10 karakter.',
        ]);

        $approvalService->revoke($approvalRequest, $request->user(), $validated['reason']);

        return redirect()->route('requests.show', $approvalRequest)
            ->with('success', 'Persetujuan telah dicabut. QR verification tidak lagi menyatakan dokumen berlaku.');
    }
}
