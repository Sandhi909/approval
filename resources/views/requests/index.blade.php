@extends('layouts.app')

@section('title', 'Pengajuan')

@section('content')
    @php
        $pageTitle = auth()->user()->isAdmin() ? 'Semua Pengajuan' : (auth()->user()->isApprover() ? 'Pengajuan Ditujukan' : 'Pengajuan Saya');
        $baseFilters = request()->except(['status', 'page']);
        $totalVisible = $statusCounts->sum();
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="page-title">{{ $pageTitle }}</h1>
            <p class="mt-1.5 text-[12px] text-slate-500">{{ $requests->total() }} dokumen dalam tampilan saat ini.</p>
        </div>
        @if(auth()->user()->hasPermission('create-request') || auth()->user()->isAdmin())
            <a href="{{ route('requests.create') }}" class="btn btn-primary shrink-0">
                <x-icon name="plus" />
                Buat Pengajuan
            </a>
        @endif
    </div>

    {{-- Mobile: status cepat + filter ringkas --}}
    <div class="mt-5 xl:hidden">
        <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 no-scrollbar sm:-mx-6 sm:px-6 lg:-mx-9 lg:px-9">
            <a href="{{ route('requests.index', $baseFilters) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3.5 py-2 text-[11px] font-bold transition {{ !request('status') ? 'border-brand-900 bg-brand-900 text-white' : 'border-[#e5e9f2] bg-white text-slate-600' }}">
                Semua
                <span class="rounded-full px-1.5 py-0.5 text-[9px] {{ !request('status') ? 'bg-white/15' : 'bg-[#f3f5fa] text-slate-400' }}">{{ $totalVisible }}</span>
            </a>
            @foreach(status_options() as $value => $label)
                @php
                    $active = request('status') === $value;
                    $count = $statusCounts[$value] ?? 0;
                    $short = ['pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','draft'=>'Draft','cancelled'=>'Dibatalkan','revoked'=>'Dicabut'][$value] ?? $label;
                @endphp
                <a href="{{ route('requests.index', array_merge($baseFilters, ['status' => $value])) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3.5 py-2 text-[11px] font-bold transition {{ $active ? 'border-brand-900 bg-brand-900 text-white' : 'border-[#e5e9f2] bg-white text-slate-600' }}">
                    {{ $short }}
                    <span class="rounded-full px-1.5 py-0.5 text-[9px] {{ $active ? 'bg-white/15' : 'bg-[#f3f5fa] text-slate-400' }}">{{ $count }}</span>
                </a>
            @endforeach
        </div>

        <details class="group mt-3 overflow-hidden rounded-[16px] border border-[#e5e9f2] bg-white shadow-card">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3.5">
                <span class="flex items-center gap-2 text-[11.5px] font-bold text-slate-600">
                    <x-icon name="filter" class="h-4 w-4 text-slate-400" />
                    Filter pencarian
                    @if(request()->hasAny(['q', 'category', 'from', 'to']))
                        <span class="badge badge-brand">Aktif</span>
                    @endif
                </span>
                <x-icon name="chevron-down" class="h-4 w-4 text-slate-400 transition group-open:rotate-180" />
            </summary>
            <form action="{{ route('requests.index') }}" method="GET" class="space-y-3 border-t border-[#eef1f7] p-4">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau nomor dokumen..." class="input pl-10">
                </div>
                <select name="category" class="select">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" name="from" value="{{ request('from') }}" class="input" aria-label="Dari tanggal">
                    <input type="date" name="to" value="{{ request('to') }}" class="input" aria-label="Sampai tanggal">
                </div>
                <div class="flex gap-2 pt-1">
                    <button type="submit" class="btn btn-primary flex-1">Terapkan</button>
                    @if(request()->hasAny(['q', 'category', 'from', 'to']))
                        <a href="{{ route('requests.index', request()->only('status')) }}" class="btn btn-secondary px-3" title="Reset"><x-icon name="refresh" /></a>
                    @endif
                </div>
            </form>
        </details>
    </div>

    <div class="mt-5 grid gap-4 xl:mt-6 xl:grid-cols-[280px_1fr]">
        {{-- Sidebar filter/status (desktop) --}}
        <aside class="order-2 hidden space-y-4 xl:order-1 xl:block">
            <div class="card overflow-hidden">
                <div class="border-b border-[#eef1f7] px-4 py-3.5">
                    <div class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Status</div>
                </div>
                <div class="p-2">
                    <a href="{{ route('requests.index', $baseFilters) }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-[12px] font-semibold transition {{ !request('status') ? 'bg-brand-900 text-white shadow-sm' : 'text-slate-600 hover:bg-[#f7f8fc] hover:text-brand-900' }}">
                        <span>Semua</span>
                        <span class="rounded-md px-1.5 py-0.5 text-[9px] font-bold {{ !request('status') ? 'bg-white/15 text-white' : 'bg-[#f3f5fa] text-slate-400' }}">{{ $totalVisible }}</span>
                    </a>
                    @foreach(status_options() as $value => $label)
                        @php
                            $active = request('status') === $value;
                            $count = $statusCounts[$value] ?? 0;
                            $short = ['pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','draft'=>'Draft','cancelled'=>'Dibatalkan','revoked'=>'Dicabut'][$value] ?? $label;
                        @endphp
                        <a href="{{ route('requests.index', array_merge($baseFilters, ['status' => $value])) }}" class="mt-0.5 flex items-center justify-between rounded-lg px-3 py-2.5 text-[12px] font-semibold transition {{ $active ? 'bg-brand-900 text-white shadow-sm' : 'text-slate-600 hover:bg-[#f7f8fc] hover:text-brand-900' }}">
                            <span>{{ $short }}</span>
                            <span class="rounded-md px-1.5 py-0.5 text-[9px] font-bold {{ $active ? 'bg-white/15 text-white' : 'bg-[#f3f5fa] text-slate-400' }}">{{ $count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('requests.index') }}" method="GET" class="card p-4">
                <div class="mb-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Filter</div>
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="space-y-3">
                    <div class="relative">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari dokumen..." class="input pl-10">
                    </div>
                    <select name="category" class="select">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="date" name="from" value="{{ request('from') }}" class="input" aria-label="Dari tanggal">
                        <input type="date" name="to" value="{{ request('to') }}" class="input" aria-label="Sampai tanggal">
                    </div>
                    <div class="flex gap-2 pt-1">
                        <button type="submit" class="btn btn-primary btn-sm flex-1">Terapkan</button>
                        @if(request()->hasAny(['q', 'category', 'from', 'to']))
                            <a href="{{ route('requests.index', request()->only('status')) }}" class="btn btn-secondary btn-sm px-3" title="Reset"><x-icon name="refresh" /></a>
                        @endif
                    </div>
                </div>
            </form>
        </aside>

        {{-- List --}}
        <div class="order-1 card overflow-hidden xl:order-2">
            @if($requests->count())
                <div class="divide-y divide-[#eef1f7]">
                    @foreach($requests as $item)
                        <a href="{{ route('requests.show', $item) }}" class="group flex flex-col gap-3 px-5 py-4 transition hover:bg-[#fafbff] sm:flex-row sm:items-center sm:px-6">
                            <div class="flex min-w-0 flex-1 items-start gap-3">
                                <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $item->status()->value === 'approved' ? 'bg-accent-50 text-accent-600' : ($item->status()->value === 'rejected' ? 'bg-rose-50 text-rose-500' : ($item->status()->value === 'pending' ? 'bg-amber-50 text-amber-600' : 'bg-[#f3f5fa] text-slate-400')) }}">
                                    <x-icon name="{{ $item->status()->value === 'approved' ? 'file-check' : ($item->status()->value === 'rejected' ? 'x-circle' : 'file-text') }}" class="h-[18px] w-[18px]" />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="truncate text-[13px] font-bold text-brand-900 group-hover:text-azure-600">{{ $item->title }}</span>
                                        @if($item->priority === 'high')
                                            <span class="badge badge-danger !px-1.5 !py-0.5 !text-[9px]">Tinggi</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-[10.5px] text-slate-400">
                                        <span class="font-mono font-medium text-slate-500">{{ $item->request_number ?? 'Draft' }}</span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                        <span>{{ $item->category?->name }}</span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                        <span>{{ $item->requester?->name }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-4 sm:shrink-0 sm:justify-end">
                                <div class="sm:text-right">
                                    <div class="text-[11.5px] font-bold text-slate-700">{{ $item->amount !== null ? format_rupiah($item->amount) : '—' }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $item->created_at?->translatedFormat('d M Y') }}</div>
                                </div>
                                <x-status-badge :status="$item->status" class="shrink-0 !px-2 !py-0.5 !text-[9px]">{{ $item->status()->shortLabel() }}</x-status-badge>
                                <x-icon name="chevron-right" class="hidden h-4 w-4 shrink-0 text-slate-300 transition group-hover:text-azure-500 sm:block" />
                            </div>
                        </a>
                    @endforeach
                </div>

                <x-pagination :paginator="$requests" />
            @else
                <x-empty-state
                    icon="file-text"
                    title="Tidak ada pengajuan ditemukan"
                    description="Ubah filter atau buat pengajuan baru."
                    :action-label="(auth()->user()->hasPermission('create-request') || auth()->user()->isAdmin()) ? 'Buat Pengajuan' : null"
                    :action-url="route('requests.create')"
                />
            @endif
        </div>
    </div>
@endsection
