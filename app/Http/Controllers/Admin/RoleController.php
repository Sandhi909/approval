<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->orderBy('id')->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function update(Request $request, Role $role, AuditService $audit)
    {
        if ($role->slug === 'admin') {
            return back()->withErrors(['role' => 'Hak akses Administrator dikunci dan tidak dapat diubah.']);
        }

        $validated = $request->validate([
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [Rule::in(array_keys(Role::PERMISSIONS))],
        ]);

        $permissions = array_values(array_unique($validated['permissions'] ?? []));

        $role->update([
            'description' => $validated['description'] ?? $role->description,
            'permissions' => $permissions,
        ]);

        $audit->record(
            $request->user(),
            'updated',
            'roles',
            'Memperbarui hak akses role '.$role->name.'.',
            $role,
            ['permissions' => $permissions]
        );

        return back()->with('success', 'Hak akses role '.$role->name.' berhasil diperbarui.');
    }
}
