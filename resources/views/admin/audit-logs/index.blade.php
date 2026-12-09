@extends('layouts.app')

@section('title', 'Audit Log')

@section('content')
    @php
        $actionTones = [
            'approved' => 'badge-success',
            'rejected' => 'badge-danger',
            'revoked' => 'badge-danger',
            'submitted' => 'badge-warning',
            'created' => 'badge-brand',
            'updated' => 'badge-neutral',
            'deleted' => 'badge-danger',
            'login' => 'badge-neutral',
            'logout' => 'badge-neutral',
            'exported' => 'badge-brand',
            'settings_updated' => 'badge-warning',
            'password_reset' => 'badge-warning',
            'activated' => 'badge-success',
            'deactivated' => 'badge-neutral',
        ];
        $activeFilters = collect(['q', 'module', 'action', 'user', 'from', 'to'])->filter(fn ($key) => request()->filled($key))->count();
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Audit Log</h1>
        <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-semibold text-slate-500">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            Log tidak dapat diubah
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
        <x-stat-card label="Total aktivitas" :value="number_format($total, 0, ',', '.')" icon="activity" tone="brand" />
        <x-stat-card label="Aktivitas hari ini" :value="number_format($today, 0, ',', '.')" icon="clock" tone="azure" />
        <x-stat-card label="Peristiwa persetujuan" :value="number_format($approvalEvents, 0, ',', '.')" icon="check-circle" tone="gold" />
    </div>

    <form action="{{ route('admin.audit-logs.index') }}" method="GET" class="filter-panel mt-4">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2 text-[11px] font-bold text-slate-600">
                <x-icon name="filter" class="h-4 w-4 text-slate-400" /> Filter Log
                @if($activeFilters)
                    <span class="badge badge-brand">{{ $activeFilters }} aktif</span>
                @endif
            </div>
            <a href="{{ route('admin.audit-logs.index') }}" class="text-[10.5px] font-bold text-azure-600 hover:text-brand-900">Reset filter</a>
        </div>
        <div class="mt-3 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari deskripsi atau pengguna" class="input pl-10">
            </div>
            <select name="module" class="select">
                <option value="">Semua modul</option>
                @foreach($modules as $module)
                    <option value="{{ $module }}" @selected(request('module') === $module)>{{ \Illuminate\Support\Str::headline($module) }}</option>
                @endforeach
            </select>
            <select name="action" class="select">
                <option value="">Semua aksi</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ \Illuminate\Support\Str::headline($action) }}</option>
                @endforeach
            </select>
            <select name="user" class="select">
                <option value="">Semua pengguna</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected((string) request('user') === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mt-3 grid gap-3 md:grid-cols-[1fr_1fr_auto]">
            <div class="field">
                <label for="from" class="field-label">Dari tanggal</label>
                <input id="from" type="date" name="from" value="{{ request('from') }}" class="input">
            </div>
            <div class="field">
                <label for="to" class="field-label">Sampai tanggal</label>
                <input id="to" type="date" name="to" value="{{ request('to') }}" class="input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn btn-primary w-full md:w-auto">Terapkan</button>
            </div>
        </div>
    </form>

    <div class="card mt-5 overflow-hidden">
        <div class="card-header">
            <div>
                <h2 class="section-title">Riwayat Aktivitas</h2>
            </div>
            <span class="badge badge-neutral">{{ $logs->total() }} data</span>
        </div>

        @if($logs->count())
            <div class="table-wrap hidden lg:block">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Modul</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                            <th class="text-right">Detail</th>
                        </tr>
                    </thead>
                    @foreach($logs as $log)
                        <tbody x-data="{ open: false }">
                            <tr>
                                <td class="whitespace-nowrap">
                                    <div class="text-[11px] font-semibold text-slate-600">{{ $log->created_at?->translatedFormat('d M Y') }}</div>
                                    <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $log->created_at?->format('H:i:s') }} WIB</div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <x-avatar :user="$log->user" :name="$log->user?->name ?? 'Sistem'" size="xs" />
                                        <div>
                                            <div class="text-[11px] font-bold text-slate-700">{{ $log->user?->name ?? 'Sistem' }}</div>
                                            <div class="mt-0.5 text-[9px] text-slate-400">{{ $log->user?->roleLabel() ?? 'Otomatis' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge {{ $actionTones[$log->action] ?? 'badge-neutral' }}">{{ $log->actionLabel() }}</span></td>
                                <td class="text-[10.5px] font-semibold text-slate-500">{{ $log->moduleLabel() }}</td>
                                <td class="max-w-[380px]"><div class="line-clamp-2 text-[11px] leading-relaxed text-slate-600">{{ $log->description }}</div></td>
                                <td class="font-mono text-[10px] text-slate-400">{{ $log->ip_address ?: '—' }}</td>
                                <td>
                                    <div class="flex justify-end">
                                        <button type="button" class="icon-btn" @click="open = !open" :aria-expanded="open" title="Lihat detail">
                                            <x-icon name="chevron-down" class="h-4 w-4 transition" ::class="open ? 'rotate-180' : ''" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr x-show="open" x-cloak>
                                <td colspan="7" class="!bg-slate-50/80">
                                    <div class="grid gap-4 p-1 sm:grid-cols-2">
                                        <div>
                                            <div class="text-[9px] font-bold uppercase tracking-[0.1em] text-slate-400">Metadata</div>
                                            @if($log->metadata)
                                                <div class="mt-1.5 space-y-1">
                                                    @foreach($log->metadata as $key => $value)
                                                        <div class="flex gap-2 text-[10px]">
                                                            <span class="w-28 shrink-0 font-semibold text-slate-400">{{ \Illuminate\Support\Str::headline($key) }}</span>
                                                            <span class="text-slate-600">{{ is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="mt-1.5 text-[10.5px] text-slate-400">Tidak ada metadata tambahan.</div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-[9px] font-bold uppercase tracking-[0.1em] text-slate-400">Konteks Teknis</div>
                                            <div class="mt-1.5 space-y-1 text-[10px] text-slate-500">
                                                <div class="flex gap-2"><span class="w-28 shrink-0 font-semibold text-slate-400">Subjek</span><span>{{ $log->subject_type ? class_basename($log->subject_type).' #'.$log->subject_id : '—' }}</span></div>
                                                <div class="flex gap-2"><span class="w-28 shrink-0 font-semibold text-slate-400">User agent</span><span class="break-all">{{ $log->user_agent ?: '—' }}</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    @endforeach
                </table>
            </div>

            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach($logs as $log)
                    <div class="px-4 py-4" x-data="{ open: false }">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-start gap-2.5">
                                <x-avatar :user="$log->user" :name="$log->user?->name ?? 'Sistem'" size="sm" />
                                <div class="min-w-0">
                                    <div class="text-[11.5px] font-bold text-slate-700">{{ $log->user?->name ?? 'Sistem' }}</div>
                                    <div class="mt-0.5 text-[9px] text-slate-400">{{ $log->created_at?->translatedFormat('d M Y, H:i') }} WIB</div>
                                </div>
                            </div>
                            <span class="badge shrink-0 {{ $actionTones[$log->action] ?? 'badge-neutral' }}">{{ $log->actionLabel() }}</span>
                        </div>
                        <div class="mt-2.5 rounded-lg bg-slate-50 px-3 py-2.5">
                            <div class="text-[10.5px] leading-relaxed text-slate-600">{{ $log->description }}</div>
                            <div class="mt-1.5 flex items-center gap-2 text-[9px] text-slate-400">
                                <span>{{ $log->moduleLabel() }}</span>
                                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                <span class="font-mono">{{ $log->ip_address ?: 'IP tidak tercatat' }}</span>
                            </div>
                        </div>
                        @if($log->metadata || $log->user_agent)
                            <button type="button" class="mt-2 text-[10px] font-bold text-azure-600" @click="open = !open" x-text="open ? 'Sembunyikan detail' : 'Lihat detail teknis'"></button>
                            <div x-show="open" x-cloak class="mt-2 space-y-1 rounded-lg border border-slate-200 p-2.5 text-[9.5px] text-slate-500">
                                @foreach(($log->metadata ?? []) as $key => $value)
                                    <div><span class="font-bold text-slate-400">{{ \Illuminate\Support\Str::headline($key) }}:</span> {{ is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value }}</div>
                                @endforeach
                                @if($log->user_agent)
                                    <div class="break-all"><span class="font-bold text-slate-400">User agent:</span> {{ $log->user_agent }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <x-pagination :paginator="$logs" />
        @else
            <x-empty-state icon="activity" title="Tidak ada aktivitas" description="Belum ada catatan aktivitas yang sesuai dengan filter Anda." />
        @endif
    </div>
@endsection
