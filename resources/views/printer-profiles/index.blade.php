@extends('layouts.app')

@section('title', 'Profil Printer')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <h1 class="page-title">Profil Printer & Kalibrasi</h1>
            <p class="page-description">Kelola profil printer untuk pencetakan QR Code presisi. Setiap profil menyimpan offset, skala, dan posisi formulir di A4.</p>
        </div>
        <a href="{{ route('admin.printer-profiles.create') }}" class="btn btn-primary w-full sm:w-auto">
            <x-icon name="plus" class="h-4 w-4" /> Profil Baru
        </a>
    </div>

    <div class="card overflow-hidden">
        @if($profiles->count())
            <div class="table-wrap hidden lg:block">
                <table class="data-table min-w-[880px]">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Label</th>
                            <th>Metode</th>
                            <th>Kertas</th>
                            <th>Offset (mm)</th>
                            <th>Skala</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($profiles as $profile)
                            <tr>
                                <td><code class="font-mono text-[12px] text-slate-700">{{ $profile->name }}</code></td>
                                <td class="text-slate-700">{{ $profile->label }}</td>
                                <td>
                                    <span class="badge {{ $profile->print_method === 'direct' ? 'badge-brand' : 'badge-neutral' }}">
                                        {{ $profile->print_method === 'direct' ? 'Custom Size' : 'A4 Overlay' }}
                                    </span>
                                </td>
                                <td class="text-slate-600">{{ $profile->paper_size }}</td>
                                <td class="font-mono text-[12px] text-slate-600">X: {{ $profile->getOffsetX() }}, Y: {{ $profile->getOffsetY() }}</td>
                                <td class="text-slate-600">{{ $profile->scale * 100 }}%</td>
                                <td>
                                    @if($profile->is_default)
                                        <span class="badge badge-success">Default</span>
                                    @else
                                        <span class="badge badge-neutral">Cadangan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.printer-profiles.edit', $profile) }}" class="icon-btn" title="Edit">
                                            <x-icon name="pencil" />
                                        </a>
                                        <a href="{{ route('admin.printer-profiles.test-print', $profile) }}" class="icon-btn" title="Test Print">
                                            <x-icon name="printer" />
                                        </a>
                                        @if(! $profile->is_default)
                                            <form action="{{ route('admin.printer-profiles.set-default', $profile) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="icon-btn text-azure-600 hover:bg-azure-50" title="Set Default">
                                                    <x-icon name="star" />
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.printer-profiles.destroy', $profile) }}" method="POST" onsubmit="return confirm('Hapus profil ini?')">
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
                @foreach($profiles as $profile)
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="truncate text-[13px] font-bold text-brand-900">{{ $profile->label }}</div>
                                <code class="mt-0.5 block truncate font-mono text-[10px] text-slate-400">{{ $profile->name }}</code>
                            </div>
                            @if($profile->is_default)
                                <span class="badge badge-success shrink-0">Default</span>
                            @else
                                <span class="badge badge-neutral shrink-0">Cadangan</span>
                            @endif
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2 text-[10px] text-slate-500">
                            <span class="badge badge-neutral">{{ $profile->print_method === 'direct' ? 'Custom Size' : 'A4 Overlay' }}</span>
                            <span>{{ $profile->paper_size }}</span>
                            <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                            <span>Offset X {{ $profile->getOffsetX() }} / Y {{ $profile->getOffsetY() }} mm</span>
                            <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                            <span>Skala {{ $profile->scale * 100 }}%</span>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
                            <a href="{{ route('admin.printer-profiles.edit', $profile) }}" class="btn btn-secondary btn-xs"><x-icon name="pencil" class="h-3 w-3" /> Edit</a>
                            <a href="{{ route('admin.printer-profiles.test-print', $profile) }}" class="btn btn-secondary btn-xs"><x-icon name="printer" class="h-3 w-3" /> Test</a>
                            @if(! $profile->is_default)
                                <form action="{{ route('admin.printer-profiles.set-default', $profile) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-xs text-azure-700"><x-icon name="star" class="h-3 w-3" /> Default</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.printer-profiles.destroy', $profile) }}" method="POST" class="ml-auto" onsubmit="return confirm('Hapus profil ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-xs text-red-600"><x-icon name="trash" class="h-3 w-3" /> Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="printer" title="Belum ada profil printer" description="Buat profil pertama untuk mengatur offset dan ukuran cetak QR." :action-label="'Profil Baru'" :action-url="route('admin.printer-profiles.create')" />
        @endif
    </div>

    @if($profiles->hasPages())
        <div class="pagination-wrap mt-4">{{ $profiles->links() }}</div>
    @endif
@endsection
