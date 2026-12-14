<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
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
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body class="min-h-full overflow-x-hidden bg-white font-sans antialiased">

<div class="flex min-h-[100dvh] flex-col lg:flex-row">

    {{-- Panel kiri desktop --}}
    <div class="relative hidden w-[48%] shrink-0 overflow-hidden lg:flex lg:flex-col lg:justify-between">
        <div class="absolute inset-0 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950"></div>
        
        <div class="absolute inset-0">
            <div class="absolute -top-40 -left-40 h-80 w-80 rounded-full bg-azure-500/20 blur-3xl"></div>
            <div class="absolute top-1/2 -right-32 h-96 w-96 rounded-full bg-gold-500/10 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-azure-400/10 blur-3xl"></div>
        </div>

        <div class="relative z-10 p-12 xl:p-16">
            <x-brand variant="light" size="lg" />
        </div>

        <div class="relative z-10 px-12 xl:px-16 pb-16">
            <h1 class="text-[52px] font-black leading-[1.1] tracking-[-0.03em] text-white">
                Kelola dokumen dengan sistem yang rapi
            </h1>
        </div>
    </div>

    {{-- Panel kanan: form dan mobile hero --}}
    <div class="flex flex-1 flex-col lg:items-center lg:justify-center">

        {{-- Hero mobile --}}
        <div class="relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 px-5 pt-[calc(env(safe-area-inset-top)+1rem)] pb-10 lg:hidden">
            <div class="absolute inset-0">
                <div class="absolute -top-20 -right-20 h-40 w-40 rounded-full bg-azure-500/15 blur-2xl"></div>
                <div class="absolute -bottom-16 -left-16 h-40 w-40 rounded-full bg-gold-500/10 blur-2xl"></div>
            </div>
            <div class="relative z-10 flex flex-col items-center text-center">
                <x-brand variant="light" size="sm" />
                <h1 class="mt-6 text-[32px] font-black tracking-[-0.03em] text-white">Masuk</h1>
            </div>
        </div>

        {{-- Form container --}}
        <div class="w-full max-w-[460px] flex-1 flex flex-col justify-center px-5 py-8 sm:px-6 lg:px-8 lg:py-0 pb-[calc(env(safe-area-inset-bottom)+2rem)] lg:pb-0"
             x-data="{ showPassword: false, email: @js(old('email', '')), password: '' }">

            <div class="animate-fade-in-up">
                <div class="rounded-3xl border border-slate-200/50 bg-white/80 backdrop-blur-xl p-8 sm:p-10 shadow-[0_8px_32px_rgba(11,30,56,0.1)] lg:border-slate-200 lg:bg-white lg:shadow-[0_20px_60px_rgba(11,30,56,0.15)]">

                    <div class="mb-8">
                        <h2 class="text-[26px] lg:text-[32px] font-black tracking-[-0.03em] text-brand-900">Selamat datang</h2>
                    </div>

                    @if($errors->any())
                        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200/50 bg-rose-50/80 px-4 py-4">
                            <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" />
                            <div class="text-[13px] font-medium text-rose-700">{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <div x-data="{ focused: false }" class="space-y-2">
                            <label for="email" class="block text-[12px] font-bold text-slate-600">Email</label>
                            <div class="relative">
                                <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    x-model="email"
                                    @focus="focused = true"
                                    @blur="focused = false"
                                    autocomplete="username"
                                    inputmode="email"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    enterkeyhint="next"
                                    required
                                    placeholder="nama@perusahaan.co.id"
                                    class="input h-14 w-full pl-12 text-[15px] bg-slate-50/50 border-slate-200 focus:bg-white @error('email') input-error @enderror"
                                >
                            </div>
                        </div>

                        <div x-data="{ focused: false }" class="space-y-2">
                            <label for="password" class="block text-[12px] font-bold text-slate-600">Password</label>
                            <div class="relative">
                                <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    x-model="password"
                                    @focus="focused = true"
                                    @blur="focused = false"
                                    :type="showPassword ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    enterkeyhint="go"
                                    required
                                    placeholder="••••••••"
                                    class="input h-14 w-full pl-12 pr-14 text-[15px] bg-slate-50/50 border-slate-200 focus:bg-white @error('password') input-error @enderror"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100/50 transition-all"
                                    aria-label="Tampilkan"
                                >
                                    <x-icon name="eye" class="h-5 w-5" />
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <input 
                                type="checkbox" 
                                id="remember"
                                name="remember" 
                                value="1" 
                                class="checkbox h-5 w-5 rounded-lg border-slate-300 text-brand-600 cursor-pointer"
                            >
                            <label for="remember" class="cursor-pointer text-[13px] font-medium text-slate-600 select-none">
                                Ingat saya
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary h-14 w-full text-[14px] font-bold mt-8">
                            Masuk
                            <x-icon name="arrow-right" class="h-5 w-5" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>