<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\DocumentCategory;
use App\Models\Position;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminManagementTest extends DomainTestCase
{
    public function test_non_admin_users_cannot_access_admin_areas(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();

        foreach ([$requester, $approver] as $user) {
            $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.reports.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.settings.edit'))->assertForbidden();
        }
    }

    public function test_admin_can_open_all_management_pages(): void
    {
        $admin = $this->makeAdmin();
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $routes = [
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.users.edit', $requester),
            route('admin.categories.index'),
            route('admin.roles.index'),
            route('admin.organization.index'),
            route('admin.organization.index', ['tab' => 'positions']),
            route('admin.reports.index'),
            route('admin.audit-logs.index'),
            route('admin.settings.edit'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_can_create_update_toggle_and_reset_a_user(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Budi Santoso',
                'email' => 'budi@siap.test',
                'phone' => '0813 1111 2222',
                'role_id' => $this->requesterRole->id,
                'department_id' => $this->department->id,
                'position_id' => $this->position->id,
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'budi@siap.test')->firstOrFail();
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Budi Santoso Putra',
                'email' => 'budi.putra@siap.test',
                'phone' => '0813 3333 4444',
                'role_id' => $this->requesterRole->id,
                'department_id' => $this->department->id,
                'position_id' => $this->position->id,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Budi Santoso Putra',
            'email' => 'budi.putra@siap.test',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.toggle', $user))
            ->assertRedirect();

        $this->assertFalse($user->fresh()->is_active);

        $this->actingAs($admin)
            ->post(route('admin.users.reset-password', $user), [
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'password_reset',
        ]);
    }

    public function test_admin_cannot_deactivate_self_or_remove_last_admin(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.users.toggle', $admin))
            ->assertRedirect()
            ->assertSessionHasErrors('user');

        $this->assertTrue($admin->fresh()->is_active);

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $admin))
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role_id' => $this->requesterRole->id,
                'department_id' => $this->department->id,
                'position_id' => $this->position->id,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.edit', $admin))
            ->assertSessionHasErrors('role_id');

        $this->assertSame($this->adminRole->id, $admin->fresh()->role_id);
    }

    public function test_admin_can_manage_document_categories(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Pengadaan Barang',
                'description' => 'Kategori pengadaan barang.',
                'sort_order' => 3,
            ])
            ->assertRedirect();

        $category = DocumentCategory::where('name', 'Pengadaan Barang')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Pengadaan Jasa',
                'description' => 'Kategori pengadaan jasa.',
                'sort_order' => 4,
            ])
            ->assertRedirect();

        $this->assertSame('pengadaan-jasa', $category->fresh()->slug);
        $this->assertSame(4, $category->fresh()->sort_order);

        $this->actingAs($admin)
            ->post(route('admin.categories.toggle', $category))
            ->assertRedirect();

        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_admin_can_manage_role_permissions_but_not_admin_role(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $this->approverRole), [
                'description' => 'Approver dengan izin terbatas.',
                'permissions' => ['view-assigned-request', 'approve-request'],
            ])
            ->assertRedirect();

        $permissions = $this->approverRole->fresh()->permissions;
        sort($permissions);
        $this->assertSame(['approve-request', 'view-assigned-request'], $permissions);

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $this->adminRole), [
                'description' => 'Percobaan mengubah role admin.',
                'permissions' => [],
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('role');
    }

    public function test_admin_can_manage_departments_and_positions(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.organization.departments.store'), [
                'name' => 'Divisi Hukum',
                'code' => 'lgl',
                'description' => 'Legal dan kepatuhan.',
            ])
            ->assertRedirect(route('admin.organization.index', ['tab' => 'departments']));

        $department = Department::where('name', 'Divisi Hukum')->firstOrFail();
        $this->assertSame('LGL', $department->code);

        $this->actingAs($admin)
            ->put(route('admin.organization.departments.update', $department), [
                'name' => 'Divisi Legal',
                'code' => 'leg',
                'description' => 'Legal, kontrak, dan kepatuhan.',
            ])
            ->assertRedirect();

        $this->assertSame('LEG', $department->fresh()->code);

        $this->actingAs($admin)
            ->post(route('admin.organization.departments.toggle', $department))
            ->assertRedirect();

        $this->assertFalse($department->fresh()->is_active);

        $this->actingAs($admin)
            ->post(route('admin.organization.positions.store'), [
                'name' => 'Legal Manager',
                'level' => 7,
                'description' => 'Memimpin fungsi legal.',
            ])
            ->assertRedirect(route('admin.organization.index', ['tab' => 'positions']));

        $position = Position::where('name', 'Legal Manager')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.organization.positions.update', $position), [
                'name' => 'Head of Legal',
                'level' => 8,
                'description' => 'Memimpin fungsi legal dan kepatuhan.',
            ])
            ->assertRedirect();

        $this->assertSame(8, $position->fresh()->level);

        $this->actingAs($admin)
            ->post(route('admin.organization.positions.toggle', $position))
            ->assertRedirect();

        $this->assertFalse($position->fresh()->is_active);
    }

    public function test_department_with_active_users_cannot_be_deactivated(): void
    {
        $admin = $this->makeAdmin();
        $this->makeRequester();

        $this->actingAs($admin)
            ->post(route('admin.organization.departments.toggle', $this->department))
            ->assertRedirect()
            ->assertSessionHasErrors('department');

        $this->assertTrue($this->department->fresh()->is_active);
    }

    public function test_admin_can_update_organization_settings(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'organization_name' => 'PT Cakrawala Baru',
                'organization_short_name' => 'Cakrawala',
                'organization_address' => 'Jl. Contoh No. 1, Jakarta',
                'organization_email' => 'halo@cakrawala.test',
                'organization_phone' => '+62 21 1234 5678',
                'verification_note' => 'Dokumen terverifikasi melalui sistem internal.',
                'proof_disclaimer' => 'Persetujuan elektronik internal dan bukan tanda tangan tersertifikasi.',
            ])
            ->assertRedirect();

        $this->assertSame('PT Cakrawala Baru', Setting::get('organization_name'));
        $this->assertSame('Dokumen terverifikasi melalui sistem internal.', Setting::get('verification_note'));
        $this->assertSame('Persetujuan elektronik internal dan bukan tanda tangan tersertifikasi.', Setting::get('proof_disclaimer'));
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'settings_updated',
            'module' => 'settings',
        ]);
    }

    public function test_admin_can_revoke_approved_request_with_audit_trail(): void
    {
        $admin = $this->makeAdmin();
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($admin)
            ->post(route('admin.requests.revoke', $request), [
                'reason' => 'Ditemukan ketidaksesuaian nilai kontrak yang perlu ditinjau ulang.',
            ])
            ->assertRedirect(route('requests.show', $request));

        $fresh = $request->fresh();
        $this->assertSame('revoked', $fresh->status);
        $this->assertNotNull($fresh->revoked_at);
        $this->assertSame($admin->id, $fresh->revoked_by);
        $this->assertNotNull($fresh->qrVerification->revoked_at);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'revoked',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $requester->id,
            'type' => 'request_revoked',
        ]);
    }

    public function test_non_admin_cannot_revoke_approval(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($approver)
            ->post(route('admin.requests.revoke', $request), [
                'reason' => 'Percobaan pencabutan tanpa kewenangan administrator.',
            ])
            ->assertForbidden();

        $this->assertSame('approved', $request->fresh()->status);
    }

    public function test_admin_can_export_reports_to_pdf_and_excel(): void
    {
        $admin = $this->makeAdmin();
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Laporan Pengajuan');

        $this->actingAs($admin)
            ->get(route('admin.reports.export.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)
            ->get(route('admin.reports.export.excel'))
            ->assertOk();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'exported',
            'module' => 'reports',
        ]);
    }

    public function test_admin_can_open_audit_log_with_recorded_activity(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Dokumen Uji Audit',
                'description' => 'Untuk menguji audit log.',
                'sort_order' => 9,
            ]);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee('Audit Log')
            ->assertSee('Menambahkan kategori Dokumen Uji Audit');
    }

    public function test_admin_sees_all_requests_while_approver_only_sees_assigned_requests(): void
    {
        $admin = $this->makeAdmin();
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $otherApprover = $this->makeApprover();

        $assigned = $this->submitRequest($this->makeRequest($requester, $approver, [
            'title' => 'Pengajuan Khusus Approver Pertama',
        ]), $requester);

        $other = $this->submitRequest($this->makeRequest($requester, $otherApprover, [
            'title' => 'Pengajuan Khusus Approver Kedua',
        ]), $requester);

        $this->actingAs($admin)
            ->get(route('requests.index'))
            ->assertOk()
            ->assertSee($assigned->title)
            ->assertSee($other->title);

        $this->actingAs($approver)
            ->get(route('requests.index'))
            ->assertOk()
            ->assertSee($assigned->title)
            ->assertDontSee($other->title);
    }
}
