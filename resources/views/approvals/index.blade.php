@extends('layouts.app')

@section('title', 'Persetujuan')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Tinjau Pengajuan</h1>
        <div class="flex items-center gap-2 rounded-xl border border-amber-200/80 bg-amber-50/80 px-3.5 py-2.5 text-[11px] font-semibold text-amber-800">
            <x-icon name="clock" class="h-4 w-4" />
            {{ $stats['pending'] }} menunggu
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Total</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="layers" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $stats['total'] }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Menunggu</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><x-icon name="clock" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $stats['pending'] }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Disetujui</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-accent-50 text-accent-600"><x-icon name="check-circle" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $stats['approved'] }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Ditolak</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-500"><x-icon name="x-circle" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-[#f3f5fa] p-1 sm:inline-flex sm:flex-row">
        <a href="{{ route('approvals.index', ['tab' => 'pending']) }}" class="tab-pill justify-center sm:justify-start {{ $tab !== 'history' ? 'active' : '' }}">
            <x-icon name="inbox" class="h-4 w-4" /> Menunggu Keputusan
            <span class="rounded-md bg-amber-100 px-1.5 py-0.5 text-[9px] font-extrabold text-amber-700">{{ $stats['pending'] }}</span>
        </a>
        <a href="{{ route('approvals.index', ['tab' => 'history']) }}" class="tab-pill justify-center sm:justify-start {{ $tab === 'history' ? 'active' : '' }}">
            <x-icon name="archive" class="h-4 w-4" /> Riwayat Keputusan
            <span class="rounded-md bg-slate-200/70 px-1.5 py-0.5 text-[9px] font-extrabold text-slate-500">{{ $stats['approved'] + $stats['rejected'] }}</span>
        </a>
    </div>

    <form action="{{ route('approvals.index') }}" method="GET" class="filter-panel mt-4">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="grid gap-3 md:grid-cols-[1.6fr_1fr_1fr_auto]">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, nomor, atau pemohon" class="input pl-10">
            </div>
            <select name="category" class="select">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="priority" class="select">
                <option value="">Semua prioritas</option>
                <option value="high" @selected(request('priority') === 'high')>Tinggi</option>
                <option value="normal" @selected(request('priority') === 'normal')>Normal</option>
                <option value="low" @selected(request('priority') === 'low')>Rendah</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1 md:flex-none">Terapkan</button>
                @if(request()->hasAny(['q', 'category', 'priority']))
                    <a href="{{ route('approvals.index', ['tab' => $tab]) }}" class="btn btn-secondary px-3"><x-icon name="refresh" /></a>
                @endif
            </div>
        </div>
    </form>

    <div class="card mt-5 overflow-hidden">
        <div class="card-header">
            <h2 class="section-title">{{ $tab === 'history' ? 'Riwayat Keputusan' : 'Menunggu Keputusan' }}</h2>
            <span class="badge badge-neutral">{{ $requests->total() }} data</span>
        </div>

        @if($requests->count())
            <div class="divide-y divide-slate-100">
                @foreach($requests as $item)
                    <div class="group px-5 py-5 transition hover:bg-slate-50/60 sm:px-6">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center">
                            <div class="flex min-w-0 flex-1 items-start gap-3.5">
                                <div class="relative">
                                    <x-avatar :user="$item->requester" size="md" />
                                    @if($item->priority === 'high')
                                        <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if($item->priority === 'high')
                                            <span class="badge badge-danger">Prioritas tinggi</span>
                                        @endif
                                        <span class="badge badge-neutral">{{ $item->category?->name }}</span>
                                        @if($item->submitted_at)
                                            <span class="text-[9.5px] font-medium text-slate-400">{{ $item->submitted_at->diffForHumans() }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('requests.show', $item) }}" class="mt-2 block truncate text-[14px] font-bold tracking-[-0.015em] text-brand-900 transition hover:text-azure-600">{{ $item->title }}</a>
                                    <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-[10.5px] text-slate-400">
                                        <span class="font-semibold text-slate-500">{{ $item->requester?->name }}</span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                        <span>{{ $item->requester?->department?->name }}</span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                        <span class="font-mono">{{ $item->request_number }}</span>
                                    </div>
                                    @if($tab === 'history' && $item->approvalNote())
                                        <div class="mt-2 flex items-start gap-1.5 text-[11px] leading-relaxed text-slate-500">
                                            <x-icon name="clipboard" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-300" />
                                            <span class="line-clamp-2"><span class="font-semibold text-slate-600">Catatan:</span> {{ $item->approvalNote() }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center justify-between gap-4 border-t border-slate-100 pt-3 lg:w-[330px] lg:border-0 lg:pt-0">
                                <div>
                                    <div class="text-[9px] font-bold uppercase tracking-[0.1em] text-slate-400">Nominal</div>
                                    <div class="mt-0.5 text-[12px] font-bold text-slate-700">{{ $item->amount !== null ? format_rupiah($item->amount) : 'Tanpa nominal' }}</div>
                                    @if($tab === 'history')
                                        <div class="mt-1"><x-status-badge :status="$item->status" class="!px-2 !py-0.5 !text-[9px]" /></div>
                                    @endif
                                </div>
                                <a href="{{ route('requests.show', $item) }}" class="btn {{ $tab === 'history' ? 'btn-secondary' : 'btn-primary' }} btn-sm">
                                    <x-icon :name="$tab === 'history' ? 'eye' : 'scan'" class="h-3.5 w-3.5" />
                                    {{ $tab === 'history' ? 'Lihat' : 'Tinjau' }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <x-pagination :paginator="$requests" />
        @else
            <x-empty-state
                icon="{{ $tab === 'history' ? 'archive' : 'check-circle' }}"
                title="{{ $tab === 'history' ? 'Belum ada riwayat' : 'Antrean bersih' }}"
                description="{{ $tab === 'history' ? 'Belum ada keputusan yang tercatat.' : 'Tidak ada pengajuan yang menunggu keputusan Anda.' }}"
            />
        @endif
    </div>
@endsection
