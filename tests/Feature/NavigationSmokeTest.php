<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Services\ApprovalService;

class NavigationSmokeTest extends DomainTestCase
{
    public function test_requester_pages_render_for_every_request_status(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $admin = $this->makeAdmin();

        $draft = $this->makeRequest($requester, $approver);
        $pending = $this->submitRequest($this->makeRequest($requester, $approver), $requester);
        $approved = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );
        $rejected = $this->rejectRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );
        $cancelled = $this->submitRequest($this->makeRequest($requester, $approver), $requester);
        app(ApprovalService::class)->cancel($cancelled, $requester, 'Dibatalkan untuk pengujian.');
        $revoked = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );
        app(ApprovalService::class)->revoke($revoked->fresh(), $admin, 'Pencabutan untuk pengujian navigasi.');

        $this->actingAs($requester)->get(route('dashboard'))->assertOk();
        $this->actingAs($requester)->get(route('requests.index'))->assertOk();
        $this->actingAs($requester)->get(route('requests.create'))->assertOk();
        $this->actingAs($requester)->get(route('requests.edit', $draft))->assertOk();
        $this->actingAs($requester)->get(route('notifications.index'))->assertOk();
        $this->actingAs($requester)->get(route('profile.edit'))->assertOk();
        $this->actingAs($requester)->get(route('documents.approved'))->assertOk();
        $this->actingAs($requester)->get(route('documents.rejected'))->assertOk();

        foreach ([$draft, $pending, $approved, $rejected, $cancelled->fresh(), $revoked->fresh()] as $request) {
            $this->actingAs($requester)
                ->get(route('requests.show', $request))
                ->assertOk();
        }

        $this->actingAs($requester)
            ->get(route('requests.index', [
                'status' => 'approved',
                'category' => $this->category->id,
                'q' => 'Pengajuan',
                'from' => now()->subMonth()->toDateString(),
                'to' => now()->toDateString(),
            ]))
            ->assertOk();
    }

    public function test_approver_pages_render_with_queue_and_history(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $otherApprover = $this->makeApprover();

        $pending = $this->submitRequest($this->makeRequest($requester, $approver, ['priority' => 'high']), $requester);
        $approved = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );
        $rejected = $this->rejectRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );
        $this->submitRequest($this->makeRequest($requester, $otherApprover), $requester);

        $this->actingAs($approver)->get(route('dashboard'))->assertOk();
        $this->actingAs($approver)->get(route('requests.index'))->assertOk();
        $this->actingAs($approver)->get(route('requests.show', $pending))->assertOk();
        $this->actingAs($approver)->get(route('requests.show', $approved))->assertOk();
        $this->actingAs($approver)->get(route('requests.show', $rejected))->assertOk();
        $this->actingAs($approver)->get(route('approvals.index'))->assertOk();
        $this->actingAs($approver)->get(route('approvals.index', ['tab' => 'history']))->assertOk();
        $this->actingAs($approver)
            ->get(route('approvals.index', [
                'tab' => 'pending',
                'q' => 'Pengajuan',
                'category' => $this->category->id,
                'priority' => 'high',
            ]))
            ->assertOk();
        $this->actingAs($approver)->get(route('documents.approved'))->assertOk();
        $this->actingAs($approver)->get(route('documents.rejected'))->assertOk();
        $this->actingAs($approver)->get(route('notifications.index'))->assertOk();
        $this->actingAs($approver)->get(route('profile.edit'))->assertOk();
    }

    public function test_non_approver_cannot_access_approval_queue(): void
    {
        $requester = $this->makeRequester();
        $admin = $this->makeAdmin();

        $this->actingAs($requester)->get(route('approvals.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('approvals.index'))->assertForbidden();
    }

    public function test_admin_pages_render_with_filtered_data(): void
    {
        $admin = $this->makeAdmin();
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('requests.show', $request))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index', ['q' => $requester->name, 'role' => $this->requesterRole->id, 'status' => 'active']))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index', [
            'from' => now()->subMonth()->toDateString(),
            'to' => now()->toDateString(),
            'status' => 'approved',
            'category' => $this->category->id,
            'approver' => $approver->id,
            'requester' => $requester->id,
            'q' => 'Pengajuan',
        ]))->assertOk();
        $this->actingAs($admin)->get(route('admin.audit-logs.index', [
            'q' => 'pengajuan',
            'module' => 'requests',
            'action' => 'submitted',
            'user' => $requester->id,
            'from' => now()->subMonth()->toDateString(),
            'to' => now()->toDateString(),
        ]))->assertOk();
        $this->actingAs($admin)->get(route('documents.approved', [
            'q' => 'Pengajuan',
            'category' => $this->category->id,
            'from' => now()->subMonth()->toDateString(),
            'to' => now()->toDateString(),
        ]))->assertOk();
        $this->actingAs($admin)->get(route('documents.rejected'))->assertOk();
        $this->actingAs($admin)->get(route('notifications.index'))->assertOk();
        $this->actingAs($admin)->get(route('profile.edit'))->assertOk();
    }

    public function test_notifications_can_be_opened_and_marked_as_read(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();

        $this->actingAs($requester)->post(route('requests.store'), [
            'category_id' => $this->category->id,
            'approver_id' => $approver->id,
            'title' => 'Pengajuan Notifikasi Pengujian',
            'document_number' => 'TEST/NOTIF/001',
            'document_date' => now()->toDateString(),
            'description' => 'Pengajuan untuk menguji notifikasi dan tautan tindakan pada sistem.',
            'amount' => 100000,
            'priority' => 'normal',
            'action' => 'submit',
        ]);

        $notification = $approver->unreadNotifications()->firstOrFail();
        $this->assertNull($notification->read_at);

        $this->actingAs($approver)
            ->get(route('notifications.open', $notification))
            ->assertRedirect(route('requests.show', ApprovalRequest::firstOrFail()));

        $this->assertNotNull($notification->fresh()->read_at);

        $second = $approver->unreadNotifications()->first();
        if ($second) {
            $this->actingAs($approver)
                ->post(route('notifications.read-all'))
                ->assertRedirect();
            $this->assertSame(0, $approver->unreadNotifications()->count());
        }
    }
}
