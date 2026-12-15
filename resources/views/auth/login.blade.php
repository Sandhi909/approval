<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#061426">
    <title>Masuk · SIAP</title>
    <link rel="icon" type="image/png" href="{{ asset('images/siap-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/siap-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(18px) scale(0.985); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes floatSlow {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50%      { transform: translate3d(0, -26px, 0); }
        }
        .animate-card-in { animation: cardIn 0.65s cubic-bezier(0.22, 0.68, 0.35, 1) both; }
        .float-slow { animation: floatSlow 16s ease-in-out infinite; }
        .float-slow-delayed { animation: floatSlow 22s ease-in-out infinite; animation-delay: -7s; }
        @media (prefers-reduced-motion: reduce) {
            .animate-card-in, .float-slow, .float-slow-delayed { animation: none; }
        }
    </style>
</head>
<body class="flex min-h-[100dvh] items-center justify-center overflow-x-hidden bg-brand-950 px-4 py-5 font-sans antialiased sm:px-6 sm:py-10">

<!-- Background: layered navy, spotlight, fine grid, floating orbs, geometric rings -->
<div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
    <!-- Base gradient -->
    <div class="absolute inset-0" style="background: radial-gradient(135% 115% at 50% -10%, #12375f 0%, #0b2545 36%, #071a2f 68%, #050f1d 100%);"></div>

    <!-- Spotlight behind the card -->
    <div class="absolute left-1/2 top-1/2 h-[560px] w-[860px] max-w-[150vw] -translate-x-1/2 -translate-y-1/2 rounded-full blur-2xl" style="background: radial-gradient(closest-side, rgba(47,107,255,0.16), rgba(47,107,255,0.04) 55%, transparent 100%);"></div>

    <!-- Floating orbs for depth -->
    <div class="float-slow absolute -left-24 top-1/4 h-72 w-72 rounded-full bg-azure-500/10 blur-3xl"></div>
    <div class="float-slow-delayed absolute -right-20 bottom-1/4 h-80 w-80 rounded-full bg-gold-500/8 blur-3xl"></div>

    <!-- Fine square grid, faded toward the edges -->
    <div class="absolute inset-0 opacity-[0.045]" style="background-image: linear-gradient(to right, rgba(255,255,255,0.55) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.55) 1px, transparent 1px); background-size: 64px 64px; -webkit-mask-image: radial-gradient(ellipse at center, black 25%, transparent 78%); mask-image: radial-gradient(ellipse at center, black 25%, transparent 78%);"></div>

    <!-- Geometric rings -->
    <div class="absolute -left-32 -top-40 h-[420px] w-[420px] rounded-full border border-azure-400/6"></div>
    <div class="absolute -right-40 top-1/3 h-[360px] w-[360px] rounded-full border border-azure-400/5"></div>
    <div class="absolute -bottom-44 left-1/4 h-[440px] w-[440px] rounded-full border border-gold-400/5"></div>

    <!-- Soft vignette -->
    <div class="absolute inset-0" style="background: radial-gradient(ellipse at center, transparent 45%, rgba(3,10,20,0.55) 100%);"></div>
</div>

