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
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-fade-in-up { animation: fadeInUp 0.5s ease-out; }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
    </style>
</head>
<body class="min-h-[100dvh] flex items-center justify-center font-sans antialiased overflow-x-hidden p-4 sm:p-8 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950 animate-fade-in">

<!-- Background with refined layered gradient, subtle grid, geometric circles, and focused glow -->
<div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden">
    <!-- Base gradient: deeper navy with subtle shifts -->
    <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-900 via-[#0a1f3a] to-brand-950"></div>
    
    <!-- Subtle vignette for depth -->
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-brand-950/50"></div>
    
    <!-- Focused radial glow centered on card area -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/3 w-[700px] h-[500px] rounded-full bg-gradient-radial from-azure-500/8 via-azure-400/3 to-transparent blur-3xl pointer-events-none"></div>
    
    <!-- Secondary soft glow bottom-right -->
    <div class="absolute bottom-0 right-0 w-[500px] h-[400px] rounded-full bg-gradient-radial from-gold-500/5 to-transparent blur-3xl pointer-events-none"></div>
    
    <!-- Ultra-thin grid pattern -->
    <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.35) 0.75px, transparent 0.75px); background-size: 56px 56px;"></div>
    
    <!-- Large geometric circles - even more subtle -->
    <div class="absolute -top-40 -left-40 h-96 w-96 rounded-full border border-azure-400/5"></div>
    <div class="absolute top-1/3 -right-48 h-[280px] w-[280px] rounded-full border border-azure-500/4"></div>
    <div class="absolute -bottom-40 left-1/3 h-96 w-96 rounded-full border border-gold-400/4"></div>
    <div class="absolute bottom-1/4 right-1/4 h-[220px] w-[220px] rounded-full border border-azure-400/3"></div>
</div>

<div class="w-full max-w-[400px] animate-fade-in-up" x-data="{ showPassword: false, loading: false }">

    <!-- Logo -->
    <div class="flex justify-center mb-10">
        <x-brand variant="light" size="xl" />
    </div>

    <!-- Card -->
    <div class="rounded-[20px] border border-slate-200/60 bg-white/95 shadow-[0_2px_8px_-2px_rgba(11,30,56,0.08),0_12px_40px_-12px_rgba(11,30,56,0.18),0_0_0_1px_rgba(255,255,255,0.6)_inset] p-8 sm:p-10 backdrop-blur-sm">

        <!-- Header -->
        <div class="text-center mb-9">
            <h1 class="text-2xl font-bold text-brand-900 tracking-tight leading-tight">Selamat Datang</h1>
            <p class="mt-3 text-sm text-slate-500 font-medium leading-relaxed">Silakan masuk ke akun Anda</p>
        </div>

        <!-- Error -->
        @if($errors->any())
            <div class="mb-6 flex items-start gap-3 rounded-[12px] border border-rose-200 bg-rose-50 px-4 py-3">
                <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" />
                <p class="text-sm font-medium text-rose-700">{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Email -->
            <div class="space-y-2">
                <label for="email" class="block text-xs font-semibold uppercase tracking-[0.06em] text-slate-600">Email</label>
                <div class="relative group">
                    <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 group-focus-within:text-azure-500 transition-colors duration-200" />
                    <input
                        id="email"
                        type="email"
                        name="email"
                        :disabled="loading"
                        autocomplete="username"
                        inputmode="email"
                        autocapitalize="none"
                        spellcheck="false"
                        enterkeyhint="next"
                        required
                        placeholder="nama@perusahaan.co.id"
                        class="input h-12 w-full pl-12 pr-4 text-base bg-white border border-slate-200/80 rounded-[10px] hover:border-slate-300/80 focus:bg-white focus:border-azure-500 focus:ring-4 focus:ring-azure-100/40 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 @error('email') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                    >
                </div>
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="block text-xs font-semibold uppercase tracking-[0.06em] text-slate-600">Password</label>
                <div class="relative group">
                    <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 group-focus-within:text-azure-500 transition-colors duration-200" />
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
                        class="input h-12 w-full pl-12 pr-14 text-base bg-white border border-slate-200/80 rounded-[10px] hover:border-slate-300/80 focus:bg-white focus:border-azure-500 focus:ring-4 focus:ring-azure-100/40 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 @error('password') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :disabled="loading"
                        class="absolute right-2 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100/80 transition-all duration-150 disabled:opacity-50"
                        aria-label="Tampilkan password"
                    >
                        <x-icon name="eye" class="h-5 w-5" />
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
                    :disabled="loading"
                    class="checkbox h-4.5 w-4.5 rounded-[6px] border-slate-300/80 text-brand-900 focus:ring-2 focus:ring-azure-100/60 cursor-pointer disabled:opacity-50 transition-all duration-150 hover:border-azure-400/50"
                >
                <label for="remember" class="cursor-pointer text-sm font-medium text-slate-600 select-none">Ingat saya</label>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                :disabled="loading"
                class="btn btn-primary h-12 w-full text-base font-semibold mt-7 rounded-[10px] hover:shadow-[0_8px_24px_-6px_rgba(47,107,255,0.35),0_0_0_1px_rgba(47,107,255,0.15)] hover:bg-brand-900 hover:scale-[1.005] active:scale-[0.995] active:shadow-[0_4px_12px_-4px_rgba(47,107,255,0.3)] disabled:opacity-70 disabled:cursor-wait disabled:hover:shadow-none disabled:hover:scale-100 disabled:hover:bg-brand-800 transition-all duration-200 ease-out relative overflow-hidden"
            >
                <span :hidden="loading" class="flex items-center justify-center gap-2">
                    Masuk
                    <x-icon name="arrow-right" class="h-5 w-5 transition-transform duration-200 group-hover:translate-x-0.5" />
                </span>
                <span x-show="loading" class="flex items-center justify-center gap-2">
                    <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memproses...</span>
                </span>
            </button>
        </form>

    </div>

    <!-- Copyright -->
    <p class="mt-10 text-center text-xs text-white/55 font-medium tracking-wide">&copy; {{ now()->year }} {{ org_name() }}</p>

</div>

</body>
</html>