@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="page-title">Notifikasi</h1>
            @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
            <p class="mt-1 text-[11.5px] text-slate-400">{{ $unread }} belum dibaca</p>
        </div>
        @if($unread > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm"><x-icon name="check-square" /> Tandai Semua Dibaca</button>
            </form>
        @endif
    </div>

    <div class="card mt-5 overflow-hidden">
        <div class="card-header">
            <h2 class="section-title">Semua Notifikasi</h2>
            <span class="badge badge-neutral">{{ $notifications->total() }} data</span>
        </div>

        @if($notifications->count())
            <div class="divide-y divide-slate-100">
                @foreach($notifications as $notification)
                    <a href="{{ route('notifications.open', $notification->id) }}" class="flex gap-3.5 px-5 py-4 transition hover:bg-slate-50/70 sm:px-6 {{ $notification->read_at ? '' : 'bg-brand-50/20' }}">
                        <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $notification->read_at ? 'bg-slate-100 text-slate-400' : 'bg-brand-50 text-azure-600' }}">
                            <x-icon :name="$notification->iconName()" class="h-[18px] w-[18px]" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="text-[12.5px] font-bold text-slate-700">{{ $notification->title }}</div>
                                <div class="shrink-0 text-[9.5px] font-semibold text-slate-400">{{ $notification->created_at->translatedFormat('d M Y, H:i') }}</div>
                            </div>
                            <div class="mt-1 text-[11.5px] leading-relaxed text-slate-500">{{ $notification->message }}</div>
                            @if(!$notification->read_at)
                                <div class="mt-1.5 text-[9px] font-semibold text-azure-600">Belum dibaca</div>
                            @endif
                        </div>
                        <x-icon name="chevron-right" class="mt-3 h-4 w-4 shrink-0 text-slate-300" />
                    </a>
                @endforeach
            </div>
            <x-pagination :paginator="$notifications" />
        @else
            <x-empty-state icon="bell" title="Belum ada notifikasi" />
        @endif
    </div>
@endsection
