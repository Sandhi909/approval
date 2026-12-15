<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\ApprovalRequest;
use App\Models\ApprovalStep;
use App\Models\QrVerification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RequestWorkflowTest extends DomainTestCase
{
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category_id' => $this->category->id,
            'approver_id' => $this->makeApprover()->id,
            'title' => 'Pengajuan Anggaran Perjalanan Dinas',
            'document_number' => 'FIN/PRG/2026/900',
            'document_date' => now()->subDay()->toDateString(),
            'description' => 'Pengajuan anggaran perjalanan dinas untuk koordinasi regional dan audit internal.',
            'amount' => '1.500.000',
            'notes' => 'Mohon diproses sesuai ketentuan.',
            'priority' => 'normal',
            'action' => 'draft',
        ], $overrides);
    }

    public function test_requester_can_create_a_draft(): void
    {
        $requester = $this->makeRequester();
        $payload = $this->payload();

        $this->actingAs($requester)
            ->post(route('requests.store'), $payload)
            ->assertRedirect();

        $request = ApprovalRequest::firstOrFail();

        $this->assertSame('draft', $request->status);
        $this->assertSame($requester->id, $request->requester_id);
        $this->assertNotNull($request->request_number);
        $this->assertSame('1500000.00', (string) $request->amount);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $requester->id,
            'action' => 'created',
            'module' => 'requests',
        ]);
    }

    public function test_requester_can_create_and_submit_in_one_step(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $payload = $this->payload(['approver_id' => $approver->id, 'action' => 'submit']);

        $this->actingAs($requester)
            ->post(route('requests.store'), $payload)
            ->assertRedirect();

        $request = ApprovalRequest::firstOrFail();

        $this->assertSame('pending', $request->status);
        $this->assertNotNull($request->submitted_at);
        $this->assertDatabaseHas('approval_steps', [
            'approval_request_id' => $request->id,
            'approver_id' => $approver->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $approver->id,
            'type' => 'approval_requested',
        ]);
    }

    public function test_draft_can_be_submitted_through_the_submit_action(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->makeRequest($requester, $approver);

        $this->actingAs($requester)
            ->post(route('requests.submit', $request))
            ->assertRedirect(route('requests.show', $request));

        $fresh = $request->fresh();
        $this->assertSame('pending', $fresh->status);
        $this->assertNotNull($fresh->submitted_at);
        $this->assertSame(1, $fresh->steps()->count());
    }

    public function test_approver_can_preview_attachment_without_downloading(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();

        $this->actingAs($requester)
            ->post(route('requests.store'), $this->payload([
                'approver_id' => $approver->id,
                'action' => 'submit',
                'attachments' => [UploadedFile::fake()->create('dokumen-pendukung.pdf', 40, 'application/pdf')],
            ]))
            ->assertRedirect();

        $request = ApprovalRequest::firstOrFail();
        $attachment = $request->attachments()->firstOrFail();

        $this->assertTrue(Storage::disk('local')->exists($attachment->file_path));

        $this->actingAs($approver)
            ->get(route('requests.attachments.show', [$request, $attachment]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_requester_can_delete_attachment_from_draft(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();

        $this->actingAs($requester)
            ->post(route('requests.store'), $this->payload([
                'approver_id' => $approver->id,
                'attachments' => [UploadedFile::fake()->create('draft.pdf', 10, 'application/pdf')],
            ]));

        $request = ApprovalRequest::firstOrFail();
        $attachment = $request->attachments()->firstOrFail();
        $path = $attachment->file_path;

        $this->actingAs($requester)
            ->delete(route('requests.attachments.destroy', [$request, $attachment]))
            ->assertRedirect();

        $this->assertDatabaseMissing('approval_attachments', ['id' => $attachment->id]);
        $this->assertFalse(Storage::disk('local')->exists($path));
    }

    public function test_unrelated_requester_cannot_view_attachment(): void
    {
        $requester = $this->makeRequester();
        $otherRequester = $this->makeRequester();
        $approver = $this->makeApprover();

        $this->actingAs($requester)
            ->post(route('requests.store'), $this->payload([
                'approver_id' => $approver->id,
                'attachments' => [UploadedFile::fake()->create('private.pdf', 10, 'application/pdf')],
            ]));

        $request = ApprovalRequest::firstOrFail();
        $attachment = $request->attachments()->firstOrFail();

        $this->actingAs($otherRequester)
            ->get(route('requests.attachments.show', [$request, $attachment]))
            ->assertForbidden();
    }

    public function test_approver_can_approve_and_system_issues_a_single_qr_code(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->submitRequest($this->makeRequest($requester, $approver), $requester);

        $this->actingAs($approver)
            ->post(route('approvals.approve', $request), ['notes' => 'Seluruh dokumen telah sesuai.'])
            ->assertRedirect(route('requests.show', $request));

        $fresh = $request->fresh();
        $qr = $fresh->qrVerification;

        $this->assertSame('approved', $fresh->status);
        $this->assertNotNull($fresh->approved_at);
        $this->assertNotNull($qr);
        $this->assertInstanceOf(QrVerification::class, $qr);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $qr->token);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $qr->document_hash);
        $this->assertNull($fresh->proof_path);
        $this->assertNull($fresh->proof_hash);
        $this->assertSame('approved', ApprovalStep::where('approval_request_id', $fresh->id)->value('status'));
        $this->assertDatabaseHas('notifications', [
            'user_id' => $requester->id,
            'type' => 'request_approved',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $approver->id,
            'action' => 'approved',
        ]);

        // Catatan approver harus terbaca kembali dan tampil untuk pemohon.
        $this->assertSame('Seluruh dokumen telah sesuai.', $fresh->approvalNote());
        $this->assertStringContainsString(
            'Seluruh dokumen telah sesuai.',
            AppNotification::where('user_id', $requester->id)->where('type', 'request_approved')->value('message')
        );

        $this->actingAs($requester)
            ->get(route('requests.show', $request))
            ->assertOk()
            ->assertSee('Catatan persetujuan')
            ->assertSee('Seluruh dokumen telah sesuai.');
    }

    public function test_only_the_assigned_approver_can_decide(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $otherApprover = $this->makeApprover();
        $request = $this->submitRequest($this->makeRequest($requester, $approver), $requester);

        $this->actingAs($otherApprover)
            ->post(route('approvals.approve', $request))
            ->assertForbidden();

        $this->assertSame('pending', $request->fresh()->status);
    }

    public function test_approver_can_reject_only_with_a_reason(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->submitRequest($this->makeRequest($requester, $approver), $requester);

        $this->actingAs($approver)
            ->from(route('requests.show', $request))
            ->post(route('approvals.reject', $request), ['rejection_reason' => ''])
            ->assertRedirect(route('requests.show', $request))
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame('pending', $request->fresh()->status);

        $this->actingAs($approver)
            ->post(route('approvals.reject', $request), [
                'rejection_reason' => 'Dokumen pendukung belum lengkap dan perlu diperbaiki.',
            ])
            ->assertRedirect(route('requests.show', $request));

        $fresh = $request->fresh();
        $this->assertSame('rejected', $fresh->status);
        $this->assertNotNull($fresh->rejected_at);
        $this->assertNotNull($fresh->rejection_reason);
        $this->assertNull($fresh->qrVerification);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $requester->id,
            'type' => 'request_rejected',
        ]);
    }

    public function test_requester_can_cancel_pending_request(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->submitRequest($this->makeRequest($requester, $approver), $requester);

        $this->actingAs($requester)
            ->post(route('requests.cancel', $request), [
                'cancellation_reason' => 'Kegiatan dibatalkan karena perubahan jadwal.',
            ])
            ->assertRedirect(route('requests.show', $request));

        $fresh = $request->fresh();
        $this->assertSame('cancelled', $fresh->status);
        $this->assertNotNull($fresh->cancelled_at);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $approver->id,
            'type' => 'request_cancelled',
        ]);
    }

    public function test_pending_and_approved_requests_cannot_be_edited_or_decided_twice(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->submitRequest($this->makeRequest($requester, $approver), $requester);

        $this->actingAs($requester)
            ->put(route('requests.update', $request), $this->payload([
                'approver_id' => $approver->id,
                'action' => 'draft',
            ]))
            ->assertForbidden();

        $this->approveRequest($request, $approver);

        $this->actingAs($approver)
            ->post(route('approvals.approve', $request->fresh()))
            ->assertForbidden();

        $this->assertSame('approved', $request->fresh()->status);
    }

    public function test_approver_cannot_create_requests_without_permission(): void
    {
        $approver = $this->makeApprover();

        $this->actingAs($approver)
            ->get(route('requests.create'))
            ->assertForbidden();
    }
}
