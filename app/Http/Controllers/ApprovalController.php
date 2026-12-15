<?php

namespace App\Http\Controllers;

use App\Enums\ApprovalStatus;
use App\Models\ApprovalRequest;
use App\Models\DocumentCategory;
use App\Services\ApprovalService;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function __construct(private ApprovalService $approvalService) {}

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isApprover(), 403);

        $base = ApprovalRequest::where('approver_id', $user->id);
        $tab = $request->string('tab', 'pending')->toString();

        $stats = [
            'total' => (clone $base)->count(),
            'pending' => (clone $base)->where('status', ApprovalStatus::Pending->value)->count(),
            'approved' => (clone $base)->where('status', ApprovalStatus::Approved->value)->count(),
            'rejected' => (clone $base)->where('status', ApprovalStatus::Rejected->value)->count(),
        ];

        $query = (clone $base)->with(['requester.department', 'category', 'steps'])
            ->search($request->string('q')->toString());

        if ($tab === 'history') {
            $query->whereIn('status', [ApprovalStatus::Approved->value, ApprovalStatus::Rejected->value, ApprovalStatus::Revoked->value]);
        } else {
            $query->where('status', ApprovalStatus::Pending->value);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        $requests = $query->orderByRaw("CASE WHEN priority = 'high' THEN 0 WHEN priority = 'normal' THEN 1 ELSE 2 END")
            ->oldest('submitted_at')
            ->paginate(10)
            ->withQueryString();

        $categories = DocumentCategory::orderBy('name')->get();

        return view('approvals.index', compact('requests', 'stats', 'tab', 'categories'));
    }

    public function approve(Request $request, ApprovalRequest $approvalRequest)
    {
        $this->authorize('approve', $approvalRequest);

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'notes.max' => 'Catatan keputusan maksimal 1.000 karakter.',
        ]);

        $this->approvalService->approve($approvalRequest, $request->user(), $validated['notes'] ?? null);

        return redirect()->route('requests.show', $approvalRequest)
            ->with('success', 'Pengajuan disetujui. QR Code dan bukti persetujuan telah diterbitkan.');
    }

    public function reject(Request $request, ApprovalRequest $approvalRequest)
    {
        $this->authorize('reject', $approvalRequest);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $this->approvalService->reject($approvalRequest, $request->user(), $validated['rejection_reason']);

        return redirect()->route('requests.show', $approvalRequest)
            ->with('success', 'Pengajuan telah ditolak dan pemohon akan menerima notifikasi.');
    }
}
