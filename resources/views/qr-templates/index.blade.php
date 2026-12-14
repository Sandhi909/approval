@extends('layouts.app')

@section('title', 'Template QR Code')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <h1 class="page-title">Template QR Code</h1>
            <p class="page-description">Kelola template posisi QR Code pada formulir Bukti Uang Masuk/Keluar.</p>
        </div>
        <a href="{{ route('admin.qr-templates.create') }}" class="btn btn-primary w-full sm:w-auto">
            <x-icon name="plus" class="h-4 w-4" /> Template Baru
        </a>
    </div>

    <div class="card overflow-hidden">
        @if($templates->count())
            <div class="table-wrap hidden lg:block">
                <table class="data-table min-w-[720px]">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Label</th>
                            <th>Ukuran Form</th>
                            <th>QR Size</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($templates as $template)
                            <tr>
                                <td><code class="font-mono text-[12px] text-slate-700">{{ $template->name }}</code></td>
                                <td class="text-slate-700">{{ $template->label }}</td>
                                <td class="text-[12px] text-slate-600">{{ $template->form_size['width'] ?? 210 }} × {{ $template->form_size['height'] ?? 105 }} mm</td>
                                <td class="text-[12px] text-slate-600">{{ $template->qr_size['width'] ?? 15 }} × {{ $template->qr_size['height'] ?? 15 }} mm</td>
                                <td>
                                    @if($template->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-neutral">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.qr-templates.edit', $template) }}" class="icon-btn" title="Editor Visual">
                                            <x-icon name="pencil" />
                                        </a>
                                        <a href="{{ route('admin.qr-templates.preview', $template) }}" class="icon-btn" target="_blank" title="Preview">
                                            <x-icon name="eye" />
                                        </a>
                                        @if(! $template->is_active)
                                            <form action="{{ route('admin.qr-templates.activate', $template) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="icon-btn text-azure-600 hover:bg-azure-50" title="Set Aktif">
                                                    <x-icon name="check-circle" />
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.qr-templates.destroy', $template) }}" method="POST" onsubmit="return confirm('Hapus template ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn text-red-600 hover:bg-red-50" title="Hapus">
                                                <x-icon name="trash" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach($templates as $template)
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="truncate text-[13px] font-bold text-brand-900">{{ $template->label }}</div>
                                <code class="mt-0.5 block truncate font-mono text-[10px] text-slate-400">{{ $template->name }}</code>
                            </div>
                            @if($template->is_active)
                                <span class="badge badge-success shrink-0">Aktif</span>
                            @else
                                <span class="badge badge-neutral shrink-0">Tidak aktif</span>
                            @endif
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2 text-[10px] text-slate-500">
                            <span>Form {{ $template->form_size['width'] ?? 210 }} × {{ $template->form_size['height'] ?? 105 }} mm</span>
                            <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                            <span>QR {{ $template->qr_size['width'] ?? 15 }} × {{ $template->qr_size['height'] ?? 15 }} mm</span>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
                            <a href="{{ route('admin.qr-templates.edit', $template) }}" class="btn btn-secondary btn-xs"><x-icon name="pencil" class="h-3 w-3" /> Editor</a>
                            <a href="{{ route('admin.qr-templates.preview', $template) }}" target="_blank" class="btn btn-secondary btn-xs"><x-icon name="eye" class="h-3 w-3" /> Preview</a>
                            @if(! $template->is_active)
                                <form action="{{ route('admin.qr-templates.activate', $template) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-xs text-azure-700"><x-icon name="check-circle" class="h-3 w-3" /> Aktifkan</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.qr-templates.destroy', $template) }}" method="POST" class="ml-auto" onsubmit="return confirm('Hapus template ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-xs text-red-600"><x-icon name="trash" class="h-3 w-3" /> Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="qr-code" title="Belum ada template" description="Buat template pertama untuk mengatur posisi QR pada formulir." :action-label="'Template Baru'" :action-url="route('admin.qr-templates.create')" />
        @endif
    </div>

    @if($templates->hasPages())
        <div class="pagination-wrap mt-4">{{ $templates->links() }}</div>
    @endif
@endsection
