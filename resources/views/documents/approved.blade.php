@extends('layouts.app')

@section('title', 'Dokumen Disetujui')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Dokumen Disetujui</h1>
        <a href="{{ route('requests.index', ['status' => 'approved']) }}" class="btn btn-secondary shrink-0"><x-icon name="list" /> Semua Pengajuan</a>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <x-stat-card label="Total disetujui" :value="$stats['total']" icon="file-check" tone="brand" />
        <x-stat-card label="Aktif" :value="$stats['active']" icon="check-circle" tone="accent" />
        <x-stat-card label="Dicabut" :value="$stats['revoked']" icon="shield-off" tone="rose" />
        <x-stat-card label="Nilai aktif" :value="format_rupiah($stats['amount'])" icon="wallet" tone="gold" />
    </div>

    <form action="{{ route('documents.approved') }}" method="GET" class="filter-panel mt-4">
        <div class="grid gap-3 md:grid-cols-[1.6fr_1fr_1fr_1fr_auto]">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari dokumen atau pemohon" class="input pl-10">
            </div>
            <select name="category" class="select">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="input" aria-label="Disetujui dari">
            <input type="date" name="to" value="{{ request('to') }}" class="input" aria-label="Disetujui sampai">
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1 md:flex-none">Terapkan</button>
                @if(request()->hasAny(['q', 'category', 'from', 'to']))
                    <a href="{{ route('documents.approved') }}" class="btn btn-secondary px-3"><x-icon name="refresh" /></a>
                @endif
            </div>
        </div>
    </form>

    <div class="card mt-5 overflow-hidden">
        <div class="card-header">
            <h2 class="section-title">Arsip Persetujuan</h2>
            <span class="badge badge-neutral">{{ $requests->total() }} dokumen</span>
        </div>

        @if($requests->count())
            <div class="table-wrap hidden lg:block">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Dokumen</th>
                            <th>Pemohon</th>
                            <th>Disetujui oleh</th>
                            <th>Nominal</th>
                            <th>Tanggal disetujui</th>
                            <th>Status</th>
                            <th class="text-right">QR Code</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $item)
                            <tr class="{{ $item->isRevoked() ? 'bg-rose-50/20' : '' }}">
                                <td class="max-w-[300px]">
                                    <div class="flex items-start gap-3">
                                        <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $item->isRevoked() ? 'bg-rose-50 text-rose-500' : 'bg-emerald-50 text-emerald-600' }}">
                                            <x-icon name="{{ $item->isRevoked() ? 'shield-off' : 'file-check' }}" class="h-4 w-4" />
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('requests.show', $item) }}" class="table-title line-clamp-2">{{ $item->title }}</a>
                                            <div class="table-meta">{{ $item->request_number }} · {{ $item->category?->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-[11.5px] font-bold text-slate-700">{{ $item->requester?->name }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $item->requester?->department?->name }}</div>
                                </td>
                                <td>
                                    <div class="text-[11.5px] font-semibold text-slate-600">{{ $item->approver?->name }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $item->approver?->position?->name }}</div>
                                </td>
                                <td class="whitespace-nowrap font-bold text-slate-700">{{ $item->amount !== null ? format_rupiah($item->amount) : '—' }}</td>
                                <td class="whitespace-nowrap">
                                    <div class="text-[11px] font-semibold text-slate-600">{{ $item->approved_at?->translatedFormat('d M Y') }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $item->approved_at?->format('H:i') }} WIB</div>
                                </td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        @if($item->qrVerification)
                                            <a href="{{ route('verification.show', $item->qrVerification->token) }}" target="_blank" rel="noopener" class="icon-btn" title="Buka verifikasi QR">
                                                <img src="{{ route('verification.qr', ['token' => $item->qrVerification->token, 'v' => filemtime(app_path('Services/QrCodeService.php'))]) }}" alt="QR" class="h-7 w-7 rounded bg-white object-contain">
                                            </a>
                                            <a href="{{ route('verification.qr.download', ['token' => $item->qrVerification->token, 'format' => 'png']) }}" class="icon-btn" title="Unduh QR PNG"><x-icon name="download" /></a>
                                            <a href="{{ route('verification.qr.download', ['token' => $item->qrVerification->token, 'format' => 'jpg']) }}" class="icon-btn text-[9px] font-bold" title="Unduh QR JPG">JPG</a>
                                            @if($item->isApproved())
                                                <a href="{{ route('requests.print-qr', $item) }}" class="icon-btn" title="Print ke Keluar/Masuk"><x-icon name="printer" /></a>
                                            @endif
                                        @else
                                            <span class="text-[10px] text-slate-400">—</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach($requests as $item)
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-start gap-2.5">
                                <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $item->isRevoked() ? 'bg-rose-50 text-rose-500' : 'bg-emerald-50 text-emerald-600' }}">
                                    <x-icon name="{{ $item->isRevoked() ? 'shield-off' : 'file-check' }}" class="h-4 w-4" />
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('requests.show', $item) }}" class="text-[12px] font-bold leading-snug text-brand-900">{{ $item->title }}</a>
                                    <div class="mt-1 text-[9.5px] text-slate-400">{{ $item->request_number }}</div>
                                </div>
                            </div>
                            <x-status-badge :status="$item->status" class="shrink-0 !px-2 !text-[9px]">{{ $item->status()->shortLabel() }}</x-status-badge>
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-2 rounded-lg bg-slate-50 p-2.5 text-[10px]">
                            <div><span class="text-slate-400">Pemohon</span><div class="mt-0.5 font-semibold text-slate-600">{{ $item->requester?->name }}</div></div>
                            <div><span class="text-slate-400">Disetujui</span><div class="mt-0.5 font-semibold text-slate-600">{{ $item->approved_at?->translatedFormat('d M Y') }}</div></div>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-700">{{ $item->amount !== null ? format_rupiah($item->amount) : 'Tanpa nominal' }}</span>
                            <div class="flex gap-1.5">
                                @if($item->qrVerification)
                                    <a href="{{ route('verification.qr.download', ['token' => $item->qrVerification->token, 'format' => 'png']) }}" class="btn btn-secondary btn-xs"><x-icon name="download" class="h-3 w-3" /> QR</a>
                                @endif
                                @if($item->isApproved())
                                    <a href="{{ route('requests.print-qr', $item) }}" class="btn btn-soft btn-xs"><x-icon name="printer" class="h-3 w-3" /> Print ke Keluar/Masuk</a>
                                @endif
                                <a href="{{ route('requests.show', $item) }}" class="btn btn-primary btn-xs">Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <x-pagination :paginator="$requests" />
        @else
            <x-empty-state icon="folder-check" title="Belum ada dokumen disetujui" description="Dokumen yang telah disetujui akan muncul di arsip ini." />
        @endif
    </div>
@endsection
