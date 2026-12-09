<?php

namespace App\Http\Controllers;

use App\Enums\ApprovalStatus;
use App\Models\ApprovalRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $base = ApprovalRequest::query()->visibleTo($user);

        $total = (clone $base)->count();
        $pending = (clone $base)->where('status', ApprovalStatus::Pending->value)->count();
        $approved = (clone $base)->where('status', ApprovalStatus::Approved->value)->count();
        $rejected = (clone $base)->where('status', ApprovalStatus::Rejected->value)->count();
        $draft = (clone $base)->where('status', ApprovalStatus::Draft->value)->count();

        $approvedAmount = (clone $base)->where('status', ApprovalStatus::Approved->value)->sum('amount');

        $recent = (clone $base)->with(['requester.department', 'category', 'approver'])
            ->latest('created_at')->limit(6)->get();

        $queue = collect();
        if ($user->isApprover()) {
            $queue = ApprovalRequest::where('approver_id', $user->id)
                ->where('status', ApprovalStatus::Pending->value)
                ->with(['requester.department', 'category'])
                ->oldest('submitted_at')
                ->limit(5)
                ->get();
        } elseif ($user->isAdmin()) {
            $queue = ApprovalRequest::where('status', ApprovalStatus::Pending->value)
                ->with(['requester.department', 'category', 'approver'])
                ->oldest('submitted_at')
                ->limit(5)
                ->get();
        }

        $start = now()->copy()->startOfMonth()->subMonths(5);
        $grouped = (clone $base)
            ->whereNotNull('submitted_at')
            ->where('submitted_at', '>=', $start)
            ->pluck('submitted_at')
            ->countBy(fn ($submittedAt) => Carbon::parse($submittedAt)->format('Y-m'));

        $months = collect(range(5, 0))->map(fn ($i) => now()->copy()->startOfMonth()->subMonths($i));
        $chartLabels = $months->map(fn (Carbon $date) => $date->translatedFormat('M'))->values()->all();
        $chartValues = $months->map(fn (Carbon $date) => (int) ($grouped[$date->format('Y-m')] ?? 0))->values()->all();

        $statusBreakdown = [
            'Disetujui' => $approved,
            'Menunggu' => $pending,
            'Ditolak' => $rejected,
            'Draft' => $draft,
            'Lainnya' => max(0, $total - ($approved + $pending + $rejected + $draft)),
        ];

        $unread = $user->unreadNotifications()->count();

        return view('dashboard', compact(
            'user', 'total', 'pending', 'approved', 'rejected', 'draft',
            'approvedAmount', 'recent', 'queue', 'chartLabels', 'chartValues',
            'statusBreakdown', 'unread'
        ));
    }
}
