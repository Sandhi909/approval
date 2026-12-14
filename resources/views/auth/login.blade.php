<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1f3a">
    <title>Masuk · SIAP</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 32 32%22><rect width=%2232%22 height=%2232%22 rx=%228%22 fill=%22%230b1f3a%22/><path d=%22M9 7h9l6 6v13H9z%22 fill=%22none%22 stroke=%22white%22 stroke-width=%221.6%22 stroke-linejoin=%22round%22/><path d=%22m12 19 3 3 5-6%22 fill=%22none%22 stroke=%22%235c8cff%22 stroke-width=%222%22 stroke-linecap=%22round%22/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full overflow-x-hidden bg-[#f5f7fb] font-sans antialiased">
    <div class="flex min-h-[100dvh] flex-col lg:flex-row">
        {{-- Panel kiri: identitas (desktop) --}}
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

        {{-- Kolom kanan: hero singkat (mobile) + form --}}
        <div class="flex flex-1 flex-col lg:justify-center lg:px-8 lg:py-10">
            {{-- Hero mobile: memberi identitas visual dan tidak memakan tinggi berlebih --}}
            <div class="relative overflow-hidden bg-brand-900 px-5 pb-20 pt-[calc(env(safe-area-inset-top)+1.25rem)] text-white lg:hidden">
                <div class="pointer-events-none absolute inset-0 opacity-80" style="background-image: radial-gradient(circle at 12% 0%, rgba(47,107,255,0.6), transparent 42%), radial-gradient(circle at 92% 100%, rgba(227,166,61,0.22), transparent 46%), linear-gradient(160deg, #12294a 0%, #0b1e38 58%, #061426 100%);"></div>
                <div class="pointer-events-none absolute -right-14 -top-12 h-52 w-52 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -left-16 bottom-2 h-40 w-40 rounded-full border border-white/[0.07]"></div>

                <div class="relative z-10">
                    <x-brand variant="light" size="md" />
                    <h1 class="mt-5 max-w-[19ch] text-[23px] font-extrabold leading-[1.15] tracking-[-0.04em] text-white">
                        Setiap dokumen, satu jejak yang jelas.
                    </h1>
                    <p class="mt-2 max-w-[32ch] text-[12px] leading-relaxed text-white/65">
                        Ajukan, tinjau, dan verifikasi persetujuan dalam satu alur yang rapi.
                    </p>
                </div>
            </div>

            {{-- Kartu form: menumpuk di atas hero pada mobile, polos di desktop --}}
            <div class="relative z-10 -mt-12 w-full px-4 pb-[calc(env(safe-area-inset-bottom)+1.5rem)] sm:px-6 lg:mt-0 lg:px-0 lg:pb-0">
                <div
                    class="mx-auto w-full max-w-[400px] rounded-[22px] border border-[#e8ecf4] bg-white p-5 shadow-[0_24px_60px_-32px_rgba(11,30,56,0.4)] sm:p-7 lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none"
                    x-data="{ showPassword: false, email: @js(old('email', '')), password: '' }"
                >
                    <div class="mb-6 lg:mb-8">
                        <h2 class="text-[24px] font-extrabold tracking-[-0.04em] text-brand-900 sm:text-[27px]">Selamat datang</h2>
                        <p class="mt-1.5 text-[12.5px] leading-relaxed text-slate-500">Masuk dengan akun perusahaan Anda.</p>
                    </div>

                    @if($errors->any())
                        <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-3">
                            <x-icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-rose-500" />
                            <div class="text-[12px] font-medium leading-relaxed text-rose-700">{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="field">
                            <label for="email" class="field-label">Email</label>
                            <div class="relative">
                                <x-icon name="mail" class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" />
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    x-model="email"
                                    autocomplete="username"
                                    inputmode="email"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    enterkeyhint="next"
                                    required
                                    placeholder="nama@perusahaan.co.id"
                                    class="input h-12 pl-11 @error('email') input-error @enderror"
                                >
                            </div>
                        </div>

                        <div class="field">
                            <label for="password" class="field-label">Password</label>
                            <div class="relative">
                                <x-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" />
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    x-model="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    enterkeyhint="go"
                                    required
                                    placeholder="Masukkan password"
                                    class="input h-12 pl-11 pr-12 @error('password') input-error @enderror"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-1.5 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 active:bg-slate-100"
                                    aria-label="Tampilkan password"
                                    :aria-pressed="showPassword"
                                >
                                    <x-icon name="eye" class="h-[18px] w-[18px]" />
                                </button>
                            </div>
                        </div>

                        <label class="flex min-h-11 cursor-pointer select-none items-center gap-2.5 text-[12.5px] font-medium text-slate-500">
                            <input type="checkbox" name="remember" value="1" class="checkbox h-[18px] w-[18px] rounded-[5px]">
                            Ingat saya
                        </label>

                        <button type="submit" class="btn btn-primary h-12 w-full text-[13px]">
                            Masuk
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </form>

                    <div class="mt-6 flex items-center justify-center gap-1.5 text-[10px] text-slate-400 lg:hidden">
                        <x-icon name="shield" class="h-3 w-3" />
                        <span>Akses aman dan terenkripsi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
