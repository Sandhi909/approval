@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Pengguna</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary shrink-0"><x-icon name="plus" /> Tambah Pengguna</a>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Total pengguna</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="users" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $stats['total'] }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Aktif</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-accent-50 text-accent-600"><x-icon name="check-circle" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $stats['active'] }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Tidak aktif</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><x-icon name="ban" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $stats['inactive'] }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Approver</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-azure-50 text-azure-600"><x-icon name="shield" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $stats['approvers'] }}</div>
        </div>
    </div>

    <form action="{{ route('admin.users.index') }}" method="GET" class="filter-panel mt-4">
        <div class="grid gap-3 md:grid-cols-[1.6fr_1fr_1fr_auto]">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau telepon" class="input pl-10">
            </div>
            <select name="role" class="select">
                <option value="">Semua role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected((string) request('role') === (string) $role->id)>{{ $role->name }}</option>
                @endforeach
            </select>
            <select name="status" class="select">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Tidak aktif</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1 md:flex-none">Terapkan</button>
                @if(request()->hasAny(['q', 'role', 'status']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-3"><x-icon name="refresh" /></a>
                @endif
            </div>
        </div>
    </form>

    <div
        class="card mt-5 overflow-hidden"
        x-data="{
            resetOpen: false,
            resetAction: '',
            resetName: '',
            openReset(action, name) {
                this.resetAction = action;
                this.resetName = name;
                this.resetOpen = true;
            }
        }"
    >
        <div class="card-header">
            <div>
                <h2 class="section-title">Daftar Pengguna</h2>
            </div>
            <span class="badge badge-neutral">{{ $users->total() }} akun</span>
            <span class="badge badge-brand">Akses berbasis peran</span>
        </div>

        @if($users->count())
            <div class="table-wrap hidden lg:block">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Role</th>
                            <th>Unit &amp; Jabatan</th>
                            <th>Status</th>
                            <th>Login terakhir</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <x-avatar :user="$user" size="sm" />
                                        <div class="min-w-0">
                                            <div class="text-[11.5px] font-bold text-slate-700">{{ $user->name }}</div>
                                            <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $user->isAdmin() ? 'badge-brand' : ($user->isApprover() ? 'badge-warning' : 'badge-neutral') }}">{{ $user->roleLabel() }}</span>
                                </td>
                                <td>
                                    <div class="text-[11px] font-semibold text-slate-600">{{ $user->department?->name ?? '—' }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $user->position?->name ?? '—' }}</div>
                                </td>
                                <td>
                                    <span class="status-badge {{ $user->is_active ? 'status-approved' : 'status-cancelled' }}">{{ $user->is_active ? 'Aktif' : 'Tidak aktif' }}</span>
                                </td>
                                <td>
                                    <div class="text-[10.5px] font-semibold text-slate-500">{{ $user->last_login_at?->translatedFormat('d M Y') ?? 'Belum pernah' }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $user->last_login_at?->format('H:i') }} WIB</div>
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="icon-btn" title="Ubah pengguna"><x-icon name="edit" /></a>
                                        <button type="button" class="icon-btn" title="Reset password" @click="openReset(@js(route('admin.users.reset-password', $user)), @js($user->name))"><x-icon name="key" /></button>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST" onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} pengguna ini?')">
                                                @csrf
                                                <button type="submit" class="icon-btn {{ $user->is_active ? 'text-rose-500 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }}" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    <x-icon :name="$user->is_active ? 'ban' : 'check-circle'" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach($users as $user)
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <x-avatar :user="$user" size="md" />
                                <div>
                                    <div class="text-[12px] font-bold text-slate-700">{{ $user->name }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $user->email }}</div>
                                </div>
                            </div>
                            <span class="status-badge {{ $user->is_active ? 'status-approved' : 'status-cancelled' }} !px-2 !text-[9px]">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-2 text-[10px] text-slate-500">
                            <span class="badge badge-neutral">{{ $user->roleLabel() }}</span>
                            <span>{{ $user->department?->name }}</span>
                            <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                            <span>{{ $user->position?->name }}</span>
                        </div>
                        <div class="mt-3 flex justify-end gap-1 border-t border-slate-100 pt-2.5">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary btn-xs"><x-icon name="edit" class="h-3 w-3" /> Ubah</a>
                            <button type="button" class="btn btn-secondary btn-xs" @click="openReset(@js(route('admin.users.reset-password', $user)), @js($user->name))"><x-icon name="key" class="h-3 w-3" /> Reset</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <x-pagination :paginator="$users" />
        @else
            <x-empty-state icon="users" title="Pengguna tidak ditemukan" description="Belum ada pengguna yang sesuai dengan filter Anda." />
        @endif

        <div x-cloak x-show="resetOpen" x-transition.opacity class="modal-overlay" @keydown.escape.window="resetOpen = false">
            <div x-show="resetOpen" x-transition class="modal-panel" @click.outside="resetOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><x-icon name="key" /></div>
                        <div>
                            <h3 class="text-[18px] font-bold tracking-[-0.03em] text-brand-900">Reset Password</h3>
                        </div>
                    </div>
                    <button type="button" class="icon-btn" @click="resetOpen = false"><x-icon name="x" /></button>
                </div>
                <form method="POST" :action="resetAction">
                    @csrf
                    <div class="modal-body space-y-4">
                        <p class="text-[11.5px] leading-relaxed text-slate-500">Password baru untuk <span class="font-bold text-slate-700" x-text="resetName"></span>. Pengguna akan menerima notifikasi bahwa password telah direset.</p>
                        <div class="field">
                            <label for="new_password" class="field-label">Password baru <span class="required">*</span></label>
                            <input id="new_password" type="password" name="password" minlength="8" required class="input">
                        </div>
                        <div class="field">
                            <label for="new_password_confirmation" class="field-label">Konfirmasi password <span class="required">*</span></label>
                            <input id="new_password_confirmation" type="password" name="password_confirmation" minlength="8" required class="input">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="resetOpen = false">Batal</button>
                        <button type="submit" class="btn btn-primary"><x-icon name="key" /> Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
