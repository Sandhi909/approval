@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
        $firstName = explode(' ', trim(auth()->user()->name))[0];
    @endphp

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[22px] bg-brand-900 text-white shadow-[0_28px_60px_-34px_rgba(6,20,38,0.85)]">
        <div class="pointer-events-none absolute inset-0" style="background-image: radial-gradient(circle at 12% 8%, rgba(47,107,255,0.5), transparent 40%), radial-gradient(circle at 92% 100%, rgba(227,166,61,0.22), transparent 46%), linear-gradient(150deg, #12294a 0%, #0b1e38 58%, #061426 100%);"></div>
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute -right-4 top-10 h-48 w-48 rounded-full border border-white/[0.07]"></div>

        <div class="relative z-10 grid gap-6 p-5 sm:gap-8 sm:p-8 lg:grid-cols-[1.15fr_1fr] lg:items-center lg:p-9">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.06] px-3 py-1.5 text-[9.5px] font-bold uppercase tracking-[0.16em] text-azure-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-azure-400"></span>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
                <h1 class="mt-4 text-[26px] font-extrabold leading-[1.1] tracking-[-0.045em] text-white sm:text-[34px]">
                    {{ $greeting }},<br class="hidden sm:block"> {{ $firstName }}.
                </h1>
                <p class="mt-3 max-w-md text-[12.5px] leading-relaxed text-white/70">
                    @if(auth()->user()->isApprover() && $pending > 0)
                        Ada {{ $pending }} pengajuan yang menunggu keputusan Anda.
                    @elseif(auth()->user()->isApprover())
                        Antrean persetujuan Anda sudah bersih.
                    @else
                        Ringkasan aktivitas pengajuan dan persetujuan dokumen Anda.
                    @endif
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-2.5">
                    @if(auth()->user()->hasPermission('create-request') || auth()->user()->isAdmin())
                        <a href="{{ route('requests.create') }}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-[12px] font-bold text-brand-900 shadow-[0_10px_24px_-14px_rgba(0,0,0,0.7)] transition hover:bg-azure-50 sm:flex-none">
                            <x-icon name="plus" class="h-4 w-4" />
                            Buat Pengajuan
                        </a>
                    @endif
                    @if(auth()->user()->isApprover())
                        <a href="{{ route('approvals.index') }}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.07] px-4 py-2.5 text-[12px] font-bold text-white transition hover:bg-white/[0.12] sm:flex-none">
                            <x-icon name="inbox" class="h-4 w-4" />
                            Tinjau Pengajuan
                            @if($pending > 0)
                                <span class="rounded-full bg-gold-400 px-1.5 py-0.5 text-[9px] font-extrabold text-brand-950">{{ $pending }}</span>
                            @endif
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div class="rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.1em] text-white/55">Total</span>
                        <x-icon name="layers" class="h-4 w-4 text-azure-300" />
                    </div>
                    <div class="mt-2.5 text-[27px] font-extrabold leading-none tracking-[-0.04em] text-white">{{ number_format($total, 0, ',', '.') }}</div>
                    <div class="mt-1.5 text-[10px] text-white/55">Pengajuan</div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.1em] text-white/55">Menunggu</span>
                        <x-icon name="clock" class="h-4 w-4 text-gold-300" />
                    </div>
                    <div class="mt-2.5 text-[27px] font-extrabold leading-none tracking-[-0.04em] text-white">{{ number_format($pending, 0, ',', '.') }}</div>
                    <div class="mt-1.5 text-[10px] text-white/55">Perlu tindakan</div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.1em] text-white/55">Disetujui</span>
                        <x-icon name="check-circle" class="h-4 w-4 text-accent-100" />
                    </div>
                    <div class="mt-2.5 text-[27px] font-extrabold leading-none tracking-[-0.04em] text-white">{{ number_format($approved, 0, ',', '.') }}</div>
                    <div class="mt-1.5 text-[10px] text-white/55">Dokumen final</div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.1em] text-white/55">Nilai</span>
                        <x-icon name="wallet" class="h-4 w-4 text-azure-300" />
                    </div>
                    <div class="mt-2.5 truncate text-[19px] font-extrabold leading-none tracking-[-0.04em] text-white" title="{{ format_rupiah($approvedAmount) }}">
                        <span class="sm:hidden">{{ format_rupiah_compact($approvedAmount) }}</span>
                        <span class="hidden sm:inline">{{ format_rupiah($approvedAmount) }}</span>
                    </div>
                    <div class="mt-1.5 text-[10px] text-white/55">Nilai disetujui</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Charts --}}
    <div class="mt-5 grid gap-4 xl:grid-cols-[1.55fr_1fr]">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="section-title">Tren Pengajuan</h2>
                    <p class="mt-0.5 text-[10.5px] text-slate-400">Enam bulan terakhir</p>
                </div>
                <span class="badge badge-neutral">{{ now()->subMonths(5)->translatedFormat('M') }} – {{ now()->translatedFormat('M Y') }}</span>
            </div>
            <div class="card-body pt-4">
                <div class="h-[220px] sm:h-[250px]"><canvas id="trendChart" aria-label="Grafik tren pengajuan"></canvas></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="section-title">Distribusi Status</h2>
            </div>
            <div class="card-body">
                <div class="relative mx-auto h-[176px] max-w-[220px]">
                    <canvas id="statusChart" aria-label="Grafik status pengajuan"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <div class="text-[22px] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $total }}</div>
                        <div class="mt-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-slate-400">Total</div>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 border-t border-[#eef1f7] pt-4">
                    @foreach($statusBreakdown as $label => $value)
                        @php
                            $dot = ['Disetujui' => 'bg-accent-500', 'Menunggu' => 'bg-gold-400', 'Ditolak' => 'bg-rose-500', 'Draft' => 'bg-slate-300', 'Lainnya' => 'bg-slate-400'][$label] ?? 'bg-slate-300';
                        @endphp
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-1.5 text-[10.5px] font-medium text-slate-500"><span class="h-2 w-2 rounded-full {{ $dot }}"></span>{{ $label }}</span>
                            <span class="text-[11px] font-bold text-brand-900">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Queues --}}
    <div class="mt-4 grid gap-4 xl:grid-cols-[1.25fr_1fr]">
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="section-title">{{ auth()->user()->isApprover() ? 'Antrean Anda' : 'Aktivitas Terbaru' }}</h2>
                @if(auth()->user()->isApprover())
                    <a href="{{ route('approvals.index') }}" class="text-[10.5px] font-bold text-azure-600 hover:text-azure-800">Lihat semua</a>
                @else
                    <a href="{{ route('requests.index') }}" class="text-[10.5px] font-bold text-azure-600 hover:text-azure-800">Lihat semua</a>
                @endif
            </div>
            <div class="divide-y divide-[#eef1f7]">
                @forelse($queue as $item)
                    <a href="{{ route('requests.show', $item) }}" class="flex items-center gap-3 px-5 py-4 transition hover:bg-[#fafbff] sm:px-6">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                            <x-icon name="file-text" class="h-4 w-4" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-[12px] font-bold text-brand-900">{{ $item->title }}</div>
                            <div class="mt-0.5 truncate text-[10px] text-slate-400">{{ $item->requester?->name }} · {{ $item->category?->name }}</div>
                        </div>
                        <div class="hidden text-right sm:block">
                            <div class="text-[11px] font-semibold text-slate-600">{{ $item->amount !== null ? format_rupiah($item->amount) : '—' }}</div>
                        </div>
                        <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                    </a>
                @empty
                    <x-empty-state icon="check-circle" title="Tidak ada antrean" class="py-10" />
                @endforelse
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="section-title">Pengajuan Terbaru</h2>
                <a href="{{ route('requests.index') }}" class="text-[10.5px] font-bold text-azure-600 hover:text-azure-800">Semua</a>
            </div>
            <div class="divide-y divide-[#eef1f7]">
                @forelse($recent as $item)
                    <a href="{{ route('requests.show', $item) }}" class="block px-5 py-3.5 transition hover:bg-[#fafbff] sm:px-6">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="truncate text-[11.5px] font-semibold text-slate-700">{{ $item->title }}</div>
                                <div class="mt-0.5 truncate text-[9.5px] text-slate-400">{{ $item->request_number ?? 'Belum bernomor' }} · {{ $item->requester?->name }}</div>
                            </div>
                            <x-status-badge :status="$item->status" class="shrink-0 !px-2 !py-0.5 !text-[9px]">{{ $item->status()->shortLabel() }}</x-status-badge>
                        </div>
                    </a>
                @empty
                    <x-empty-state icon="inbox" title="Belum ada pengajuan" class="py-10" />
                @endforelse
            </div>
        </div>
    </div>

    {{-- Quick links --}}
    <div class="mt-4 grid gap-3 sm:grid-cols-3">
        <a href="{{ route('documents.approved') }}" class="group flex items-center gap-3 rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card transition hover:-translate-y-0.5 hover:border-azure-200 hover:shadow-pop">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-accent-50 text-accent-600"><x-icon name="folder-check" class="h-4 w-4" /></div>
            <div class="text-[12px] font-bold text-brand-900">Arsip Disetujui</div>
            <x-icon name="arrow-up-right" class="ml-auto h-4 w-4 text-slate-300 transition group-hover:text-azure-600" />
        </a>
        <a href="{{ route('documents.rejected') }}" class="group flex items-center gap-3 rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card transition hover:-translate-y-0.5 hover:border-azure-200 hover:shadow-pop">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-500"><x-icon name="x-circle" class="h-4 w-4" /></div>
            <div class="text-[12px] font-bold text-brand-900">Dokumen Ditolak</div>
            <x-icon name="arrow-up-right" class="ml-auto h-4 w-4 text-slate-300 transition group-hover:text-azure-600" />
        </a>
        <a href="{{ route('notifications.index') }}" class="group flex items-center gap-3 rounded-[16px] border border-[#e5e9f2] bg-white p-4 shadow-card transition hover:-translate-y-0.5 hover:border-azure-200 hover:shadow-pop">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-azure-50 text-azure-600"><x-icon name="bell" class="h-4 w-4" /></div>
            <div class="text-[12px] font-bold text-brand-900">Notifikasi</div>
            @if($unread > 0)
                <span class="rounded-full bg-azure-500 px-2 py-0.5 text-[9px] font-bold text-white">{{ $unread }}</span>
            @endif
            <x-icon name="arrow-up-right" class="ml-auto h-4 w-4 text-slate-300 transition group-hover:text-azure-600" />
        </a>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        Chart.defaults.font.family = "'Plus Jakarta Sans Variable', sans-serif";
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.font.size = 10;

        const trendCanvas = document.getElementById('trendChart');
        if (trendCanvas) {
            const context = trendCanvas.getContext('2d');
            const gradient = context.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(47, 107, 255, 0.18)');
            gradient.addColorStop(1, 'rgba(47, 107, 255, 0.01)');

            new Chart(context, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        data: @json($chartValues),
                        borderColor: '#2f6bff',
                        backgroundColor: gradient,
                        borderWidth: 2.4,
                        fill: true,
                        tension: 0.38,
                        pointRadius: 3.5,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2f6bff',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: {
                        backgroundColor: '#0b1e38', padding: 10, cornerRadius: 8, displayColors: false,
                        titleFont: { size: 10, weight: '700' }, bodyFont: { size: 11, weight: '600' },
                        callbacks: { label: (item) => ` ${item.parsed.y} pengajuan` }
                    }},
                    scales: {
                        x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 10, weight: '600' } } },
                        y: { beginAtZero: true, ticks: { precision: 0, padding: 8 }, grid: { color: '#f1f5f9' }, border: { display: false } }
                    }
                }
            });
        }

        const statusCanvas = document.getElementById('statusChart');
        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($statusBreakdown)),
                    datasets: [{
                        data: @json(array_values($statusBreakdown)),
                        backgroundColor: ['#0f8f6f', '#e3a63d', '#e11d48', '#cbd5e1', '#94a3b8'],
                        borderWidth: 0,
                        hoverOffset: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '74%',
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
