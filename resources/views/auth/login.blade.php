<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1f3a">
    <title>Masuk · SIAP</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 32 32%22><rect width=%2232%22 height=%2232%22 rx=%228%22 fill=%22%230b1f3a%22/><path d=%22M9 7h9l6 6v13H9z%22 fill=%22none%22 stroke=%22white%22 stroke-width=%221.6%22 stroke-linejoin=%22round%22/><path d=%22m12 19 3 3 5-6%22 fill=%22none%22 stroke=%22%235c8cff%22 stroke-width=%222%22 stroke-linecap=%22round%22/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-white font-sans">
    <div class="flex min-h-screen">
        {{-- Panel kiri: identitas --}}
        <div class="relative hidden w-[46%] max-w-[620px] shrink-0 overflow-hidden bg-brand-900 p-12 text-white lg:flex lg:flex-col xl:p-14">
            <div class="pointer-events-none absolute inset-0 opacity-[0.55]" style="background-image: radial-gradient(circle at 20% 12%, rgba(47,107,255,0.55), transparent 38%), radial-gradient(circle at 88% 92%, rgba(227,166,61,0.25), transparent 42%), linear-gradient(160deg, #12294a 0%, #0b1e38 55%, #061426 100%);"></div>
            <div class="pointer-events-none absolute -right-24 top-1/3 h-[420px] w-[420px] rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-10 top-1/3 h-[300px] w-[300px] rounded-full border border-white/[0.07]"></div>
            <div class="pointer-events-none absolute inset-0" style="background-image: linear-gradient(rgba(255,255,255,0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.035) 1px, transparent 1px); background-size: 64px 64px; mask-image: radial-gradient(circle at 30% 40%, black, transparent 70%);"></div>

            <div class="relative z-10">
                <x-brand variant="light" size="md" />
            </div>

            <div class="relative z-10 mt-auto">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.06] px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-azure-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-azure-400"></span>
                    Ruang kerja persetujuan
                </div>
                <h1 class="max-w-[15ch] text-[38px] font-extrabold leading-[1.08] tracking-[-0.045em] text-white xl:text-[44px]">
                    Setiap dokumen, satu jejak yang jelas.
                </h1>
                <p class="mt-5 max-w-[42ch] text-[13.5px] leading-relaxed text-white/70">
                    Ajukan, tinjau, dan verifikasi persetujuan dokumen internal dalam satu alur yang rapi dan dapat ditelusuri.
                </p>

                <div class="mt-10 grid max-w-md grid-cols-3 gap-3">
                    <div class="rounded-xl border border-white/10 bg-white/[0.05] p-3.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-azure-500/15 text-azure-300"><x-icon name="file-text" class="h-4 w-4" /></div>
                        <div class="mt-3 text-[11.5px] font-semibold text-white">Pengajuan</div>
                        <div class="mt-1 text-[9.5px] leading-snug text-white/55">Alur terstruktur</div>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/[0.05] p-3.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gold-400/15 text-gold-200"><x-icon name="shield" class="h-4 w-4" /></div>
                        <div class="mt-3 text-[11.5px] font-semibold text-white">Persetujuan</div>
                        <div class="mt-1 text-[9.5px] leading-snug text-white/55">Berbasis peran</div>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/[0.05] p-3.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent-500/20 text-accent-100"><x-icon name="qr-code" class="h-4 w-4" /></div>
                        <div class="mt-3 text-[11.5px] font-semibold text-white">Verifikasi</div>
                        <div class="mt-1 text-[9.5px] leading-snug text-white/55">QR unik</div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 mt-12 flex items-center gap-2 text-[10px] text-white/45">
                <span class="text-[12px] font-extrabold tracking-[-0.03em] text-white/70">SIAP</span>
                <span class="h-3 w-px bg-white/15"></span>
                <span>&copy; {{ now()->year }} {{ org_name() }}</span>
            </div>
        </div>

        {{-- Panel kanan: form --}}
        <div class="flex flex-1 items-center justify-center px-5 py-10 sm:px-8">
            <div class="w-full max-w-[400px]" x-data="{ showPassword: false, email: @js(old('email', '')), password: '' }">
                <div class="mb-8 flex justify-center lg:hidden">
                    <x-brand />
                </div>

                <div>
                    <h2 class="text-[27px] font-extrabold tracking-[-0.04em] text-brand-900">Selamat datang</h2>
                    <p class="mt-2 text-[12.5px] text-slate-500">Masuk dengan akun perusahaan Anda.</p>
                </div>

                @if($errors->any())
                    <div class="mt-6 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-3">
                        <x-icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-rose-500" />
                        <div class="text-[11.5px] font-medium leading-relaxed text-rose-700">{{ $errors->first() }}</div>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="mt-7 space-y-4">
                    @csrf
                    <div class="field">
                        <label for="email" class="field-label">Email</label>
                        <div class="relative">
                            <x-icon name="mail" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                id="email"
                                type="email"
                                name="email"
                                x-model="email"
                                autocomplete="username"
                                autofocus
                                required
                                placeholder="nama@perusahaan.co.id"
                                class="input h-11 pl-10 @error('email') input-error @enderror"
                            >
                        </div>
                    </div>

                    <div class="field">
                        <label for="password" class="field-label">Password</label>
                        <div class="relative">
                            <x-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                id="password"
                                type="password"
                                name="password"
                                x-model="password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan password"
                                class="input h-11 pl-10 pr-11 @error('password') input-error @enderror"
                            >
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-slate-600" aria-label="Tampilkan password">
                                <x-icon name="eye" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-center gap-2 text-[11.5px] font-medium text-slate-500">
                        <input type="checkbox" name="remember" value="1" class="checkbox">
                        Ingat saya
                    </label>

                    <button type="submit" class="btn btn-primary h-11 w-full">
                        Masuk
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </form>

                <div class="mt-9">
                    <div class="mb-3 flex items-center gap-3">
                        <div class="h-px flex-1 bg-[#eef1f7]"></div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.14em] text-slate-400">Akun demo</span>
                        <div class="h-px flex-1 bg-[#eef1f7]"></div>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="email = 'admin@siap.id'; password = 'password'" class="group rounded-xl border border-[#e7eaf2] p-2.5 text-left transition hover:border-azure-300 hover:bg-azure-50/50">
                            <div class="text-[10.5px] font-bold text-slate-700 group-hover:text-brand-900">Admin</div>
                            <div class="mt-0.5 truncate text-[8.5px] text-slate-400">admin@siap.id</div>
                        </button>
                        <button type="button" @click="email = 'alya@siap.id'; password = 'password'" class="group rounded-xl border border-[#e7eaf2] p-2.5 text-left transition hover:border-azure-300 hover:bg-azure-50/50">
                            <div class="text-[10.5px] font-bold text-slate-700 group-hover:text-brand-900">Requester</div>
                            <div class="mt-0.5 truncate text-[8.5px] text-slate-400">alya@siap.id</div>
                        </button>
                        <button type="button" @click="email = 'dewi@siap.id'; password = 'password'" class="group rounded-xl border border-[#e7eaf2] p-2.5 text-left transition hover:border-azure-300 hover:bg-azure-50/50">
                            <div class="text-[10.5px] font-bold text-slate-700 group-hover:text-brand-900">Approver</div>
                            <div class="mt-0.5 truncate text-[8.5px] text-slate-400">dewi@siap.id</div>
                        </button>
                    </div>
                    <p class="mt-3 text-center text-[9.5px] text-slate-400">Password semua akun demo: <span class="font-semibold text-slate-500">password</span></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
