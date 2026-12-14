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

<!-- Background with grid pattern and geometric circles -->
<div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden">
    <!-- Grid pattern -->
    <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.3) 1px, transparent 1px); background-size: 60px 60px;"></div>
    
    <!-- Large geometric circles -->
    <div class="absolute -top-32 -left-32 h-80 w-80 rounded-full border border-azure-400/10"></div>
    <div class="absolute top-1/4 -right-40 h-96 w-96 rounded-full border border-azure-500/8"></div>
    <div class="absolute -bottom-32 left-1/3 h-80 w-80 rounded-full border border-gold-400/8"></div>
    
    <!-- Soft glow orbs -->
    <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-azure-500/8 blur-3xl"></div>
    <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-gold-500/5 blur-3xl"></div>
</div>

<div class="w-full max-w-[400px] animate-fade-in-up" x-data="{ showPassword: false, loading: false }">

    <!-- Logo -->
    <div class="flex justify-center mb-6">
        <x-brand variant="light" size="xl" />
    </div>

    <!-- Card -->
    <div class="rounded-[18px] border border-slate-200 bg-white shadow-[0_20px_50px_-20px_rgba(11,30,56,0.12)] p-8 sm:p-10">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-brand-900 tracking-tight">Selamat Datang</h1>
            <p class="mt-2 text-sm text-slate-500">Silakan masuk ke akun Anda</p>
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
                    <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 group-focus-within:text-azure-500 transition-colors" />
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
                        class="input h-12 w-full pl-12 pr-4 text-base bg-slate-50 border-slate-200 focus:bg-white focus:border-azure-400 focus:ring-4 focus:ring-azure-100 disabled:opacity-50 disabled:cursor-not-allowed @error('email') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                    >
                </div>
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="block text-xs font-semibold uppercase tracking-[0.06em] text-slate-600">Password</label>
                <div class="relative group">
                    <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 group-focus-within:text-azure-500 transition-colors" />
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
                        class="input h-12 w-full pl-12 pr-14 text-base bg-slate-50 border-slate-200 focus:bg-white focus:border-azure-400 focus:ring-4 focus:ring-azure-100 disabled:opacity-50 disabled:cursor-not-allowed @error('password') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :disabled="loading"
                        class="absolute right-2 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors disabled:opacity-50"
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
                    class="checkbox h-4 w-4 rounded border-slate-300 text-brand-900 focus:ring-2 focus:ring-azure-100 cursor-pointer disabled:opacity-50"
                >
                <label for="remember" class="cursor-pointer text-sm font-medium text-slate-600 select-none">Ingat saya</label>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                :disabled="loading"
                class="btn btn-primary h-12 w-full text-base font-semibold mt-6 hover:shadow-lg hover:scale-[1.02] disabled:opacity-75 disabled:cursor-wait disabled:hover:shadow-none disabled:hover:scale-100 transition-all duration-200 relative overflow-hidden"
            >
                <span :hidden="loading" class="flex items-center justify-center gap-2">
                    Masuk
                    <x-icon name="arrow-right" class="h-5 w-5" />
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
    <p class="mt-6 text-center text-xs text-white/60">&copy; {{ now()->year }} {{ org_name() }}</p>

</div>

</body>
</html>