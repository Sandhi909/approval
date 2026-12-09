@extends('layouts.app')

@section('title', 'Template QR Code')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start mb-6">
        <div>
            <h1 class="page-title">Template QR Code</h1>
            <p class="page-description">Kelola template posisi QR Code pada formulir Bukti Uang Masuk/Keluar.</p>
        </div>
        <a href="{{ route('admin.qr-templates.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="h-4 w-4" /> Template Baru
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table w-full">
                <thead>
                    <tr class="border-b border-[#e7eaf2] bg-[#fafbfc]">
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Label</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Ukuran Form</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">QR Size</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e7eaf2]">
                    @forelse($templates as $template)
                        <tr class="hover:bg-[#fafbfc]">
                            <td class="px-4 py-3">
                                <code class="text-[12px] font-mono text-slate-700">{{ $template->name }}</code>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $template->label }}</td>
                            <td class="px-4 py-3 text-[12px] text-slate-600">
                                {{ $template->form_size['width'] ?? 210 }} × {{ $template->form_size['height'] ?? 105 }} mm
                            </td>
                            <td class="px-4 py-3 text-[12px] text-slate-600">
                                {{ $template->qr_size['width'] ?? 15 }} × {{ $template->qr_size['height'] ?? 15 }} mm
                            </td>
                            <td class="px-4 py-3">
                                @if($template->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-neutral">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.qr-templates.edit', $template) }}" class="btn btn-ghost btn-sm" title="Editor Visual">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('admin.qr-templates.preview', $template) }}" class="btn btn-ghost btn-sm" target="_blank" title="Preview">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                    @if(! $template->is_active)
                                        <form action="{{ route('admin.qr-templates.activate', $template) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-ghost btn-sm text-azure-600 hover:bg-azure-50" title="Set Aktif">
                                                <x-icon name="check-circle" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.qr-templates.destroy', $template) }}" method="POST" class="inline" onsubmit="return confirm('Hapus template ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50" title="Hapus">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada template. Buat template pertama.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $templates->links() }}
@endsection