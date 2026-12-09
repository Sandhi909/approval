@extends('layouts.app')

@section('title', 'Profil Printer')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start mb-6">
        <div>
            <h1 class="page-title">Profil Printer & Kalibrasi</h1>
            <p class="page-description">Kelola profil printer untuk pencetakan QR Code presisi. Setiap profil menyimpan offset, skala, dan posisi formulir di A4.</p>
        </div>
        <a href="{{ route('admin.printer-profiles.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="h-4 w-4" /> Profil Baru
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table w-full">
                <thead>
                    <tr class="border-b border-[#e7eaf2] bg-[#fafbfc]">
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Label</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Metode</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kertas</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Offset (mm)</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Skala</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e7eaf2]">
                    @forelse($profiles as $profile)
                        <tr class="hover:bg-[#fafbfc]">
                            <td class="px-4 py-3">
                                <code class="text-[12px] font-mono text-slate-700">{{ $profile->name }}</code>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $profile->label }}</td>
                            <td class="px-4 py-3">
                                <span class="badge {{ $profile->print_method === 'direct' ? 'badge-brand' : 'badge-neutral' }}">
                                    {{ $profile->print_method === 'direct' ? 'Custom Size' : 'A4 Overlay' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $profile->paper_size }}</td>
                            <td class="px-4 py-3 text-[12px] font-mono text-slate-600">
                                X: {{ $profile->getOffsetX() }}, Y: {{ $profile->getOffsetY() }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $profile->scale * 100 }}%</td>
                            <td class="px-4 py-3">
                                @if($profile->is_default)
                                    <span class="badge badge-success">Default</span>
                                @else
                                    <span class="badge badge-neutral">Cadangan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.printer-profiles.edit', $profile) }}" class="btn btn-ghost btn-sm" title="Edit">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('admin.printer-profiles.test-print', $profile) }}" class="btn btn-ghost btn-sm" title="Test Print">
                                        <x-icon name="printer" class="h-4 w-4" />
                                    </a>
                                    @if(! $profile->is_default)
                                        <form action="{{ route('admin.printer-profiles.set-default', $profile) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-ghost btn-sm text-azure-600 hover:bg-azure-50" title="Set Default">
                                                <x-icon name="star" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.printer-profiles.destroy', $profile) }}" method="POST" class="inline" onsubmit="return confirm('Hapus profil ini?')">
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
                            <td colspan="8" class="px-4 py-8 text-center text-slate-400">Belum ada profil printer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $profiles->links() }}
@endsection