<main class="w-full max-w-[400px] animate-card-in" x-data="{ showPassword: false, loading: false }">

    <!-- Brand -->
    <div class="mb-8 flex justify-center">
        <x-brand variant="light" size="xl" />
    </div>

    <!-- Card -->
    <section class="relative overflow-hidden rounded-[22px] border border-slate-200/70 bg-white p-6 shadow-[0_24px_70px_-24px_rgba(2,10,22,0.8),0_2px_8px_rgba(2,10,22,0.28)] sm:p-9">

        <!-- Top accent hairline -->
        <span class="pointer-events-none absolute inset-x-9 top-0 h-px bg-gradient-to-r from-transparent via-azure-500/60 to-transparent" aria-hidden="true"></span>

        <!-- Header -->
        <div class="mb-7 text-center">
            <h1 class="text-[25px] font-extrabold leading-tight tracking-[-0.03em] text-brand-900">Selamat Datang</h1>
            <p class="mt-2 text-sm font-medium leading-relaxed text-slate-500">Silakan masuk ke akun Anda</p>
        </div>

        <!-- Error -->
        @if($errors->any())
            <div class="mb-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3">
                <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" />
                <p class="text-[13px] font-medium leading-relaxed text-rose-700">{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Email -->
            <div class="space-y-2">
                <label for="email" class="block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Email</label>
                <div class="group relative">
                    <x-icon name="mail" class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400 transition-colors duration-200 group-focus-within:text-azure-500" />
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        :disabled="loading"
                        autocomplete="username"
                        inputmode="email"
                        autocapitalize="none"
                        spellcheck="false"
                        enterkeyhint="next"
                        required
                        placeholder="nama@perusahaan.co.id"
                        class="input h-12 w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-11 pr-4 text-base font-medium text-slate-800 shadow-none transition-all duration-200 placeholder:font-normal placeholder:text-slate-400 hover:border-slate-300 hover:bg-slate-50 focus:border-azure-500 focus:bg-white focus:ring-4 focus:ring-azure-100/50 disabled:cursor-not-allowed disabled:opacity-50 @error('email') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                    >
                </div>
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Password</label>
                <div class="group relative">
                    <x-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400 transition-colors duration-200 group-focus-within:text-azure-500" />
                    <input
                        id="password"
                        type="password"
                        name="password"
                        :disabled="loading"
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="current-password"
                        enterkeyhint="go"
                        required
                        placeholder="••••••••••••"
                        class="input h-12 w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-11 pr-12 text-base font-medium text-slate-800 shadow-none transition-all duration-200 placeholder:font-normal placeholder:text-slate-400 hover:border-slate-300 hover:bg-slate-50 focus:border-azure-500 focus:bg-white focus:ring-4 focus:ring-azure-100/50 disabled:cursor-not-allowed disabled:opacity-50 @error('password') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :disabled="loading"
                        :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                        :aria-pressed="showPassword ? 'true' : 'false'"
                        class="absolute right-1.5 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-[9px] text-slate-400 transition-colors duration-150 hover:bg-slate-200/50 hover:text-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-azure-300 disabled:opacity-50"
                    >
                        <x-icon name="eye" class="h-[18px] w-[18px]" x-show="!showPassword" />
                        <x-icon name="eye-off" class="h-[18px] w-[18px]" x-show="showPassword" x-cloak />
                    </button>
                </div>
            </div>

            <!-- Remember -->
            <div class="flex items-center gap-2.5">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    :disabled="loading"
                    class="checkbox h-[18px] w-[18px] cursor-pointer rounded-[5px] border-slate-300 text-brand-900 transition-colors duration-150 hover:border-azure-400 focus:ring-2 focus:ring-azure-200 focus:ring-offset-0 disabled:opacity-50"
                >
                <label for="remember" class="cursor-pointer select-none text-[13px] font-medium text-slate-600">Ingat saya</label>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                :disabled="loading"
                class="group btn relative mt-1 h-12 w-full overflow-hidden rounded-xl border border-brand-950/70 bg-[linear-gradient(180deg,#17315b_0%,#0b1e38_55%,#081627_100%)] text-[15px] font-semibold text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.12),0_12px_28px_-14px_rgba(3,12,26,0.9)] transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-[linear-gradient(180deg,#1b3a6b_0%,#0e2542_55%,#0a1b30_100%)] hover:shadow-[inset_0_1px_0_rgba(255,255,255,0.16),0_18px_36px_-14px_rgba(3,12,26,0.95),0_0_0_1px_rgba(92,140,255,0.22)] active:translate-y-0 active:shadow-[inset_0_1px_0_rgba(255,255,255,0.1),0_8px_18px_-12px_rgba(3,12,26,0.9)] disabled:opacity-70"
            >
                <span :hidden="loading" class="flex items-center justify-center gap-2">
                    Masuk
                    <x-icon name="arrow-right" class="h-[18px] w-[18px] transition-transform duration-200 group-hover:translate-x-0.5" />
                </span>
                <span x-show="loading" x-cloak class="flex items-center justify-center gap-2">
                    <svg class="h-[18px] w-[18px] animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memproses...</span>
                </span>
            </button>
        </form>
    </section>

    <!-- Copyright -->
    <p class="mt-8 text-center text-[11px] font-medium tracking-[0.02em] text-white/60">&copy; {{ now()->year }} {{ org_name() }}</p>

</main>

</body>
</html>
