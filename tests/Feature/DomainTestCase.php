<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\Department;
use App\Models\DocumentCategory;
use App\Models\Position;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\ApprovalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

abstract class DomainTestCase extends TestCase
{
    use RefreshDatabase;

    protected Role $adminRole;

    protected Role $requesterRole;

    protected Role $approverRole;

    protected Department $department;

    protected Position $position;

    protected DocumentCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Cache::flush();

        $this->adminRole = Role::create([
            'name' => 'Administrator',
            'slug' => 'admin',
            'description' => 'Akses penuh sistem.',
            'permissions' => array_keys(Role::PERMISSIONS),
            'is_system' => true,
        ]);

        $this->requesterRole = Role::create([
            'name' => 'Requester',
            'slug' => 'requester',
            'description' => 'Membuat pengajuan.',
            'permissions' => ['create-request', 'view-own-request', 'cancel-request', 'download-proof'],
            'is_system' => true,
        ]);

        $this->approverRole = Role::create([
            'name' => 'Approver',
            'slug' => 'approver',
            'description' => 'Menyetujui pengajuan.',
            'permissions' => ['view-assigned-request', 'approve-request', 'reject-request', 'download-proof'],
            'is_system' => true,
        ]);

        $this->department = Department::create([
            'name' => 'Divisi Keuangan',
            'code' => 'FIN',
            'description' => 'Keuangan dan akuntansi.',
            'is_active' => true,
        ]);

        $this->position = Position::create([
            'name' => 'Staff Keuangan',
            'level' => 2,
            'description' => 'Pelaksana administrasi keuangan.',
            'is_active' => true,
        ]);

        $this->category = DocumentCategory::create([
            'name' => 'Pengajuan Anggaran',
            'slug' => 'pengajuan-anggaran',
            'description' => 'Usulan anggaran kegiatan.',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        Setting::put('organization_name', 'PT Nusantara Cakrawala', 'organization');
        Setting::put('organization_short_name', 'Nusantara', 'organization');
        Setting::put('organization_address', 'Jl. Jenderal Sudirman 52-53, Jakarta', 'organization');
        Setting::put('organization_email', 'corporate@nusantara.test', 'organization');
        Setting::put('organization_phone', '+62 21 5140 2200', 'organization');
        Setting::put('verification_note', 'Dokumen telah disetujui melalui SIAP.', 'organization');
        Setting::put('proof_disclaimer', 'Persetujuan elektronik internal, bukan PSrE.', 'documents');
    }

    protected function makeUser(Role $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role_id' => $role->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'phone' => '0812 0000 0000',
            'is_active' => true,
        ], $attributes));
    }

    protected function makeAdmin(array $attributes = []): User
    {
        return $this->makeUser($this->adminRole, $attributes);
    }

    protected function makeRequester(array $attributes = []): User
    {
        return $this->makeUser($this->requesterRole, $attributes);
    }

    protected function makeApprover(array $attributes = []): User
    {
        return $this->makeUser($this->approverRole, $attributes);
    }

    protected function makeRequest(User $requester, User $approver, array $overrides = []): ApprovalRequest
    {
        $request = ApprovalRequest::create(array_merge([
            'requester_id' => $requester->id,
            'approver_id' => $approver->id,
            'category_id' => $this->category->id,
            'title' => 'Pengajuan Pengujian '.Str::upper(Str::random(5)),
            'document_number' => 'TEST/'.Str::upper(Str::random(6)),
            'document_date' => now()->toDateString(),
            'description' => 'Deskripsi pengajuan pengujian yang lengkap dan memenuhi batas minimal karakter.',
            'amount' => 1500000,
            'notes' => 'Catatan internal pengujian.',
            'status' => 'draft',
            'priority' => 'normal',
            'current_step' => 1,
            'total_steps' => 1,
        ], $overrides));

        app(ApprovalService::class)->assignRequestNumber($request);

        return $request->fresh();
    }

    protected function submitRequest(ApprovalRequest $request, User $actor): ApprovalRequest
    {
        return app(ApprovalService::class)->submit($request, $actor)->fresh();
    }

    protected function approveRequest(ApprovalRequest $request, User $approver): ApprovalRequest
    {
        return app(ApprovalService::class)->approve($request->fresh(), $approver, 'Disetujui setelah pemeriksaan dokumen.')->fresh();
    }

    protected function rejectRequest(ApprovalRequest $request, User $approver): ApprovalRequest
    {
        return app(ApprovalService::class)->reject($request->fresh(), $approver, 'Dokumen pendukung belum lengkap.')->fresh();
    }
}
