<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1f3a">
    <title>@yield('title', 'Dasbor') · SIAP</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 32 32%22><rect width=%2232%22 height=%2232%22 rx=%228%22 fill=%22%230b1f3a%22/><path d=%22M9 7h9l6 6v13H9z%22 fill=%22none%22 stroke=%22white%22 stroke-width=%221.6%22 stroke-linejoin=%22round%22/><path d=%22m12 19 3 3 5-6%22 fill=%22none%22 stroke=%22%235c8cff%22 stroke-width=%222%22 stroke-linecap=%22round%22/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans" x-data="{ sidebarOpen: false }" :class="sidebarOpen ? 'overflow-hidden lg:overflow-auto' : ''">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-brand-900 focus:shadow-lg">
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen">
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            class="fixed inset-0 z-40 bg-brand-950/50 backdrop-blur-sm lg:hidden"
            @click="sidebarOpen = false"
        ></div>

        <aside
            class="sidebar-shell fixed inset-y-0 left-0 z-50 flex w-[min(84vw,300px)] shrink-0 -translate-x-full flex-col border-r border-white/5 transition-transform duration-300 lg:sticky lg:top-0 lg:z-30 lg:h-screen lg:w-[264px] lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex items-center justify-between px-5 pb-1 pt-5">
                <a href="{{ route('dashboard') }}" class="rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-azure-400">
                    <x-brand variant="light" size="sm" />
                </a>
                <button type="button" class="flex h-9 w-9 items-center justify-center rounded-lg text-white/50 transition hover:bg-white/10 hover:text-white lg:hidden" @click="sidebarOpen = false" aria-label="Tutup menu">
                    <x-icon name="x" />
                </button>
            </div>

            <div class="mx-4 mt-4 flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.06] px-3 py-2.5">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-azure-500/20 text-[10px] font-bold text-azure-200 ring-1 ring-inset ring-azure-400/20">
                    NC
                </div>
                <div class="min-w-0">
                    <div class="truncate text-[11.5px] font-semibold text-white">{{ org_name() }}</div>
                    <div class="mt-0.5 truncate text-[9.5px] text-white/55">Ruang kerja persetujuan</div>
                </div>
            </div>

            <nav class="min-h-0 flex-1 overflow-y-auto px-3 pb-4 pt-5">
                <div class="sidebar-section">Utama</div>
                <a href="{{ route('dashboard') }}" class="sidebar-link group {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <x-icon name="dashboard" />
                    <span>Dasbor</span>
                </a>

                @if(auth()->user()->hasPermission('view-own-request') || auth()->user()->isAdmin() || auth()->user()->isApprover())
                    <div class="sidebar-section">Pengajuan</div>
                    <a href="{{ route('requests.index') }}" class="sidebar-link group {{ request()->routeIs('requests.index') ? 'active' : '' }}">
                        <x-icon name="file-text" />
                        <span>{{ auth()->user()->isAdmin() ? 'Semua Pengajuan' : 'Pengajuan Saya' }}</span>
                    </a>
                    @if(auth()->user()->hasPermission('create-request') || auth()->user()->isAdmin())
                        <a href="{{ route('requests.create') }}" class="sidebar-link group {{ request()->routeIs('requests.create') ? 'active' : '' }}">
                            <x-icon name="plus" />
                            <span>Buat Pengajuan</span>
                        </a>
                    @endif
                    @if(auth()->user()->isApprover())
                        <a href="{{ route('approvals.index') }}" class="sidebar-link group {{ request()->routeIs('approvals.*') ? 'active' : '' }}">
                            <x-icon name="inbox" />
                            <span>Persetujuan</span>
                            @php $pendingSidebar = auth()->user()->approvals()->where('status', 'pending')->count(); @endphp
                            @if($pendingSidebar > 0)
                                <span class="sidebar-count">{{ $pendingSidebar }}</span>
                            @endif
                        </a>
                    @endif
                @endif

                <div class="sidebar-section">Arsip</div>
                <a href="{{ route('documents.approved') }}" class="sidebar-link group {{ request()->routeIs('documents.approved') ? 'active' : '' }}">
                    <x-icon name="file-check" />
                    <span>Disetujui</span>
                </a>
                <a href="{{ route('documents.rejected') }}" class="sidebar-link group {{ request()->routeIs('documents.rejected') ? 'active' : '' }}">
                    <x-icon name="x-circle" />
                    <span>Ditolak</span>
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="sidebar-section">Administrasi</div>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link group {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <x-icon name="users" />
                        <span>Pengguna</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="sidebar-link group {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <x-icon name="tags" />
                        <span>Kategori</span>
                    </a>
                    <a href="{{ route('admin.organization.index') }}" class="sidebar-link group {{ request()->routeIs('admin.organization.*') ? 'active' : '' }}">
                        <x-icon name="building" />
                        <span>Organisasi</span>
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="sidebar-link group {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <x-icon name="bar-chart" />
                        <span>Laporan</span>
                    </a>
                    <a href="{{ route('admin.audit-logs.index') }}" class="sidebar-link group {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                        <x-icon name="activity" />
                        <span>Audit Log</span>
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="sidebar-link group {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <x-icon name="settings" />
                        <span>Pengaturan</span>
                    </a>
                @endif

                <div class="sidebar-section">Akun</div>
                <a href="{{ route('profile.edit') }}" class="sidebar-link group {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <x-icon name="user" />
                    <span>Profil</span>
                </a>
                <a href="{{ route('notifications.index') }}" class="sidebar-link group {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                    <x-icon name="bell" />
                    <span>Notifikasi</span>
                    @isset($headerUnread)
                        @if($headerUnread > 0)
                            <span class="sidebar-count">{{ $headerUnread }}</span>
                        @endif
                    @endisset
                </a>
            </nav>

            <div class="shrink-0 border-t border-white/[0.07] p-3" style="padding-bottom: calc(0.75rem + env(safe-area-inset-bottom));">
                <div class="flex items-center gap-2.5 rounded-xl bg-white/[0.04] p-2 ring-1 ring-inset ring-white/[0.06]">
                    <x-avatar :user="auth()->user()" size="sm" class="ring-2 ring-white/10" />
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-[11.5px] font-semibold text-white">{{ auth()->user()->name }}</div>
                        <div class="mt-0.5 truncate text-[9.5px] text-white/55">{{ auth()->user()->roleLabel() }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-white/55 transition hover:bg-white/10 hover:text-rose-300" title="Keluar">
                            <x-icon name="logout" class="h-4 w-4" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header x-data="{ userMenu: false, notifOpen: false }" class="sticky top-0 z-30 border-b border-[#e7eaf2] bg-white/95 backdrop-blur-xl">
                <div class="flex h-16 items-center gap-2 px-3 sm:h-[68px] sm:gap-3 sm:px-6 lg:px-9">
                    <button type="button" class="icon-btn -ml-1 lg:hidden" @click="sidebarOpen = true" aria-label="Buka menu">
                        <x-icon name="menu" />
                    </button>

                    <div class="lg:hidden">
                        <x-brand size="sm" />
                    </div>

                    <form action="{{ route('requests.index') }}" method="GET" class="hidden w-full max-w-[340px] md:block">
                        <div class="relative">
                            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                type="search"
                                name="q"
                                value="{{ request()->routeIs('requests.index') ? request('q') : '' }}"
                                placeholder="Cari pengajuan..."
                                class="h-9 w-full rounded-xl border border-transparent bg-[#f3f5fa] pl-10 pr-4 text-[12px] text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-azure-300 focus:bg-white focus:ring-4 focus:ring-azure-100"
                            >
                        </div>
                    </form>

                    <div class="ml-auto flex items-center gap-1">
                        @if(auth()->user()->isApprover())
                            @php $topPending = auth()->user()->approvals()->where('status', 'pending')->count(); @endphp
                            <a href="{{ route('approvals.index') }}" class="relative icon-btn" title="Menunggu persetujuan">
                                <x-icon name="inbox" />
                                @if($topPending > 0)
                                    <span class="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-gold-500 px-1 text-[8px] font-bold text-white ring-2 ring-white">{{ $topPending }}</span>
                                @endif
                            </a>
                        @endif

                        <div class="relative" @click.outside="notifOpen = false">
                            <button type="button" class="relative icon-btn" @click="notifOpen = !notifOpen" :aria-expanded="notifOpen" aria-haspopup="true" aria-label="Notifikasi">
                                <x-icon name="bell" />
                                @if(($headerUnread ?? 0) > 0)
                                    <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-azure-500 ring-2 ring-white"></span>
                                @endif
                            </button>

                            <div
                                x-cloak
                                x-show="notifOpen"
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-1"
                                class="absolute right-0 top-11 z-50 w-[340px] max-w-[calc(100vw-24px)] overflow-hidden rounded-2xl border border-[#e5e9f2] bg-white shadow-pop"
                            >
                                <div class="flex items-center justify-between border-b border-[#eef1f7] px-4 py-3">
                                    <div class="text-[12.5px] font-extrabold text-brand-900">Notifikasi</div>
                                    @if(($headerUnread ?? 0) > 0)
                                        <form action="{{ route('notifications.read-all') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-[10.5px] font-semibold text-azure-600 hover:text-azure-800">Tandai dibaca</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="max-h-[340px] divide-y divide-[#eef1f7] overflow-y-auto">
                                    @forelse(($headerNotifications ?? collect()) as $notification)
                                        <a href="{{ route('notifications.open', $notification->id) }}" class="flex gap-3 px-4 py-3.5 transition hover:bg-[#f7f8fc] {{ $notification->read_at ? '' : 'bg-azure-50/40' }}">
                                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#f3f5fa] text-slate-500">
                                                <x-icon :name="$notification->iconName()" class="h-4 w-4" />
                                            </div>
                                            <div class="min-w-0">
                                                <div class="truncate text-[11.5px] font-semibold text-slate-700">{{ $notification->title }}</div>
                                                <div class="mt-0.5 line-clamp-2 text-[10.5px] leading-relaxed text-slate-400">{{ $notification->message }}</div>
                                                <div class="mt-1 text-[9px] text-slate-300">{{ $notification->created_at->diffForHumans() }}</div>
                                            </div>
                                            @if(!$notification->read_at)
                                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-azure-500"></span>
                                            @endif
                                        </a>
                                    @empty
                                        <div class="px-4 py-10 text-center text-[11.5px] text-slate-400">Belum ada notifikasi.</div>
                                    @endforelse
                                </div>
                                <a href="{{ route('notifications.index') }}" class="block border-t border-[#eef1f7] bg-[#f8fafc] px-4 py-3 text-center text-[11px] font-semibold text-brand-900 transition hover:bg-[#f3f5fa]">
                                    Lihat semua
                                </a>
                            </div>
                        </div>

                        <div class="mx-1 h-6 w-px bg-[#e7eaf2]"></div>

                        <div class="relative" @click.outside="userMenu = false">
                            <button type="button" class="flex items-center gap-2 rounded-xl p-1.5 pr-2 transition hover:bg-[#f3f5fa]" @click="userMenu = !userMenu" :aria-expanded="userMenu" aria-haspopup="true">
                                <x-avatar :user="auth()->user()" size="sm" />
                                <div class="hidden text-left xl:block">
                                    <div class="max-w-[130px] truncate text-[11.5px] font-semibold text-slate-700">{{ auth()->user()->name }}</div>
                                    <div class="mt-0.5 text-[9px] text-slate-400">{{ auth()->user()->roleLabel() }}</div>
                                </div>
                                <x-icon name="chevron-down" class="hidden h-3.5 w-3.5 text-slate-400 xl:block" />
                            </button>

                            <div
                                x-cloak
                                x-show="userMenu"
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="absolute right-0 top-11 z-50 w-60 overflow-hidden rounded-2xl border border-[#e5e9f2] bg-white shadow-pop"
                            >
                                <div class="border-b border-[#eef1f7] px-4 py-4">
                                    <div class="text-[12.5px] font-extrabold text-brand-900">{{ auth()->user()->name }}</div>
                                    <div class="mt-0.5 truncate text-[10.5px] text-slate-400">{{ auth()->user()->email }}</div>
                                    <div class="mt-2 inline-flex rounded-md bg-azure-50 px-2 py-1 text-[9px] font-bold uppercase tracking-wide text-azure-700">{{ auth()->user()->roleLabel() }}</div>
                                </div>
                                <div class="p-1.5">
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-[11.5px] font-semibold text-slate-600 transition hover:bg-[#f7f8fc] hover:text-brand-900">
                                        <x-icon name="user" class="h-4 w-4 text-slate-400" /> Profil
                                    </a>
                                    <a href="{{ route('notifications.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-[11.5px] font-semibold text-slate-600 transition hover:bg-[#f7f8fc] hover:text-brand-900">
                                        <x-icon name="bell" class="h-4 w-4 text-slate-400" /> Notifikasi
                                    </a>
                                    <form action="{{ route('logout') }}" method="POST" class="mt-1 border-t border-[#eef1f7] pt-1">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5 text-[11.5px] font-semibold text-rose-600 transition hover:bg-rose-50">
                                            <x-icon name="logout" class="h-4 w-4" /> Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main id="main-content" class="w-full flex-1 px-4 pb-28 pt-6 sm:px-6 lg:px-9 lg:pb-8 lg:pt-8">
                @include('partials.flash')
                @yield('content')
            </main>

            <footer class="border-t border-[#e7eaf2] bg-white">
                <div class="flex w-full flex-col gap-2 px-4 pt-4 pb-[calc(4.5rem+env(safe-area-inset-bottom))] text-[10.5px] text-slate-400 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-9 lg:pb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="text-[13px] font-extrabold tracking-[-0.03em] text-brand-900">SIAP</span>
                        <span>&copy; {{ now()->year }} {{ org_name() }}</span>
                    </div>
                    <div>Sistem Persetujuan Dokumen</div>
                </div>
            </footer>
        </div>
    </div>

    <nav class="mobile-tabbar" aria-label="Navigasi utama">
        <div class="mx-auto flex w-full max-w-lg">
            <a href="{{ route('dashboard') }}" class="mobile-tab {{ request()->routeIs('dashboard') ? 'active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <x-icon name="dashboard" />
                <span>Dasbor</span>
            </a>

            @php $requestsTabActive = request()->routeIs('requests.index', 'requests.show', 'requests.edit', 'requests.print-qr'); @endphp
            <a href="{{ route('requests.index') }}" class="mobile-tab {{ $requestsTabActive ? 'active' : '' }}" @if($requestsTabActive) aria-current="page" @endif>
                <x-icon name="file-text" />
                <span>Pengajuan</span>
            </a>

            @if(auth()->user()->isApprover())
                @php $tabPending = $topPending ?? 0; @endphp
                <a href="{{ route('approvals.index') }}" class="mobile-tab {{ request()->routeIs('approvals.*') ? 'active' : '' }}" @if(request()->routeIs('approvals.*')) aria-current="page" @endif>
                    <x-icon name="inbox" />
                    <span>Persetujuan</span>
                    @if($tabPending > 0)
                        <span class="mobile-tab-badge">{{ $tabPending > 9 ? '9+' : $tabPending }}</span>
                    @endif
                </a>
            @elseif(auth()->user()->hasPermission('create-request') || auth()->user()->isAdmin())
                <a href="{{ route('requests.create') }}" class="mobile-tab {{ request()->routeIs('requests.create') ? 'active' : '' }}" @if(request()->routeIs('requests.create')) aria-current="page" @endif>
                    <x-icon name="plus" />
                    <span>Buat</span>
                </a>
            @else
                <a href="{{ route('documents.approved') }}" class="mobile-tab {{ request()->routeIs('documents.approved') ? 'active' : '' }}" @if(request()->routeIs('documents.approved')) aria-current="page" @endif>
                    <x-icon name="file-check" />
                    <span>Arsip</span>
                </a>
            @endif

            <a href="{{ route('notifications.index') }}" class="mobile-tab {{ request()->routeIs('notifications.*') ? 'active' : '' }}" @if(request()->routeIs('notifications.*')) aria-current="page" @endif>
                <x-icon name="bell" />
                <span>Notifikasi</span>
                @if(($headerUnread ?? 0) > 0)
                    <span class="mobile-tab-badge">{{ $headerUnread > 9 ? '9+' : $headerUnread }}</span>
                @endif
            </a>

            <a href="{{ route('profile.edit') }}" class="mobile-tab {{ request()->routeIs('profile.*') ? 'active' : '' }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>
                <x-icon name="user" />
                <span>Profil</span>
            </a>
        </div>
    </nav>

    @stack('modals')
    @stack('scripts')
</body>
</html>
