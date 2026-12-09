@extends('layouts.app')

@section('title', isset($user) && $user ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
    @php
        $isEdit = isset($user) && $user !== null;
        $formAction = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
        $roleData = $roles->mapWithKeys(fn ($role) => [$role->id => ['name' => $role->name, 'description' => $role->description]]);
        $selectedRole = old('role_id', $user?->role_id);
    @endphp

    <div class="mb-6 flex items-start gap-3">
        <a href="{{ route('admin.users.index') }}" class="icon-btn mt-0.5 bg-white shadow-sm ring-1 ring-slate-200">
            <x-icon name="arrow-left" />
        </a>
        <div>
            <h1 class="page-title">{{ $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1>
        </div>
    </div>

    <form
        action="{{ $formAction }}"
        method="POST"
        x-data="{ role: '{{ $selectedRole }}', roles: {{ Js::from($roleData) }} }"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid gap-5 xl:grid-cols-[1.55fr_1fr]">
            <div class="space-y-5">
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="user" class="h-4 w-4" /></div>
                            <div>
                                <h2 class="section-title">Identitas Pengguna</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-4">
                        <div class="field">
                            <label for="name" class="field-label">Nama lengkap <span class="required">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user?->name) }}" required maxlength="120" placeholder="Nama lengkap sesuai identitas" class="input @error('name') input-error @enderror">
                            @error('name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="field">
                                <label for="email" class="field-label">Alamat email <span class="required">*</span></label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user?->email) }}" required maxlength="160" placeholder="nama@perusahaan.co.id" class="input @error('email') input-error @enderror">
                                @error('email')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label for="phone" class="field-label">Nomor telepon</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone', $user?->phone) }}" maxlength="30" placeholder="08xx xxxx xxxx" class="input @error('phone') input-error @enderror">
                                @error('phone')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="field">
                                <label for="department_id" class="field-label">Unit / bagian <span class="required">*</span></label>
                                <select id="department_id" name="department_id" required class="select @error('department_id') input-error @enderror">
                                    <option value="">Pilih unit</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" @selected((string) old('department_id', $user?->department_id) === (string) $department->id)>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label for="position_id" class="field-label">Jabatan <span class="required">*</span></label>
                                <select id="position_id" name="position_id" required class="select @error('position_id') input-error @enderror">
                                    <option value="">Pilih jabatan</option>
                                    @foreach($positions as $position)
                                        <option value="{{ $position->id }}" @selected((string) old('position_id', $user?->position_id) === (string) $position->id)>{{ $position->name }}</option>
                                    @endforeach
                                </select>
                                @error('position_id')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="shield" class="h-4 w-4" /></div>
                            <div>
                                <h2 class="section-title">Role &amp; Hak Akses</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-4">
                        <div class="field">
                            <label for="role_id" class="field-label">Role pengguna <span class="required">*</span></label>
                            <select id="role_id" name="role_id" x-model="role" required class="select @error('role_id') input-error @enderror">
                                <option value="">Pilih role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                            @error('role_id')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div x-show="role && roles[role]" x-cloak class="rounded-xl border border-brand-100 bg-brand-50/50 p-4">
                            <div class="flex items-start gap-2.5">
                                <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-azure-600" />
                                <div>
                                    <div class="text-[11.5px] font-bold text-brand-900" x-text="role && roles[role] ? roles[role].name : ''"></div>
                                    <div class="mt-1 text-[10.5px] leading-relaxed text-brand-900/60" x-text="role && roles[role] ? (roles[role].description || 'Role ini memiliki hak akses yang telah ditentukan oleh administrator.') : ''"></div>
                                </div>
                            </div>
                        </div>

                        @if($isEdit)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-3">
                                <div class="flex items-start gap-2.5 text-[10.5px] leading-relaxed text-slate-500">
                                    <x-icon name="lock" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                                    <span>Perubahan role berlaku langsung.</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                @unless($isEdit)
                    <div class="card">
                        <div class="card-header">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><x-icon name="key" class="h-4 w-4" /></div>
                                <div>
                                    <h2 class="section-title">Keamanan Akun</h2>
                                </div>
                            </div>
                        </div>
                        <div class="card-body space-y-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="field">
                                    <label for="password" class="field-label">Password awal <span class="required">*</span></label>
                                    <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="input @error('password') input-error @enderror">
                                    @error('password')<div class="error-text">{{ $message }}</div>@enderror
                                </div>
                                <div class="field">
                                    <label for="password_confirmation" class="field-label">Konfirmasi password <span class="required">*</span></label>
                                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="input">
                                </div>
                            </div>
                            <div class="help-text">Minimal 8 karakter.</div>
                        </div>
                    </div>
                @endunless
            </div>

            <div class="space-y-5">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Status Akun</h2>
                    </div>
                    <div class="card-body">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-slate-300 hover:bg-slate-50/50">
                            <input type="checkbox" name="is_active" value="1" class="checkbox mt-0.5" @checked(old('is_active', $user?->is_active ?? true))>
                            <div>
                                <div class="text-[12px] font-bold text-slate-700">Akun aktif</div>
                                <div class="mt-0.5 text-[10.5px] leading-relaxed text-slate-400">Nonaktifkan untuk menangguhkan akses tanpa menghapus akun.</div>
                            </div>
                        </label>

                        @if($isEdit)
                            <div class="mt-4 border-t border-slate-100 pt-4">
                                <div class="detail-list">
                                    <div class="detail-row !py-2.5">
                                        <div class="detail-label">Login terakhir</div>
                                        <div class="detail-value !text-[11px]">{{ $user->last_login_at?->translatedFormat('d M Y, H:i') ?? 'Belum pernah' }}</div>
                                    </div>
                                    <div class="detail-row !py-2.5">
                                        <div class="detail-label">Terdaftar</div>
                                        <div class="detail-value !text-[11px]">{{ $user->created_at?->translatedFormat('d M Y') }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="rounded-2xl border border-brand-100 bg-brand-50/50 p-4">
                    <div class="flex items-start gap-2.5">
                        <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-azure-600" />
                        <div class="text-[10.5px] leading-relaxed text-brand-900/70">
                            <span class="font-bold text-brand-900">Akses berbasis peran.</span> Setiap pengguna hanya dapat mengakses fitur sesuai role yang diberikan. Perubahan data pengguna tercatat dalam audit log.
                        </div>
                    </div>
                </div>

                @if($isEdit)
                    <div class="rounded-2xl border border-slate-200 bg-slate-100/60 p-4">
                        <div class="flex items-start gap-2.5 text-[10px] leading-relaxed text-slate-500">
                            <x-icon name="key" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                            <span>Untuk mereset password pengguna, gunakan tombol <span class="font-bold">Reset</span> pada daftar pengguna. Password tidak dapat diubah dari halaman ini.</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-5 flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-card sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost"><x-icon name="arrow-left" /> Batal</a>
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" /> {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pengguna' }}
            </button>
        </div>
    </form>
@endsection
