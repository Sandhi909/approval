@extends('layouts.app')

@section('title', 'Struktur Organisasi')

@section('content')
    @php
        $tab = $tab ?? 'departments';
        $activeDepartments = $departments->where('is_active', true)->count();
        $activePositions = $positions->where('is_active', true)->count();
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Struktur Organisasi</h1>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <x-stat-card label="Total unit" :value="$departments->count()" icon="building" tone="brand" />
        <x-stat-card label="Unit aktif" :value="$activeDepartments" icon="check-circle" tone="accent" />
        <x-stat-card label="Total jabatan" :value="$positions->count()" icon="briefcase" tone="azure" />
        <x-stat-card label="Jabatan aktif" :value="$activePositions" icon="check-circle" tone="accent" />
    </div>

    <div
        class="mt-6"
        x-data="{
            deptOpen: false,
            deptAction: '',
            deptName: '',
            deptCode: '',
            deptDescription: '',
            openDept(action, name, code, description) {
                this.deptAction = action;
                this.deptName = name;
                this.deptCode = code;
                this.deptDescription = description || '';
                this.deptOpen = true;
            },
            posOpen: false,
            posAction: '',
            posName: '',
            posLevel: 1,
            posDescription: '',
            openPos(action, name, level, description) {
                this.posAction = action;
                this.posName = name;
                this.posLevel = level;
                this.posDescription = description || '';
                this.posOpen = true;
            }
        }"
    >
        <div class="overflow-x-auto pb-1">
            <div class="inline-flex min-w-full gap-1 rounded-2xl border border-slate-200 bg-[#f3f5fa] p-1 sm:min-w-0">
                <a href="{{ route('admin.organization.index', ['tab' => 'departments']) }}" class="tab-pill shrink-0 {{ $tab !== 'positions' ? 'active' : '' }}">
                    <x-icon name="building" class="h-4 w-4" /> Unit Kerja
                    <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[9px] font-extrabold text-slate-500">{{ $departments->count() }}</span>
                </a>
                <a href="{{ route('admin.organization.index', ['tab' => 'positions']) }}" class="tab-pill shrink-0 {{ $tab === 'positions' ? 'active' : '' }}">
                    <x-icon name="briefcase" class="h-4 w-4" /> Jabatan
                    <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[9px] font-extrabold text-slate-500">{{ $positions->count() }}</span>
                </a>
            </div>
        </div>

        @if($tab !== 'positions')
            <div class="mt-5 grid gap-5 xl:grid-cols-[1.6fr_1fr]">
                <div class="card overflow-hidden">
                    <div class="card-header">
                        <div>
                            <h2 class="section-title">Unit Kerja</h2>
                        </div>
                        <span class="badge badge-brand">{{ $activeDepartments }} aktif</span>
                    </div>

                    @if($departments->count())
                        <div class="table-wrap hidden lg:block">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Unit</th>
                                        <th>Deskripsi</th>
                                        <th>Pengguna</th>
                                        <th>Status</th>
                                        <th class="text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($departments as $department)
                                        <tr>
                                            <td>
                                                <div class="flex items-center gap-2.5">
                                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-azure-600"><x-icon name="building" class="h-4 w-4" /></div>
                                                    <div>
                                                        <div class="text-[12px] font-bold text-slate-700">{{ $department->name }}</div>
                                                        <div class="mt-0.5 font-mono text-[9px] font-bold uppercase tracking-wide text-slate-400">{{ $department->code }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="max-w-[280px]"><div class="line-clamp-2 text-[11px] leading-relaxed text-slate-500">{{ $department->description ?: '—' }}</div></td>
                                            <td class="text-[11px] font-bold text-slate-700">{{ $department->users_count }}</td>
                                            <td><span class="status-badge {{ $department->is_active ? 'status-approved' : 'status-cancelled' }}">{{ $department->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                            <td>
                                                <div class="flex items-center justify-end gap-1">
                                                    <button type="button" class="icon-btn" title="Ubah unit" @click="openDept(@js(route('admin.organization.departments.update', $department)), @js($department->name), @js($department->code), @js($department->description))"><x-icon name="edit" /></button>
                                                    <form action="{{ route('admin.organization.departments.toggle', $department) }}" method="POST" onsubmit="return confirm('{{ $department->is_active ? 'Nonaktifkan' : 'Aktifkan' }} unit ini?')">
                                                        @csrf
                                                        <button type="submit" class="icon-btn {{ $department->is_active ? 'text-rose-500 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }}" title="{{ $department->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"><x-icon :name="$department->is_active ? 'ban' : 'check-circle'" /></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="divide-y divide-slate-100 lg:hidden">
                            @foreach($departments as $department)
                                <div class="px-4 py-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-2.5">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-azure-600"><x-icon name="building" class="h-4 w-4" /></div>
                                            <div class="min-w-0">
                                                <div class="text-[12px] font-bold text-slate-700">{{ $department->name }}</div>
                                                <div class="mt-0.5 font-mono text-[9px] font-bold text-slate-400">{{ $department->code }} · {{ $department->users_count }} pengguna</div>
                                            </div>
                                        </div>
                                        <span class="status-badge {{ $department->is_active ? 'status-approved' : 'status-cancelled' }} !px-2 !text-[9px]">{{ $department->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    <div class="mt-3 flex justify-end gap-1.5 border-t border-slate-100 pt-2.5">
                                        <button type="button" class="btn btn-secondary btn-xs" @click="openDept(@js(route('admin.organization.departments.update', $department)), @js($department->name), @js($department->code), @js($department->description))"><x-icon name="edit" class="h-3 w-3" /> Ubah</button>
                                        <form action="{{ route('admin.organization.departments.toggle', $department) }}" method="POST" onsubmit="return confirm('{{ $department->is_active ? 'Nonaktifkan' : 'Aktifkan' }} unit ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-xs">{{ $department->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state icon="building" title="Belum ada unit kerja" description="Tambahkan unit kerja pertama untuk mulai mengelompokkan pengguna." />
                    @endif
                </div>

                <div class="space-y-5">
                    <div class="card">
                        <div class="card-header">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="plus" class="h-4 w-4" /></div>
                                <div>
                                    <h2 class="section-title">Tambah Unit</h2>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('admin.organization.departments.store') }}" method="POST">
                            @csrf
                            <div class="card-body space-y-4">
                                <div class="field">
                                    <label for="dept_name" class="field-label">Nama unit <span class="required">*</span></label>
                                    <input id="dept_name" type="text" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="Contoh: Divisi Keuangan" class="input @error('name') input-error @enderror">
                                    @error('name')<div class="error-text">{{ $message }}</div>@enderror
                                </div>
                                <div class="field">
                                    <label for="dept_code" class="field-label">Kode unit <span class="required">*</span></label>
                                    <input id="dept_code" type="text" name="code" value="{{ old('code') }}" required maxlength="20" placeholder="Contoh: FIN" class="input uppercase @error('code') input-error @enderror">
                                    @error('code')<div class="error-text">{{ $message }}</div>@enderror
                                </div>
                                <div class="field">
                                    <label for="dept_description" class="field-label">Deskripsi</label>
                                    <textarea id="dept_description" name="description" rows="3" maxlength="255" placeholder="Tugas dan fungsi unit..." class="textarea @error('description') input-error @enderror">{{ old('description') }}</textarea>
                                    @error('description')<div class="error-text">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="card-footer justify-end">
                                <button type="submit" class="btn btn-primary"><x-icon name="plus" /> Tambah Unit</button>
                            </div>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-100/60 p-4">
                        <div class="flex items-start gap-2.5 text-[10px] leading-relaxed text-slate-500">
                            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                            <span>Unit dengan pengguna aktif tidak dapat dinonaktifkan.</span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="mt-5 grid gap-5 xl:grid-cols-[1.6fr_1fr]">
                <div class="card overflow-hidden">
                    <div class="card-header">
                        <div>
                            <h2 class="section-title">Jabatan</h2>
                        </div>
                        <span class="badge badge-brand">{{ $activePositions }} aktif</span>
                    </div>

                    @if($positions->count())
                        <div class="table-wrap hidden lg:block">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Jabatan</th>
                                        <th>Deskripsi</th>
                                        <th>Level</th>
                                        <th>Pengguna</th>
                                        <th>Status</th>
                                        <th class="text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($positions as $position)
                                        <tr>
                                            <td>
                                                <div class="flex items-center gap-2.5">
                                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><x-icon name="briefcase" class="h-4 w-4" /></div>
                                                    <div class="text-[12px] font-bold text-slate-700">{{ $position->name }}</div>
                                                </div>
                                            </td>
                                            <td class="max-w-[280px]"><div class="line-clamp-2 text-[11px] leading-relaxed text-slate-500">{{ $position->description ?: '—' }}</div></td>
                                            <td><span class="badge badge-neutral">Level {{ $position->level }}</span></td>
                                            <td class="text-[11px] font-bold text-slate-700">{{ $position->users_count }}</td>
                                            <td><span class="status-badge {{ $position->is_active ? 'status-approved' : 'status-cancelled' }}">{{ $position->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                            <td>
                                                <div class="flex items-center justify-end gap-1">
                                                    <button type="button" class="icon-btn" title="Ubah jabatan" @click="openPos(@js(route('admin.organization.positions.update', $position)), @js($position->name), {{ $position->level }}, @js($position->description))"><x-icon name="edit" /></button>
                                                    <form action="{{ route('admin.organization.positions.toggle', $position) }}" method="POST" onsubmit="return confirm('{{ $position->is_active ? 'Nonaktifkan' : 'Aktifkan' }} jabatan ini?')">
                                                        @csrf
                                                        <button type="submit" class="icon-btn {{ $position->is_active ? 'text-rose-500 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }}" title="{{ $position->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"><x-icon :name="$position->is_active ? 'ban' : 'check-circle'" /></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="divide-y divide-slate-100 lg:hidden">
                            @foreach($positions as $position)
                                <div class="px-4 py-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-2.5">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><x-icon name="briefcase" class="h-4 w-4" /></div>
                                            <div class="min-w-0">
                                                <div class="text-[12px] font-bold text-slate-700">{{ $position->name }}</div>
                                                <div class="mt-0.5 text-[9.5px] text-slate-400">Level {{ $position->level }} · {{ $position->users_count }} pengguna</div>
                                            </div>
                                        </div>
                                        <span class="status-badge {{ $position->is_active ? 'status-approved' : 'status-cancelled' }} !px-2 !text-[9px]">{{ $position->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    <div class="mt-3 flex justify-end gap-1.5 border-t border-slate-100 pt-2.5">
                                        <button type="button" class="btn btn-secondary btn-xs" @click="openPos(@js(route('admin.organization.positions.update', $position)), @js($position->name), {{ $position->level }}, @js($position->description))"><x-icon name="edit" class="h-3 w-3" /> Ubah</button>
                                        <form action="{{ route('admin.organization.positions.toggle', $position) }}" method="POST" onsubmit="return confirm('{{ $position->is_active ? 'Nonaktifkan' : 'Aktifkan' }} jabatan ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-xs">{{ $position->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state icon="briefcase" title="Belum ada jabatan" description="Tambahkan jabatan pertama untuk mulai menetapkan posisi pengguna." />
                    @endif
                </div>

                <div class="space-y-5">
                    <div class="card">
                        <div class="card-header">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="plus" class="h-4 w-4" /></div>
                                <div>
                                    <h2 class="section-title">Tambah Jabatan</h2>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('admin.organization.positions.store') }}" method="POST">
                            @csrf
                            <div class="card-body space-y-4">
                                <div class="field">
                                    <label for="pos_name" class="field-label">Nama jabatan <span class="required">*</span></label>
                                    <input id="pos_name" type="text" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="Contoh: Manajer Keuangan" class="input @error('name') input-error @enderror">
                                    @error('name')<div class="error-text">{{ $message }}</div>@enderror
                                </div>
                                <div class="field">
                                    <label for="pos_level" class="field-label">Level jabatan <span class="required">*</span></label>
                                    <input id="pos_level" type="number" name="level" value="{{ old('level', 1) }}" required min="1" max="10" class="input @error('level') input-error @enderror">
                                    <div class="help-text">Semakin tinggi angka, semakin tinggi posisi dalam hierarki.</div>
                                    @error('level')<div class="error-text">{{ $message }}</div>@enderror
                                </div>
                                <div class="field">
                                    <label for="pos_description" class="field-label">Deskripsi</label>
                                    <textarea id="pos_description" name="description" rows="3" maxlength="255" placeholder="Tanggung jawab jabatan..." class="textarea @error('description') input-error @enderror">{{ old('description') }}</textarea>
                                    @error('description')<div class="error-text">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="card-footer justify-end">
                                <button type="submit" class="btn btn-primary"><x-icon name="plus" /> Tambah Jabatan</button>
                            </div>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-100/60 p-4">
                        <div class="flex items-start gap-2.5 text-[10px] leading-relaxed text-slate-500">
                            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                            <span>Jabatan dengan pengguna aktif tidak dapat dinonaktifkan.</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div x-cloak x-show="deptOpen" x-transition.opacity class="modal-overlay" @keydown.escape.window="deptOpen = false">
            <div x-show="deptOpen" x-transition class="modal-panel" @click.outside="deptOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="building" /></div>
                        <div>
                            <h3 class="text-[18px] font-bold tracking-[-0.03em] text-brand-900">Ubah Unit Kerja</h3>
                        </div>
                    </div>
                    <button type="button" class="icon-btn" @click="deptOpen = false"><x-icon name="x" /></button>
                </div>
                <form method="POST" :action="deptAction">
                    @csrf
                    @method('PUT')
                    <div class="modal-body space-y-4">
                        <div class="field">
                            <label for="edit_dept_name" class="field-label">Nama unit <span class="required">*</span></label>
                            <input id="edit_dept_name" type="text" name="name" x-model="deptName" required maxlength="100" class="input">
                        </div>
                        <div class="field">
                            <label for="edit_dept_code" class="field-label">Kode unit <span class="required">*</span></label>
                            <input id="edit_dept_code" type="text" name="code" x-model="deptCode" required maxlength="20" class="input uppercase">
                        </div>
                        <div class="field">
                            <label for="edit_dept_description" class="field-label">Deskripsi</label>
                            <textarea id="edit_dept_description" name="description" rows="3" maxlength="255" x-model="deptDescription" class="textarea"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="deptOpen = false">Batal</button>
                        <button type="submit" class="btn btn-primary"><x-icon name="check" /> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-cloak x-show="posOpen" x-transition.opacity class="modal-overlay" @keydown.escape.window="posOpen = false">
            <div x-show="posOpen" x-transition class="modal-panel" @click.outside="posOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="briefcase" /></div>
                        <div>
                            <h3 class="text-[18px] font-bold tracking-[-0.03em] text-brand-900">Ubah Jabatan</h3>
                        </div>
                    </div>
                    <button type="button" class="icon-btn" @click="posOpen = false"><x-icon name="x" /></button>
                </div>
                <form method="POST" :action="posAction">
                    @csrf
                    @method('PUT')
                    <div class="modal-body space-y-4">
                        <div class="field">
                            <label for="edit_pos_name" class="field-label">Nama jabatan <span class="required">*</span></label>
                            <input id="edit_pos_name" type="text" name="name" x-model="posName" required maxlength="100" class="input">
                        </div>
                        <div class="field">
                            <label for="edit_pos_level" class="field-label">Level jabatan <span class="required">*</span></label>
                            <input id="edit_pos_level" type="number" name="level" x-model="posLevel" required min="1" max="10" class="input">
                        </div>
                        <div class="field">
                            <label for="edit_pos_description" class="field-label">Deskripsi</label>
                            <textarea id="edit_pos_description" name="description" rows="3" maxlength="255" x-model="posDescription" class="textarea"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="posOpen = false">Batal</button>
                        <button type="submit" class="btn btn-primary"><x-icon name="check" /> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
