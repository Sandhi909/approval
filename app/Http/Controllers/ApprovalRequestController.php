<?php

namespace App\Http\Controllers;

use App\Enums\ApprovalStatus;
use App\Http\Requests\StoreApprovalRequestRequest;
use App\Http\Requests\UpdateApprovalRequestRequest;
use App\Models\ApprovalAttachment;
use App\Models\ApprovalRequest;
use App\Models\DocumentCategory;
use App\Models\User;
use App\Services\ApprovalService;
use App\Services\AuditService;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApprovalRequestController extends Controller
{
    public function __construct(
        private ApprovalService $approvalService,
        private AuditService $audit,
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $base = ApprovalRequest::query()->visibleTo($user);

        $statusCounts = (clone $base)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $query = (clone $base)->with(['requester.department', 'category', 'approver'])
            ->search($request->string('q')->toString());

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        $requests = $query->latest('created_at')->paginate(10)->withQueryString();
        $categories = DocumentCategory::orderBy('name')->get();

        return view('requests.index', compact('requests', 'statusCounts', 'categories', 'user'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', ApprovalRequest::class);

        $categories = DocumentCategory::active()->orderBy('sort_order')->orderBy('name')->get();
        $approvers = User::approvers()->with(['department', 'position'])->orderBy('name')->get();
        $approvalRequest = null;

        return view('requests.create', compact('categories', 'approvers', 'approvalRequest'));
    }

    public function store(StoreApprovalRequestRequest $request)
    {
        $data = $request->validated();
        $files = $data['attachments'] ?? [];
        $shouldSubmit = $data['action'] === 'submit';

        unset($data['attachments'], $data['action']);

        $approvalRequest = DB::transaction(function () use ($data, $files, $shouldSubmit, $request) {
            $approvalRequest = ApprovalRequest::create([
                ...$data,
                'requester_id' => $request->user()->id,
                'status' => ApprovalStatus::Draft->value,
                'current_step' => 1,
                'total_steps' => 1,
                'submitted_at' => null,
            ]);

            $this->approvalService->assignRequestNumber($approvalRequest);
            $this->storeAttachments($approvalRequest, $files, $request->user()->id);

            $this->audit->record(
                $request->user(),
                'created',
                'requests',
                'Membuat pengajuan '.$approvalRequest->request_number.'.',
                $approvalRequest
            );

            if ($shouldSubmit) {
                $this->approvalService->submit($approvalRequest, $request->user());
            }

            return $approvalRequest;
        });

        $message = $shouldSubmit
            ? 'Pengajuan berhasil dikirim dan sedang menunggu persetujuan.'
            : 'Draft pengajuan berhasil disimpan.';

        return redirect()->route('requests.show', $approvalRequest)->with('success', $message);
    }

    public function show(Request $request, ApprovalRequest $approvalRequest, QrCodeService $qrCodeService)
    {
        $this->authorize('view', $approvalRequest);

        $approvalRequest->load([
            'requester.department',
            'requester.position',
            'category',
            'approver.department',
            'approver.position',
            'attachments.uploader',
            'logs.user',
            'steps.approver',
            'qrVerification',
            'revokedBy',
        ]);

        $qrDataUri = null;
        $qrDataUriNoName = null;
        if ($approvalRequest->qrVerification) {
            $label = $approvalRequest->approver?->name;
            $initials = $qrCodeService::initials($label);
            $url = $approvalRequest->qrVerification->verificationUrl();

            $qrDataUri = $qrCodeService->dataUri($url, 8, 3, 'H', $label, 2.3, 0.4, $initials);
            $qrDataUriNoName = $qrCodeService->dataUri($url, 8, 3, 'H', null, 2.3, 0.4, $initials);
        }

        $canDecide = $request->user()->can('approve', $approvalRequest);

        return view('requests.show', compact('approvalRequest', 'qrDataUri', 'qrDataUriNoName', 'canDecide'));
    }

    public function edit(Request $request, ApprovalRequest $approvalRequest)
    {
        $this->authorize('update', $approvalRequest);

        $categories = DocumentCategory::active()->orderBy('sort_order')->orderBy('name')->get();
        $approvers = User::approvers()->with(['department', 'position'])->orderBy('name')->get();

        return view('requests.edit', compact('approvalRequest', 'categories', 'approvers'));
    }

    public function update(UpdateApprovalRequestRequest $request, ApprovalRequest $approvalRequest)
    {
        $data = $request->validated();
        $files = $data['attachments'] ?? [];
        $shouldSubmit = $data['action'] === 'submit';

        unset($data['attachments'], $data['action']);

        DB::transaction(function () use ($approvalRequest, $data, $files, $shouldSubmit, $request) {
            $approvalRequest->update($data);
            $this->storeAttachments($approvalRequest, $files, $request->user()->id);

            $this->audit->record(
                $request->user(),
                'updated',
                'requests',
                'Memperbarui draft pengajuan '.$approvalRequest->request_number.'.',
                $approvalRequest
            );

            if ($shouldSubmit) {
                $this->approvalService->submit($approvalRequest, $request->user());
            }
        });

        $message = $shouldSubmit
            ? 'Pengajuan berhasil diperbarui dan dikirim untuk persetujuan.'
            : 'Draft pengajuan berhasil diperbarui.';

        return redirect()->route('requests.show', $approvalRequest)->with('success', $message);
    }

    public function submit(Request $request, ApprovalRequest $approvalRequest)
    {
        $this->authorize('submit', $approvalRequest);
        $this->approvalService->submit($approvalRequest, $request->user());

        return redirect()->route('requests.show', $approvalRequest)
            ->with('success', 'Pengajuan berhasil dikirim dan sedang menunggu persetujuan.');
    }

    public function cancel(Request $request, ApprovalRequest $approvalRequest)
    {
        $this->authorize('cancel', $approvalRequest);

        $validated = $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->approvalService->cancel($approvalRequest, $request->user(), $validated['cancellation_reason'] ?? null);

        return redirect()->route('requests.show', $approvalRequest)
            ->with('success', 'Pengajuan telah dibatalkan.');
    }

    public function attachment(Request $request, ApprovalRequest $approvalRequest, ApprovalAttachment $attachment)
    {
        $this->authorize('downloadAttachment', $approvalRequest);
        abort_unless($attachment->approval_request_id === $approvalRequest->id, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($attachment->file_path), 404, 'Lampiran tidak ditemukan.');

        $path = $disk->path($attachment->file_path);
        $headers = [
            'Content-Type' => $attachment->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ];

        if ($request->boolean('download')) {
            return response()->download($path, $attachment->file_name, $headers);
        }

        return response()->file($path, $headers);
    }

    public function deleteAttachment(Request $request, ApprovalRequest $approvalRequest, ApprovalAttachment $attachment)
    {
        $this->authorize('update', $approvalRequest);
        abort_unless($attachment->approval_request_id === $approvalRequest->id, 404);

        Storage::disk('local')->delete($attachment->file_path);
        $attachment->delete();

        $this->audit->record(
            $request->user(),
            'updated',
            'requests',
            'Menghapus lampiran dari draft pengajuan '.$approvalRequest->request_number.'.',
            $approvalRequest
        );

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }

    private function storeAttachments(ApprovalRequest $approvalRequest, array $files, int $uploadedBy): void
    {
        foreach ($files as $file) {
            if (! $file) {
                continue;
            }

            $extension = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $storedPath = $file->storeAs(
                'approval-attachments/'.$approvalRequest->id,
                Str::uuid().'.'.$extension,
                'local'
            );

            if (! $storedPath) {
                throw new \RuntimeException('Lampiran gagal disimpan.');
            }

            $approvalRequest->attachments()->create([
                'uploaded_by' => $uploadedBy,
                'file_name' => mb_substr(basename($file->getClientOriginalName()), 0, 150),
                'file_path' => $storedPath,
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'file_size' => $file->getSize() ?: 0,
            ]);
        }
    }
}
