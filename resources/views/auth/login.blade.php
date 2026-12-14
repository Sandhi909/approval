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
<body class="min-h-full overflow-x-hidden bg-[#f5f7fb] font-sans antialiased">

<div class="flex min-h-[100dvh] flex-col lg:flex-row">

    {{-- Panel kiri: identitas desktop --}}
    <div class="relative hidden w-[46%] max-w-[620px] shrink-0 overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-700 p-12 lg:flex lg:flex-col xl:p-14">
        <div class="pointer-events-none absolute inset-0" style="background-image: radial-gradient(circle at 20% 12%, rgba(47,107,255,0.55), transparent 38%), radial-gradient(circle at 88% 92%, rgba(227,166,61,0.25), transparent 42%), linear-gradient(160deg, #12294a 0%, #0b1e38 55%, #061426 100%);"></div>
        <div class="pointer-events-none absolute -right-24 top-1/3 h-[420px] w-[420px] rounded-full border border-white/10 opacity-30"></div>
        <div class="pointer-events-none absolute -right-10 top-1/3 h-[300px] w-[300px] rounded-full border border-white/[0.07] opacity-20"></div>
        <div class="pointer-events-none absolute inset-0" style="background-image: linear-gradient(rgba(255,255,255,0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.035) 1px, transparent 1px); background-size: 64px 64px; mask-image: radial-gradient(circle at 30% 40%, black, transparent 70%);"></div>

        <div class="relative z-10 flex items-center justify-center h-28">
            <x-brand variant="light" size="md" class="scale-110"/>
        </div>

        <div class="relative z-10 mt-10 text-white">
            <h1 class="text-3xl font-extrabold leading-[1.1] tracking-[-0.04em] xl:text-4xl">
                Setiap dokumen, satu jejak yang jelas
            </h1>
            <p class="mt-2 text-slate-400/70 text-sm">Silakan masuk untuk melanjutkan</p>
        </div>
    </div>

    {{-- Kolom kanan: hero (mobile) + form --}}
    <div class="flex flex-1 flex-col lg:justify-center lg:px-8 lg:py-10">

        {{-- Hero mobile: brand + welcome --}}
        <div class="relative overflow-hidden bg-gradient-to-b from-brand-900 via-brand-800 to-brand-700 px-5 pb-12 pt-[calc(env(safe-area-inset-top)+1.25rem)] text-white lg:hidden">
            <div class="pointer-events-none absolute -right-14 -top-12 h-52 w-52 rounded-full border border-white/10 opacity-30"></div>
            <div class="pointer-events-none absolute -left-16 bottom-2 h-40 w-40 rounded-full border border-white/[0.07] opacity-20"></div>

            <div class="relative z-10 flex items-center justify-center mb-8">
                <x-brand variant="light" size="md" class="scale-110"/>
            </div>

            <div class="relative z-10 text-center">
                <h2 class="text-2xl font-extrabold tracking-[-0.04em] sm:text-3xl">Selamat datang</h2>
                <p class="mt-3 text-slate-400/70 text-base">Isikan kredensial Anda di bawah ini</p>
            </div>
        </div>

        {{-- Kartu form: polos di desktop, sedikit terangkat di mobile --}}
        <div class="relative z-10 w-full max-w-[440px] mx-auto px-4 pb-10 sm:px-6 lg:mt-0 lg:px-0 lg:pb-0">

            <div class="rounded-3xl border border-slate-200 bg-white p-8 sm:p-10 lg:border-0 lg:bg-transparent lg:p-6 lg:shadow-card shadow-[0_12px_40px_-16px_rgba(11,30,56,0.2)]">

                <div class="mb-10">
                    <h2 class="text-[24px] font-extrabold tracking-[-0.04em] text-brand-900 sm:text-[27px]">Selamat datang</h2>
                </div>

                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-5 py-3">
                        <x-icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-rose-500" />
                        <div class="text-[12px] font-medium leading-relaxed text-rose-700">{{ $errors->first() }}</div>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="space-y-5">

                    @csrf

                    <div>
                        <div class="relative">
                            <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-[19px] w-[19px] -translate-y-1/2 text-slate-400/60" />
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
                                class="input h-12 pl-13 @error('email') input-error @enderror w-full"
                            >
                        </div>
                    </div>

                    <div>
                        <div class="relative">
                            <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-[19px] w-[19px] -translate-y-1/2 text-slate-400/60" />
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
                                class="input h-12 pl-13 pr-12 @error('password') input-error @enderror w-full"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 active:bg-slate-100"
                                aria-label="Tampilkan password"
                                :aria-pressed="showPassword"
                            >
                                <x-icon name="eye" class="h-[19px] w-[19px]" />
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="remember" value="1" class="checkbox h-5 w-5 rounded border border-slate-400 focus:ring-2 focus:ring-brand-500 accent-current">
                        <span class="text-[13px] font-medium text-slate-700">Ingat saya</span>
                    </div>

                    <button type="submit" class="btn btn-primary h-12 w-full text-[14px] font-medium tracking-[-0.01em]">
                        Masuk
                        <x-icon name="arrow-right" class="h-5 w-5 ml-2" />
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>