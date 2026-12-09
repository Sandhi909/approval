@extends('layouts.app')

@section('title', 'Role & Hak Akses')

@section('content')
    @php
        $permissionGroups = collect(\App\Models\Role::PERMISSIONS)->groupBy('group');
        $firstRole = $roles->first();
        $activeRoleId = old('_role', $firstRole?->id);
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Role &amp; Hak Akses</h1>
        <span class="badge badge-brand shrink-0">{{ count(\App\Models\Role::PERMISSIONS) }} izin tersedia</span>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
        <x-stat-card label="Total role" :value="$roles->count()" icon="shield" tone="brand" />
        <x-stat-card label="Total pengguna" :value="$roles->sum('users_count')" icon="users" tone="azure" />
        <x-stat-card label="Grup izin" :value="$permissionGroups->count()" icon="key" tone="gold" />
    </div>

    <div class="mt-6 overflow-x-auto pb-1" x-data="{ activeRole: {{ $activeRoleId }} }">
        <div class="inline-flex min-w-full gap-1 rounded-2xl border border-slate-200 bg-[#f3f5fa] p-1 sm:min-w-0">
            @foreach($roles as $role)
                <button
                    type="button"
                    class="tab-pill shrink-0"
                    :class="activeRole == {{ $role->id }} ? 'active' : ''"
                    @click="activeRole = {{ $role->id }}"
                >
                    <x-icon :name="$role->slug === 'admin' ? 'shield' : ($role->slug === 'approver' ? 'check-circle' : 'user')" class="h-4 w-4" />
                    {{ $role->name }}
                    <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[9px] font-extrabold text-slate-500">{{ $role->users_count }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <div class="mt-5 space-y-5">
        @foreach($roles as $role)
            @php
                $isAdminRole = $role->slug === 'admin';
                $rolePermissions = $isAdminRole ? array_keys(\App\Models\Role::PERMISSIONS) : ($role->permissions ?? []);
            @endphp

            <div x-show="activeRole == {{ $role->id }}" x-cloak class="grid gap-5 xl:grid-cols-[1.6fr_1fr]">
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $isAdminRole ? 'bg-brand-800 text-white' : 'bg-brand-50 text-brand-700' }}">
                                <x-icon :name="$role->slug === 'admin' ? 'shield' : ($role->slug === 'approver' ? 'check-circle' : 'user')" class="h-[18px] w-[18px]" />
                            </div>
                            <div>
                                <h2 class="section-title">{{ $role->name }}</h2>
                                <p class="mt-0.5 text-[11.5px] leading-relaxed text-slate-500">{{ $role->description ?: 'Role sistem.' }}</p>
                            </div>
                        </div>
                        @if($isAdminRole)
                            <span class="badge badge-brand"><x-icon name="lock" class="h-3.5 w-3.5" /> Terkunci</span>
                        @else
                            <span class="badge badge-neutral">{{ count($rolePermissions) }} izin aktif</span>
                        @endif
                    </div>

                    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body space-y-6">
                            @if($isAdminRole)
                                <div class="notice notice-info">
                                    <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0" />
                                    <span>Hak akses Administrator penuh dan terkunci oleh sistem.</span>
                                </div>

                                <div class="field">
                                    <label class="field-label">Deskripsi role</label>
                                    <input type="text" value="{{ $role->description }}" class="input bg-slate-50 text-slate-500" disabled>
                                </div>
                            @else
                                <div class="field">
                                    <label for="description_{{ $role->id }}" class="field-label">Deskripsi role</label>
                                    <input id="description_{{ $role->id }}" type="text" name="description" value="{{ old('description', $role->description) }}" maxlength="255" class="input" placeholder="Jelaskan tanggung jawab role ini...">
                                </div>
                            @endif

                            @foreach($permissionGroups as $group => $permissions)
                                <div>
                                    <div class="mb-3 flex items-center gap-2">
                                        <div class="h-px flex-1 bg-slate-100"></div>
                                        <div class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400">{{ $group }}</div>
                                        <div class="h-px flex-1 bg-slate-100"></div>
                                    </div>
                                    <div class="grid gap-2 sm:grid-cols-2">
                                        @foreach($permissions as $permission => $meta)
                                            @php $checked = in_array($permission, $rolePermissions, true); @endphp
                                            <label class="role-check {{ $isAdminRole ? 'cursor-not-allowed opacity-70' : '' }}">
                                                <input
                                                    type="checkbox"
                                                    name="permissions[]"
                                                    value="{{ $permission }}"
                                                    class="checkbox mt-0.5"
                                                    @checked($checked)
                                                    @disabled($isAdminRole)
                                                >
                                                <div>
                                                    <div class="text-[11.5px] font-bold text-slate-700">{{ $meta['label'] }}</div>
                                                    <div class="mt-0.5 font-mono text-[9px] text-slate-400">{{ $permission }}</div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @unless($isAdminRole)
                            <div class="card-footer justify-end">
                                <button type="submit" class="btn btn-primary"><x-icon name="check" /> Simpan Hak Akses</button>
                            </div>
                        @endunless
                    </form>
                </div>

                <div class="space-y-5">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="section-title">Ringkasan Role</h2>
                        </div>
                        <div class="card-body">
                            <div class="detail-list">
                                <div class="detail-row !py-2.5">
                                    <div class="detail-label">Nama role</div>
                                    <div class="detail-value !text-[11.5px]">{{ $role->name }}</div>
                                </div>
                                <div class="detail-row !py-2.5">
                                    <div class="detail-label">Slug sistem</div>
                                    <div class="detail-value !text-[11px] font-mono">{{ $role->slug }}</div>
                                </div>
                                <div class="detail-row !py-2.5">
                                    <div class="detail-label">Pengguna</div>
                                    <div class="detail-value !text-[11.5px]">{{ $role->users_count }} akun</div>
                                </div>
                                <div class="detail-row !py-2.5">
                                    <div class="detail-label">Izin aktif</div>
                                    <div class="detail-value !text-[11.5px]">{{ count($rolePermissions) }} dari {{ count(\App\Models\Role::PERMISSIONS) }}</div>
                                </div>
                                <div class="detail-row !py-2.5">
                                    <div class="detail-label">Tipe</div>
                                    <div class="detail-value !text-[11.5px]">{{ $role->is_system ? 'Role sistem' : 'Role kustom' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-4">
                        <div class="flex items-start gap-2.5">
                            <x-icon name="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" />
                            <div class="text-[10.5px] leading-relaxed text-amber-900/80">
                                <span class="font-bold text-amber-900">Perhatikan perubahan izin.</span> Penambahan atau pengurangan hak akses berlaku segera setelah disimpan dan memengaruhi seluruh pengguna dengan role ini.
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-100/60 p-4">
                        <div class="flex items-start gap-2.5 text-[10px] leading-relaxed text-slate-500">
                            <x-icon name="activity" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                            <span>Setiap perubahan hak akses dicatat dalam audit log beserta daftar izin terbaru.</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
