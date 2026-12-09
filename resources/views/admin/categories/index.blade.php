@extends('layouts.app')

@section('title', 'Kategori Dokumen')

@section('content')
    @php
        $activeCount = $categories->where('is_active', true)->count();
        $totalRequests = $categories->sum('requests_count');
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Kategori Dokumen</h1>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
        <x-stat-card label="Total kategori" :value="$categories->count()" icon="tags" tone="brand" />
        <x-stat-card label="Aktif" :value="$activeCount" icon="check-circle" tone="accent" />
        <x-stat-card label="Total pengajuan" :value="number_format($totalRequests, 0, ',', '.')" icon="file-text" tone="azure" />
    </div>

    <div
        class="mt-6 grid gap-5 xl:grid-cols-[1.6fr_1fr]"
        x-data="{
            editOpen: false,
            editAction: '',
            editName: '',
            editDescription: '',
            editSort: 0,
            openEdit(action, name, description, sort) {
                this.editAction = action;
                this.editName = name;
                this.editDescription = description || '';
                this.editSort = sort || 0;
                this.editOpen = true;
            }
        }"
    >
        <div class="card overflow-hidden">
            <div class="card-header">
                <div>
                    <h2 class="section-title">Daftar Kategori</h2>
                </div>
                <span class="badge badge-brand">Master data</span>
            </div>

            @if($categories->count())
                <div class="table-wrap hidden lg:block">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Urutan</th>
                                <th>Pengajuan</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-2.5">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-azure-600">
                                                <x-icon name="tags" class="h-4 w-4" />
                                            </div>
                                            <div>
                                                <div class="text-[12px] font-bold text-slate-700">{{ $category->name }}</div>
                                                <div class="mt-0.5 font-mono text-[9px] text-slate-400">{{ $category->slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="max-w-[260px]">
                                        <div class="line-clamp-2 text-[11px] leading-relaxed text-slate-500">{{ $category->description ?: '—' }}</div>
                                    </td>
                                    <td class="text-[11px] font-semibold text-slate-500">{{ $category->sort_order }}</td>
                                    <td class="text-[11px] font-bold text-slate-700">{{ number_format($category->requests_count, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="status-badge {{ $category->is_active ? 'status-approved' : 'status-cancelled' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1">
                                            <button type="button" class="icon-btn" title="Ubah kategori" @click="openEdit(@js(route('admin.categories.update', $category)), @js($category->name), @js($category->description), {{ $category->sort_order }})"><x-icon name="edit" /></button>
                                            <form action="{{ route('admin.categories.toggle', $category) }}" method="POST" onsubmit="return confirm('{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }} kategori ini?')">
                                                @csrf
                                                <button type="submit" class="icon-btn {{ $category->is_active ? 'text-rose-500 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }}" title="{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    <x-icon :name="$category->is_active ? 'ban' : 'check-circle'" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="divide-y divide-slate-100 lg:hidden">
                    @foreach($categories as $category)
                        <div class="px-4 py-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-azure-600"><x-icon name="tags" class="h-4 w-4" /></div>
                                    <div class="min-w-0">
                                        <div class="text-[12px] font-bold text-slate-700">{{ $category->name }}</div>
                                        <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $category->requests_count }} pengajuan · urutan {{ $category->sort_order }}</div>
                                    </div>
                                </div>
                                <span class="status-badge {{ $category->is_active ? 'status-approved' : 'status-cancelled' }} !px-2 !text-[9px]">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            @if($category->description)
                                <div class="mt-2 text-[10.5px] leading-relaxed text-slate-500">{{ $category->description }}</div>
                            @endif
                            <div class="mt-3 flex justify-end gap-1.5 border-t border-slate-100 pt-2.5">
                                <button type="button" class="btn btn-secondary btn-xs" @click="openEdit(@js(route('admin.categories.update', $category)), @js($category->name), @js($category->description), {{ $category->sort_order }})"><x-icon name="edit" class="h-3 w-3" /> Ubah</button>
                                <form action="{{ route('admin.categories.toggle', $category) }}" method="POST" onsubmit="return confirm('{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }} kategori ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-xs">{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="tags" title="Belum ada kategori" description="Tambahkan kategori pertama untuk mulai mengelompokkan pengajuan dokumen." />
            @endif
        </div>

        <div class="space-y-5">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="plus" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Tambah Kategori</h2>
                        </div>
                    </div>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="card-body space-y-4">
                        <div class="field">
                            <label for="name" class="field-label">Nama kategori <span class="required">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="80" placeholder="Contoh: Pengadaan Barang" class="input @error('name') input-error @enderror">
                            @error('name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="field">
                            <label for="description" class="field-label">Deskripsi</label>
                            <textarea id="description" name="description" rows="3" maxlength="255" placeholder="Penjelasan singkat penggunaan kategori..." class="textarea @error('description') input-error @enderror">{{ old('description') }}</textarea>
                            @error('description')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="field">
                            <label for="sort_order" class="field-label">Urutan tampil</label>
                            <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="999" class="input @error('sort_order') input-error @enderror">
                            <div class="help-text">Angka lebih kecil ditampilkan lebih dahulu.</div>
                            @error('sort_order')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="card-footer justify-end">
                        <button type="submit" class="btn btn-primary"><x-icon name="plus" /> Tambah Kategori</button>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-100/60 p-4">
                <div class="flex items-start gap-2.5 text-[10px] leading-relaxed text-slate-500">
                    <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                    <span>Kategori nonaktif tidak muncul pada pengajuan baru.</span>
                </div>
            </div>
        </div>

        <div x-cloak x-show="editOpen" x-transition.opacity class="modal-overlay" @keydown.escape.window="editOpen = false">
            <div x-show="editOpen" x-transition class="modal-panel" @click.outside="editOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="edit" /></div>
                        <div>
                            <h3 class="text-[18px] font-bold tracking-[-0.03em] text-brand-900">Ubah Kategori</h3>
                        </div>
                    </div>
                    <button type="button" class="icon-btn" @click="editOpen = false"><x-icon name="x" /></button>
                </div>
                <form method="POST" :action="editAction">
                    @csrf
                    @method('PUT')
                    <div class="modal-body space-y-4">
                        <div class="field">
                            <label for="edit_name" class="field-label">Nama kategori <span class="required">*</span></label>
                            <input id="edit_name" type="text" name="name" x-model="editName" required maxlength="80" class="input">
                        </div>
                        <div class="field">
                            <label for="edit_description" class="field-label">Deskripsi</label>
                            <textarea id="edit_description" name="description" rows="3" maxlength="255" x-model="editDescription" class="textarea"></textarea>
                        </div>
                        <div class="field">
                            <label for="edit_sort_order" class="field-label">Urutan tampil</label>
                            <input id="edit_sort_order" type="number" name="sort_order" x-model="editSort" min="0" max="999" class="input">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="editOpen = false">Batal</button>
                        <button type="submit" class="btn btn-primary"><x-icon name="check" /> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
