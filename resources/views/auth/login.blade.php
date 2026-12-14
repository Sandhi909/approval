<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1f3a">
    <title>Masuk · SIAP</title>
    <link rel="icon" type="image/png" href="{{ asset('images/siap-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/siap-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full overflow-x-hidden bg-gradient-to-br from-slate-50 to-slate-100 font-sans antialiased">

<div class="flex min-h-[100dvh] flex-col lg:flex-row">

    {{-- Panel kiri desktop --}}
    <div class="relative hidden w-[46%] max-w-[620px] shrink-0 overflow-hidden bg-gradient-to-br from-brand-900 to-brand-800 p-12 lg:flex lg:flex-col lg:justify-between xl:p-16">
        <div class="pointer-events-none absolute inset-0 opacity-40" style="background: radial-gradient(circle at 15% 20%, rgba(47,107,255,0.4), transparent 50%), radial-gradient(circle at 85% 80%, rgba(227,166,61,0.2), transparent 50%);"></div>
        <div class="pointer-events-none absolute -right-32 top-1/4 h-96 w-96 rounded-full border border-white/[0.08]"></div>
        <div class="pointer-events-none absolute -left-20 bottom-1/4 h-80 w-80 rounded-full border border-white/[0.05]"></div>

        <div class="relative z-10">
            <x-brand variant="light" size="lg" />
        </div>

        <div class="relative z-10">
            <h1 class="max-w-[16ch] text-[42px] font-black leading-[1.05] tracking-[-0.045em] text-white">
                Setiap dokumen, satu jejak yang jelas
            </h1>
            <p class="mt-6 max-w-md text-[15px] leading-relaxed text-white/60">
                Kelola persetujuan dokumen internal dengan alur yang rapi, terstruktur, dan dapat ditelusuri.
            </p>
        </div>

        <div class="relative z-10 flex items-center gap-3 text-[11px] text-white/40">
            <span class="font-bold tracking-tight text-white/60">SIAP</span>
            <span class="h-3 w-px bg-white/20"></span>
            <span>&copy; {{ now()->year }} {{ org_name() }}</span>
        </div>
    </div>

    {{-- Panel kanan: form --}}
    <div class="flex flex-1 flex-col lg:items-center lg:justify-center lg:px-8 lg:py-10">

        {{-- Hero mobile kompak --}}
        <div class="relative overflow-hidden bg-gradient-to-br from-brand-900 to-brand-800 px-5 pb-8 pt-[calc(env(safe-area-inset-top)+1.5rem)] lg:hidden">
            <div class="pointer-events-none absolute inset-0 opacity-30" style="background: radial-gradient(circle at 20% 10%, rgba(47,107,255,0.4), transparent 50%);"></div>
            <div class="pointer-events-none absolute -right-20 -top-16 h-56 w-56 rounded-full border border-white/[0.08]"></div>

            <div class="relative z-10 flex flex-col items-center text-center">
                <x-brand variant="light" size="md" />
                <h1 class="mt-5 text-[26px] font-black tracking-[-0.04em] text-white">Masuk ke SIAP</h1>
                <p class="mt-2 text-[13px] text-white/60">Sistem Informasi Approval</p>
            </div>
        </div>

        {{-- Form card --}}
        <div class="relative -mt-6 w-full max-w-[440px] px-5 pb-[calc(env(safe-area-inset-bottom)+2rem)] sm:px-6 lg:mt-0 lg:px-0 lg:pb-0"
             x-data="{ showPassword: false, email: @js(old('email', '')), password: '' }">

            <div class="rounded-[24px] border border-slate-200/80 bg-white p-8 shadow-[0_20px_60px_-24px_rgba(11,30,56,0.25)] sm:p-10 lg:border-slate-200 lg:shadow-[0_8px_32px_-12px_rgba(11,30,56,0.12)]">

                <div class="mb-8 lg:mb-10">
                    <h2 class="hidden text-[28px] font-black tracking-[-0.04em] text-brand-900 lg:block">Masuk ke SIAP</h2>
                    <h2 class="text-[22px] font-black tracking-[-0.04em] text-brand-900 lg:hidden">Masuk</h2>
                </div>

                @if($errors->any())
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5">
                        <x-icon name="alert-circle" class="mt-0.5 h-[18px] w-[18px] shrink-0 text-rose-500" />
                        <div class="text-[13px] font-medium leading-relaxed text-rose-700">{{ $errors->first() }}</div>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-[13px] font-semibold text-slate-700">Email</label>
                        <div class="relative">
                            <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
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
                                class="input h-[52px] w-full pl-12 text-[15px] @error('email') input-error @enderror"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-[13px] font-semibold text-slate-700">Password</label>
                        <div class="relative">
                            <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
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
                                class="input h-[52px] w-full pl-12 pr-14 text-[15px] @error('password') input-error @enderror"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-2 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                                aria-label="Tampilkan password"
                                :aria-pressed="showPassword"
                            >
                                <x-icon name="eye" class="h-5 w-5" />
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 py-1">
                        <input type="checkbox" name="remember" value="1" class="checkbox h-[19px] w-[19px] rounded-md border-slate-300 text-brand-600 focus:ring-2 focus:ring-brand-500">
                        <label for="remember" class="cursor-pointer text-[13px] font-medium text-slate-600">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary h-[52px] w-full text-[15px] font-semibold">
                        Masuk
                        <x-icon name="arrow-right" class="ml-2 h-5 w-5" />
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>