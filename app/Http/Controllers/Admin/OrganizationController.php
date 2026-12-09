<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Position;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->string('tab', 'departments')->toString();
        $departments = Department::withCount('users')->orderBy('name')->get();
        $positions = Position::withCount('users')->orderByDesc('level')->orderBy('name')->get();

        return view('admin.organization.index', compact('departments', 'positions', 'tab'));
    }

    public function storeDepartment(Request $request, AuditService $audit)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:departments,name'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama unit wajib diisi.',
            'name.unique' => 'Nama unit sudah tersedia.',
            'code.required' => 'Kode unit wajib diisi.',
            'code.unique' => 'Kode unit sudah digunakan.',
        ]);

        $department = Department::create([
            ...$validated,
            'code' => strtoupper($validated['code']),
            'is_active' => true,
        ]);

        $audit->record($request->user(), 'created', 'organization', 'Menambahkan unit '.$department->name.'.', $department);

        return redirect()->route('admin.organization.index', ['tab' => 'departments'])->with('success', 'Unit organisasi berhasil ditambahkan.');
    }

    public function updateDepartment(Request $request, Department $department, AuditService $audit)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('departments', 'name')->ignore($department->id)],
            'code' => ['required', 'string', 'max:20', Rule::unique('departments', 'code')->ignore($department->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $department->update([
            ...$validated,
            'code' => strtoupper($validated['code']),
        ]);

        $audit->record($request->user(), 'updated', 'organization', 'Memperbarui unit '.$department->name.'.', $department);

        return redirect()->route('admin.organization.index', ['tab' => 'departments'])->with('success', 'Unit organisasi berhasil diperbarui.');
    }

    public function toggleDepartment(Request $request, Department $department, AuditService $audit)
    {
        if ($department->is_active && $department->users()->where('is_active', true)->exists()) {
            return back()->withErrors(['department' => 'Unit tidak dapat dinonaktifkan karena masih memiliki pengguna aktif.']);
        }

        $department->forceFill(['is_active' => ! $department->is_active])->save();
        $audit->record($request->user(), $department->is_active ? 'activated' : 'deactivated', 'organization', 'Mengubah status unit '.$department->name.'.', $department);

        return back()->with('success', 'Status unit berhasil diperbarui.');
    }

    public function storePosition(Request $request, AuditService $audit)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:positions,name'],
            'level' => ['required', 'integer', 'min:1', 'max:10'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama jabatan wajib diisi.',
            'name.unique' => 'Nama jabatan sudah tersedia.',
            'level.required' => 'Level jabatan wajib diisi.',
        ]);

        $position = Position::create([...$validated, 'is_active' => true]);

        $audit->record($request->user(), 'created', 'organization', 'Menambahkan jabatan '.$position->name.'.', $position);

        return redirect()->route('admin.organization.index', ['tab' => 'positions'])->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function updatePosition(Request $request, Position $position, AuditService $audit)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('positions', 'name')->ignore($position->id)],
            'level' => ['required', 'integer', 'min:1', 'max:10'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $position->update($validated);

        $audit->record($request->user(), 'updated', 'organization', 'Memperbarui jabatan '.$position->name.'.', $position);

        return redirect()->route('admin.organization.index', ['tab' => 'positions'])->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function togglePosition(Request $request, Position $position, AuditService $audit)
    {
        if ($position->is_active && $position->users()->where('is_active', true)->exists()) {
            return back()->withErrors(['position' => 'Jabatan tidak dapat dinonaktifkan karena masih digunakan pengguna aktif.']);
        }

        $position->forceFill(['is_active' => ! $position->is_active])->save();
        $audit->record($request->user(), $position->is_active ? 'activated' : 'deactivated', 'organization', 'Mengubah status jabatan '.$position->name.'.', $position);

        return back()->with('success', 'Status jabatan berhasil diperbarui.');
    }
}
