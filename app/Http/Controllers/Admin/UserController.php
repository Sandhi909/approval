<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'department', 'position'])
            ->when($request->string('q')->toString(), function ($q, $term) {
                $q->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('role'), fn ($q) => $q->where('role_id', $request->integer('role')))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->string('status') === 'active'));

        $users = $query->orderBy('name')->paginate(10)->withQueryString();
        $roles = Role::orderBy('name')->get();

        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'approvers' => User::whereHas('role', fn ($q) => $q->where('slug', 'approver'))->count(),
        ];

        return view('admin.users.index', compact('users', 'roles', 'stats'));
    }

    public function create()
    {
        return view('admin.users.form', [
            'user' => null,
            'roles' => Role::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'positions' => Position::orderByDesc('level')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, AuditService $audit)
    {
        $validated = $this->validateUser($request);
        $validated['password'] = $request->input('password');
        $validated['is_active'] = $request->boolean('is_active', true);

        $user = User::create($validated);

        $audit->record($request->user(), 'created', 'users', 'Menambahkan pengguna baru '.$user->name.'.', $user);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => Role::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'positions' => Position::orderByDesc('level')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user, AuditService $audit)
    {
        $validated = $this->validateUser($request, $user);
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($user->isAdmin() && (! $this->roleIsAdmin($validated['role_id']) || ! $validated['is_active'])) {
            $this->guardLastAdmin($user);
        }

        if ($user->id === $request->user()->id && ! $validated['is_active']) {
            throw ValidationException::withMessages(['is_active' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        $user->update($validated);
        $audit->record($request->user(), 'updated', 'users', 'Memperbarui data pengguna '.$user->name.'.', $user);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggle(Request $request, User $user, AuditService $audit, NotificationService $notifications)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        if ($user->is_active && $user->isAdmin()) {
            $this->guardLastAdmin($user);
        }

        $user->forceFill(['is_active' => ! $user->is_active])->save();

        $audit->record(
            $request->user(),
            $user->is_active ? 'activated' : 'deactivated',
            'users',
            ($user->is_active ? 'Mengaktifkan' : 'Menonaktifkan').' akun '.$user->name.'.',
            $user
        );

        if ($user->is_active) {
            $notifications->notify(
                $user,
                'account_activated',
                'Akun Anda telah diaktifkan',
                'Akun SIAP Anda telah diaktifkan kembali. Anda sekarang dapat masuk ke sistem.',
            );
        }

        return back()->with('success', 'Status pengguna berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user, AuditService $audit, NotificationService $notifications)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user->forceFill(['password' => $validated['password']])->save();

        $audit->record($request->user(), 'password_reset', 'users', 'Mereset password pengguna '.$user->name.'.', $user);

        $notifications->notify(
            $user,
            'password_reset',
            'Password akun direset',
            'Password akun Anda telah direset oleh administrator. Hubungi administrator jika Anda tidak mengetahui password baru.',
        );

        return back()->with('success', 'Password pengguna berhasil direset.');
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users')->ignore($user?->id)],
            'role_id' => ['required', 'exists:roles,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'position_id' => ['required', 'exists:positions,id'],
            'phone' => ['nullable', 'string', 'max:30'],
        ];

        if (! $user) {
            $rules['password'] = ['required', 'confirmed', 'min:8'];
        }

        return $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
            'role_id.required' => 'Role pengguna wajib dipilih.',
            'department_id.required' => 'Unit atau bagian wajib dipilih.',
            'position_id.required' => 'Jabatan wajib dipilih.',
            'password.required' => 'Password awal wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);
    }

    private function roleIsAdmin(int $roleId): bool
    {
        return Role::whereKey($roleId)->where('slug', 'admin')->exists();
    }

    private function guardLastAdmin(User $target): void
    {
        $otherAdmins = User::where('is_active', true)
            ->whereKeyNot($target->id)
            ->whereHas('role', fn ($q) => $q->where('slug', 'admin'))
            ->count();

        if ($otherAdmins === 0) {
            throw ValidationException::withMessages([
                'role_id' => 'Sistem harus memiliki minimal satu administrator aktif.',
            ]);
        }
    }
}
