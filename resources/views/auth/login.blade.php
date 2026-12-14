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
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(2deg); }
        }
    </style>
</head>
<body class="min-h-[100dvh] flex items-center justify-center bg-gradient-to-br from-brand-50 via-white to-gold-50 font-sans antialiased overflow-x-hidden p-4 sm:p-8">

<!-- Background orbs -->
<div class="fixed inset-0 -z-10 pointer-events-none">
    <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-brand-300/40 blur-3xl animate-float" style="animation-duration: 8s;"></div>
    <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-gold-300/40 blur-3xl animate-float" style="animation-duration: 10s; animation-delay: -2s;"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-[600px] w-[600px] rounded-full bg-brand-200/30 blur-3xl"></div>
</div>

<!-- Main card -->
<div class="w-full max-w-[420px] animate-fade-in-up" x-data="{ showPassword: false, email: @js(old('email', '')), password: '' }">

    <!-- Logo -->
    <div class="flex justify-center mb-8">
        <x-brand variant="dark" size="xl" />
    </div>

    <!-- Card -->
    <div class="rounded-3xl border border-slate-200 bg-white/90 backdrop-blur-xl shadow-[0_20px_60px_-12px_rgba(11,30,56,0.15)] p-8 sm:p-10">

        @if($errors->any())
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3">
                <x-icon name="alert-circle" class="h-5 w-5 shrink-0 text-rose-500" />
                <p class="text-sm font-medium text-rose-700">{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Email -->
            <div class="relative">
                <x-icon name="mail" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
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
                    placeholder="Email"
                    class="input h-12 w-full pl-12 pr-4 text-base bg-slate-50 border-slate-200 focus:bg-white focus:border-brand-400 focus:ring-2 focus:ring-brand-100 @error('email') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                >
            </div>

            <!-- Password -->
            <div class="relative">
                <x-icon name="lock" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input
                    id="password"
                    type="password"
                    name="password"
                    x-model="password"
                    :type="showPassword ? 'text' : 'password'"
                    autocomplete="current-password"
                    enterkeyhint="go"
                    required
                    placeholder="Password"
                    class="input h-12 w-full pl-12 pr-14 text-base bg-slate-50 border-slate-200 focus:bg-white focus:border-brand-400 focus:ring-2 focus:ring-brand-100 @error('password') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                >
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute right-3 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors"
                    aria-label="Tampilkan"
                >
                    <x-icon name="eye" class="h-5 w-5" />
                </button>
            </div>

            <!-- Remember -->
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="checkbox h-4.5 w-4.5 rounded border-slate-300 text-brand-600 focus:ring-2 focus:ring-brand-100">
                    <span class="text-sm font-medium text-slate-600">Ingat saya</span>
                </label>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary h-12 w-full text-base font-semibold mt-2">
                Masuk
                <x-icon name="arrow-right" class="ml-2 h-5 w-5" />
            </button>
        </form>

    </div>

</div>

</body>
</html>