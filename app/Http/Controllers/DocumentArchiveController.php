<?php

namespace App\Http\Controllers;

use App\Enums\ApprovalStatus;
use App\Models\ApprovalRequest;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;

class DocumentArchiveController extends Controller
{
    public function approved(Request $request)
    {
        $user = $request->user();

        $query = ApprovalRequest::query()->visibleTo($user)
            ->whereIn('status', [ApprovalStatus::Approved->value, ApprovalStatus::Revoked->value])
            ->with(['requester.department', 'category', 'approver', 'qrVerification'])
            ->search($request->string('q')->toString());

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('from')) {
            $query->whereDate('approved_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('approved_at', '<=', $request->date('to'));
        }

        $requests = $query->latest('approved_at')->paginate(10)->withQueryString();
        $categories = DocumentCategory::orderBy('name')->get();
        $stats = [
            'total' => ApprovalRequest::query()->visibleTo($user)->whereIn('status', [ApprovalStatus::Approved->value, ApprovalStatus::Revoked->value])->count(),
            'active' => ApprovalRequest::query()->visibleTo($user)->where('status', ApprovalStatus::Approved->value)->count(),
            'revoked' => ApprovalRequest::query()->visibleTo($user)->where('status', ApprovalStatus::Revoked->value)->count(),
            'amount' => ApprovalRequest::query()->visibleTo($user)->where('status', ApprovalStatus::Approved->value)->sum('amount'),
        ];

        return view('documents.approved', compact('requests', 'categories', 'stats'));
    }

    public function rejected(Request $request)
    {
        $user = $request->user();

        $query = ApprovalRequest::query()->visibleTo($user)
            ->where('status', ApprovalStatus::Rejected->value)
            ->with(['requester.department', 'category', 'approver'])
            ->search($request->string('q')->toString());

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('from')) {
            $query->whereDate('rejected_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('rejected_at', '<=', $request->date('to'));
        }

        $requests = $query->latest('rejected_at')->paginate(10)->withQueryString();
        $categories = DocumentCategory::orderBy('name')->get();

        return view('documents.rejected', compact('requests', 'categories'));
    }
}
