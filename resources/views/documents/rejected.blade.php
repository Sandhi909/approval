@extends('layouts.app')

@section('title', 'Dokumen Ditolak')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Dokumen Ditolak</h1>
        <a href="{{ route('requests.index', ['status' => 'rejected']) }}" class="btn btn-secondary shrink-0"><x-icon name="list" /> Semua Pengajuan</a>
    </div>

    <div class="notice notice-warning mt-4">
        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
        <span>Dokumen ditolak tidak memiliki QR Code. Pemohon dapat mengajukan ulang setelah diperbaiki.</span>
    </div>

    <form action="{{ route('documents.rejected') }}" method="GET" class="filter-panel mt-4">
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
            <input type="date" name="from" value="{{ request('from') }}" class="input" aria-label="Ditolak dari">
            <input type="date" name="to" value="{{ request('to') }}" class="input" aria-label="Ditolak sampai">
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1 md:flex-none">Terapkan</button>
                @if(request()->hasAny(['q', 'category', 'from', 'to']))
                    <a href="{{ route('documents.rejected') }}" class="btn btn-secondary px-3"><x-icon name="refresh" /></a>
                @endif
            </div>
        </div>
    </form>

    <div class="card mt-5 overflow-hidden">
        <div class="card-header">
            <h2 class="section-title">Daftar Penolakan</h2>
            <span class="badge badge-neutral">{{ $requests->total() }} dokumen</span>
        </div>

        @if($requests->count())
            <div class="divide-y divide-slate-100">
                @foreach($requests as $item)
                    <div class="px-5 py-5 sm:px-6">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
                            <div class="flex min-w-0 flex-1 items-start gap-3.5">
                                <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-500">
                                    <x-icon name="x-circle" class="h-[18px] w-[18px]" />
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="badge badge-neutral">{{ $item->category?->name }}</span>
                                        <span class="text-[9.5px] text-slate-400">{{ $item->rejected_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                                    </div>
                                    <a href="{{ route('requests.show', $item) }}" class="mt-2 block text-[13.5px] font-bold leading-snug text-brand-900 transition hover:text-azure-600">{{ $item->title }}</a>
                                    <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-[10px] text-slate-400">
                                        <span class="font-mono">{{ $item->request_number }}</span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                        <span>{{ $item->requester?->name }}</span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                        <span>{{ $item->requester?->department?->name }}</span>
                                    </div>
                                    <div class="mt-3 rounded-xl border border-rose-100 bg-rose-50/60 px-3.5 py-3">
                                        <div class="text-[9px] font-bold uppercase tracking-[0.1em] text-rose-500">Alasan penolakan</div>
                                        <div class="mt-1 text-[11px] leading-relaxed text-rose-800/80">{{ $item->rejection_reason }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center justify-between gap-4 border-t border-slate-100 pt-3 lg:w-[220px] lg:flex-col lg:items-end lg:border-0 lg:pt-0">
                                <div class="lg:text-right">
                                    <div class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Ditolak oleh</div>
                                    <div class="mt-0.5 text-[11.5px] font-bold text-slate-700">{{ $item->approver?->name }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $item->amount !== null ? format_rupiah($item->amount) : 'Tanpa nominal' }}</div>
                                </div>
                                <a href="{{ route('requests.show', $item) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" /> Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <x-pagination :paginator="$requests" />
        @else
            <x-empty-state icon="x-circle" title="Tidak ada dokumen ditolak" />
        @endif
    </div>
@endsection
