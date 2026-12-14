@extends('layouts.app')

@section('title', 'Laporan Pengajuan')

@section('content')
    @php
        $exportQuery = request()->query();
        $activeFilters = collect(['status', 'category', 'approver', 'requester', 'q'])->filter(fn ($key) => request()->filled($key))->count();
    @endphp

    <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-center">
        <h1 class="page-title">Laporan Pengajuan</h1>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.reports.export.excel', $exportQuery) }}" class="btn btn-secondary">
                <x-icon name="download" /> Ekspor Excel
            </a>
            <a href="{{ route('admin.reports.export.pdf', $exportQuery) }}" class="btn btn-primary">
                <x-icon name="printer" /> Ekspor PDF
            </a>
        </div>
    </div>

    <form action="{{ route('admin.reports.index') }}" method="GET" class="filter-panel mt-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2 text-[11px] font-bold text-slate-600">
                <x-icon name="filter" class="h-4 w-4 text-slate-400" /> Filter Laporan
                @if($activeFilters)
                    <span class="badge badge-brand">{{ $activeFilters }} aktif</span>
                @endif
            </div>
            <div class="text-[10.5px] text-slate-400">{{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}</div>
        </div>
        <div class="mt-3 grid gap-3 md:grid-cols-2 xl:grid-cols-[1fr_1fr_1fr_1fr_1fr]">
            <div class="field">
                <label for="from" class="field-label">Dari tanggal</label>
                <input id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="input">
            </div>
            <div class="field">
                <label for="to" class="field-label">Sampai tanggal</label>
                <input id="to" type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="input">
            </div>
            <div class="field">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="select">
                    <option value="">Semua status</option>
                    @foreach(status_options() as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="category" class="field-label">Kategori</label>
                <select id="category" name="category" class="select">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="approver" class="field-label">Approver</label>
                <select id="approver" name="approver" class="select">
                    <option value="">Semua approver</option>
                    @foreach($approvers as $approver)
                        <option value="{{ $approver->id }}" @selected((string) ($filters['approver'] ?? '') === (string) $approver->id)>{{ $approver->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-3 grid gap-3 md:grid-cols-[1fr_1fr_auto]">
            <div class="field">
                <label for="requester" class="field-label">Pemohon</label>
                <select id="requester" name="requester" class="select">
                    <option value="">Semua pemohon</option>
                    @foreach($requesters as $requester)
                        <option value="{{ $requester->id }}" @selected((string) ($filters['requester'] ?? '') === (string) $requester->id)>{{ $requester->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="q" class="field-label">Pencarian</label>
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nomor, judul, atau pemohon" class="input pl-10">
                </div>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn btn-primary flex-1 md:flex-none">Terapkan</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary px-3" title="Reset filter"><x-icon name="refresh" /></a>
            </div>
        </div>
    </form>

    <div class="mt-5 grid grid-cols-2 gap-3 xl:grid-cols-5">
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Total</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="layers" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ number_format($summary['total'], 0, ',', '.') }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Disetujui</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-accent-50 text-accent-600"><x-icon name="check-circle" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ number_format($summary['approved'], 0, ',', '.') }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Menunggu</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><x-icon name="clock" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ number_format($summary['pending'], 0, ',', '.') }}</div>
        </div>
        <div class="rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Ditolak</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-500"><x-icon name="x-circle" class="h-3.5 w-3.5" /></div>
            </div>
            <div class="mt-2 text-[24px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ number_format($summary['rejected'], 0, ',', '.') }}</div>
        </div>
        <div class="col-span-2 rounded-[16px] border border-brand-800 bg-brand-900 p-4 text-white shadow-[0_18px_36px_-24px_rgba(11,30,56,0.8)] xl:col-span-1" style="background-image: radial-gradient(circle at 88% 10%, rgba(47,107,255,0.45), transparent 48%), linear-gradient(145deg,#12294a,#0b1e38);">
            <div class="flex items-center justify-between">
                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-white/45">Nilai disetujui</div>
                <x-icon name="wallet" class="h-4 w-4 text-azure-300" />
            </div>
            <div class="mt-2 truncate text-[18px] font-extrabold tracking-[-0.03em] text-white" title="{{ format_rupiah($summary['amount']) }}">{{ format_rupiah($summary['amount']) }}</div>
        </div>
    </div>

    <div class="mt-6 grid gap-5 xl:grid-cols-[1.5fr_1fr]">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="section-title">Volume per Kategori</h2>
                </div>
                <span class="badge badge-neutral">Top 6</span>
            </div>
            <div class="card-body pt-4">
                @if($byCategory->count())
                    <div class="h-[260px]"><canvas id="categoryChart" aria-label="Grafik volume pengajuan per kategori"></canvas></div>
                @else
                    <x-empty-state icon="bar-chart" title="Belum ada data" description="Tidak ada pengajuan pada periode dan filter yang dipilih." class="!py-10" />
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="section-title">Distribusi Status</h2>
                </div>
            </div>
            <div class="card-body">
                <div class="mx-auto h-[200px] max-w-[240px]"><canvas id="reportStatusChart" aria-label="Grafik distribusi status"></canvas></div>
                <div class="mt-5 space-y-2.5 border-t border-slate-100 pt-4">
                    @php
                        $statusRows = [
                            ['label' => 'Disetujui', 'value' => $summary['approved'], 'dot' => 'bg-emerald-500'],
                            ['label' => 'Menunggu', 'value' => $summary['pending'], 'dot' => 'bg-amber-400'],
                            ['label' => 'Ditolak', 'value' => $summary['rejected'], 'dot' => 'bg-rose-500'],
                        ];
                        $other = max(0, $summary['total'] - $summary['approved'] - $summary['pending'] - $summary['rejected']);
                    @endphp
                    @foreach($statusRows as $row)
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="flex items-center gap-2 font-semibold text-slate-500"><span class="h-2 w-2 rounded-full {{ $row['dot'] }}"></span>{{ $row['label'] }}</span>
                            <span class="font-bold text-brand-900">{{ $row['value'] }}</span>
                        </div>
                    @endforeach
                    @if($other > 0)
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="flex items-center gap-2 font-semibold text-slate-500"><span class="h-2 w-2 rounded-full bg-slate-300"></span>Lainnya</span>
                            <span class="font-bold text-brand-900">{{ $other }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="card-header">
            <div>
                <h2 class="section-title">Rincian Pengajuan</h2>
            </div>
            <span class="badge badge-brand">{{ $requests->total() }} data · {{ $from->format('d M') }} – {{ $to->format('d M Y') }}</span>
        </div>

        @if($requests->count())
            <div class="table-wrap hidden lg:block">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Dokumen</th>
                            <th>Pemohon</th>
                            <th>Approver</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $item)
                            <tr>
                                <td class="max-w-[320px]">
                                    <a href="{{ route('requests.show', $item) }}" class="table-title line-clamp-2">{{ $item->title }}</a>
                                    <div class="table-meta">{{ $item->request_number }} · {{ $item->category?->name }}</div>
                                </td>
                                <td>
                                    <div class="text-[11.5px] font-bold text-slate-700">{{ $item->requester?->name }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $item->requester?->department?->name }}</div>
                                </td>
                                <td class="text-[11.5px] font-semibold text-slate-600">{{ $item->approver?->name }}</td>
                                <td class="whitespace-nowrap text-[11.5px] font-bold text-slate-700">{{ $item->amount !== null ? format_rupiah($item->amount) : '—' }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="whitespace-nowrap">
                                    <div class="text-[11px] font-semibold text-slate-600">{{ $item->created_at?->translatedFormat('d M Y') }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $item->created_at?->format('H:i') }} WIB</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach($requests as $item)
                    <a href="{{ route('requests.show', $item) }}" class="block px-4 py-4 transition hover:bg-slate-50/70">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-[12px] font-bold leading-snug text-brand-900">{{ $item->title }}</div>
                                <div class="mt-1 text-[9.5px] text-slate-400">{{ $item->request_number }} · {{ $item->category?->name }}</div>
                            </div>
                            <x-status-badge :status="$item->status" class="shrink-0 !px-2 !text-[9px]">{{ $item->status()->shortLabel() }}</x-status-badge>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between border-t border-slate-100 pt-2 text-[10px]">
                            <span class="font-semibold text-slate-500">{{ $item->requester?->name }} · {{ $item->created_at?->translatedFormat('d M Y') }}</span>
                            <span class="font-bold text-slate-700">{{ $item->amount !== null ? format_rupiah($item->amount) : 'Tanpa nominal' }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <x-pagination :paginator="$requests" />
        @else
            <x-empty-state icon="bar-chart" title="Tidak ada data laporan" description="Belum ada pengajuan pada periode dan filter yang dipilih. Ubah rentang tanggal atau filter laporan." />
        @endif
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        Chart.defaults.font.family = "'Plus Jakarta Sans Variable', sans-serif";
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.font.size = 10;

        const categoryCanvas = document.getElementById('categoryChart');
        if (categoryCanvas) {
            // Category names are long, so phones get horizontal bars with
            // truncated labels instead of overlapping vertical tick labels.
            const compactChart = window.innerWidth < 640;
            const truncate = (value) => {
                const text = String(value);
                return compactChart && text.length > 22 ? text.slice(0, 21) + '…' : text;
            };

            new Chart(categoryCanvas, {
                type: 'bar',
                data: {
                    labels: @json($byCategory->map(fn ($row) => $row->category?->name ?? 'Tanpa kategori')),
                    datasets: [{
                        label: 'Pengajuan',
                        data: @json($byCategory->pluck('total')),
                        backgroundColor: '#2f6bff',
                        hoverBackgroundColor: '#0b1e38',
                        borderRadius: 6,
                        maxBarThickness: 34,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: compactChart ? 'y' : 'x',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0b1e38', padding: 10, cornerRadius: 8, displayColors: false,
                            callbacks: { label: (item) => ` ${compactChart ? item.parsed.x : item.parsed.y} pengajuan` }
                        }
                    },
                    scales: compactChart ? {
                        x: { beginAtZero: true, ticks: { precision: 0, padding: 4 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                        y: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 9.5, weight: '600' }, autoSkip: false, callback: function (value) { return truncate(this.getLabelForValue(value)); } } }
                    } : {
                        x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 9, weight: '600' }, maxRotation: 0, autoSkip: false, callback: function (value) { return truncate(this.getLabelForValue(value)); } } },
                        y: { beginAtZero: true, ticks: { precision: 0, padding: 8 }, grid: { color: '#f1f5f9' }, border: { display: false } }
                    }
                }
            });
        }

        const statusCanvas = document.getElementById('reportStatusChart');
        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Disetujui', 'Menunggu', 'Ditolak', 'Lainnya'],
                    datasets: [{
                        data: [
                            {{ $summary['approved'] }},
                            {{ $summary['pending'] }},
                            {{ $summary['rejected'] }},
                            {{ max(0, $summary['total'] - $summary['approved'] - $summary['pending'] - $summary['rejected']) }}
                        ],
                        backgroundColor: ['#0f8f6f', '#f59e0b', '#e11d48', '#cbd5e1'],
                        borderWidth: 0,
                        hoverOffset: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#0b1e38', padding: 10, cornerRadius: 8, displayColors: false, bodyFont: { size: 11, weight: '600' } }
                    }
                }
            });
        }
    });
</script>
@endpush
