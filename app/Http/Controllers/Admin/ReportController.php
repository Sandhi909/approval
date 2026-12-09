<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Exports\ApprovalReportExport;
use App\Http\Controllers\Controller;
use App\Models\ApprovalRequest;
use App\Models\DocumentCategory;
use App\Models\User;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$query, $from, $to, $filters] = $this->buildQuery($request);
        $summaryQuery = clone $query;

        $summary = [
            'total' => (clone $summaryQuery)->count(),
            'approved' => (clone $summaryQuery)->where('status', ApprovalStatus::Approved->value)->count(),
            'pending' => (clone $summaryQuery)->where('status', ApprovalStatus::Pending->value)->count(),
            'rejected' => (clone $summaryQuery)->where('status', ApprovalStatus::Rejected->value)->count(),
            'amount' => (clone $summaryQuery)->where('status', ApprovalStatus::Approved->value)->sum('amount'),
        ];

        $byCategory = (clone $summaryQuery)
            ->selectRaw('category_id, COUNT(*) as total, SUM(CASE WHEN status = ? THEN amount ELSE 0 END) as amount', [ApprovalStatus::Approved->value])
            ->with('category')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $requests = $query->latest('created_at')->paginate(15)->withQueryString();
        $categories = DocumentCategory::orderBy('name')->get();
        $approvers = User::whereHas('role', fn ($q) => $q->where('slug', 'approver'))->orderBy('name')->get();
        $requesters = User::whereHas('role', fn ($q) => $q->where('slug', 'requester'))->orderBy('name')->get();

        return view('admin.reports.index', compact(
            'requests', 'summary', 'byCategory', 'categories', 'approvers',
            'requesters', 'from', 'to', 'filters'
        ));
    }

    public function exportExcel(Request $request, AuditService $audit)
    {
        [$query, $from, $to, $filters] = $this->buildQuery($request);
        $rows = $query->latest('created_at')->limit(5000)->get();

        $audit->record($request->user(), 'exported', 'reports', 'Mengekspor laporan pengajuan ke Excel.', null, [
            'period' => $from->format('Y-m-d').' s/d '.$to->format('Y-m-d'),
            'filters' => $filters,
            'rows' => $rows->count(),
        ]);

        return Excel::download(
            new ApprovalReportExport($rows, [
                'organization' => org_name(),
                'period' => $from->translatedFormat('d F Y').' – '.$to->translatedFormat('d F Y'),
            ]),
            'Laporan-Pengajuan-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function exportPdf(Request $request, AuditService $audit)
    {
        [$query, $from, $to, $filters] = $this->buildQuery($request);
        $requests = $query->latest('created_at')->limit(1000)->get();

        $summary = [
            'total' => $requests->count(),
            'approved' => $requests->where('status', ApprovalStatus::Approved->value)->count(),
            'pending' => $requests->where('status', ApprovalStatus::Pending->value)->count(),
            'rejected' => $requests->where('status', ApprovalStatus::Rejected->value)->count(),
            'amount' => $requests->where('status', ApprovalStatus::Approved->value)->sum('amount'),
        ];

        $audit->record($request->user(), 'exported', 'reports', 'Mengekspor laporan pengajuan ke PDF.', null, [
            'period' => $from->format('Y-m-d').' s/d '.$to->format('Y-m-d'),
            'filters' => $filters,
            'rows' => $requests->count(),
        ]);

        $pdf = Pdf::loadView('pdf.report', [
            'requests' => $requests,
            'summary' => $summary,
            'from' => $from,
            'to' => $to,
            'filters' => $filters,
            'organization' => org_name(),
        ])->setPaper('a4', 'landscape')->setOptions(['defaultFont' => 'DejaVu Sans']);

        return $pdf->download('Laporan-Pengajuan-'.now()->format('Ymd-His').'.pdf');
    }

    private function buildQuery(Request $request): array
    {
        $from = $request->filled('from') ? Carbon::parse($request->input('from'))->startOfDay() : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->input('to'))->endOfDay() : now()->endOfDay();

        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        $filters = [
            'status' => $request->string('status')->toString(),
            'category' => $request->integer('category') ?: null,
            'approver' => $request->integer('approver') ?: null,
            'requester' => $request->integer('requester') ?: null,
            'q' => $request->string('q')->toString(),
        ];

        $query = ApprovalRequest::with(['requester.department', 'category', 'approver'])
            ->whereBetween('created_at', [$from, $to])
            ->when($filters['status'], fn ($q) => $q->where('status', $filters['status']))
            ->when($filters['category'], fn ($q) => $q->where('category_id', $filters['category']))
            ->when($filters['approver'], fn ($q) => $q->where('approver_id', $filters['approver']))
            ->when($filters['requester'], fn ($q) => $q->where('requester_id', $filters['requester']))
            ->search($filters['q']);

        return [$query, $from, $to, $filters];
    }
}
