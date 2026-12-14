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
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-24px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        .animate-slide-in-left {
            animation: slideInLeft 0.7s ease-out;
        }
        .input-focus-ring {
            @apply focus:ring-4 focus:ring-brand-100 focus:border-brand-400;
        }
    </style>
</head>
<body class="min-h-full overflow-x-hidden bg-white font-sans antialiased">

<div class="flex min-h-[100dvh] flex-col lg:flex-row">

    {{-- Panel kiri desktop dengan visual menarik --}}
    <div class="relative hidden w-[48%] shrink-0 overflow-hidden lg:flex lg:flex-col lg:justify-between">
        <!-- Gradient base -->
        <div class="absolute inset-0 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950"></div>
        
        <!-- Animated gradient orbs -->
        <div class="absolute inset-0">
            <div class="absolute -top-40 -left-40 h-80 w-80 rounded-full bg-azure-500/20 blur-3xl"></div>
            <div class="absolute top-1/2 -right-32 h-96 w-96 rounded-full bg-gold-500/10 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-azure-400/10 blur-3xl"></div>
        </div>

        <!-- Grid pattern overlay -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(0deg, transparent 24%, rgba(255,255,255,.05) 25%, rgba(255,255,255,.05) 26%, transparent 27%, transparent 74%, rgba(255,255,255,.05) 75%, rgba(255,255,255,.05) 76%, transparent 77%, transparent), linear-gradient(90deg, transparent 24%, rgba(255,255,255,.05) 25%, rgba(255,255,255,.05) 26%, transparent 27%, transparent 74%, rgba(255,255,255,.05) 75%, rgba(255,255,255,.05) 76%, transparent 77%, transparent); background-size: 50px 50px;"></div>

        <div class="relative z-10 p-12 xl:p-16">
            <div class="animate-slide-in-left">
                <x-brand variant="light" size="lg" />
            </div>
        </div>

        <div class="relative z-10 px-12 xl:px-16 pb-12">
            <div class="animate-fade-in-up" style="animation-delay: 0.1s">
                <h1 class="text-[52px] font-black leading-[1.1] tracking-[-0.03em] text-white">
                    Kelola persetujuan dokumen dengan percaya diri
                </h1>
                <p class="mt-8 max-w-lg text-[15px] leading-relaxed text-white/70">
                    SIAP membawa kejelasan dan struktur ke dalam setiap alur persetujuan. Kelola dokumen, lacak status, dan ambil keputusan dengan sistem yang rapi dan dapat ditelusuri.
                </p>
                <div class="mt-8 flex items-center gap-3">
                    <div class="flex -space-x-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-azure-400 text-xs font-bold text-white">S</div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gold-500 text-xs font-bold text-white">I</div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white border border-white/20">A</div>
                    </div>
                    <span class="text-[13px] font-medium text-white/60">Dipercaya oleh tim di seluruh organisasi</span>
                </div>
            </div>
        </div>

        <div class="relative z-10 px-12 xl:px-16 pb-12 border-t border-white/10">
            <div class="flex items-center justify-between">
                <div class="animate-fade-in-up" style="animation-delay: 0.2s">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-white/40">{{ org_name() }}</span>
                    <p class="mt-1 text-[12px] text-white/50">&copy; {{ now()->year }} Semua hak dilindungi</p>
                </div>
                <div class="text-right text-[11px] text-white/40">
                    <p>v1.0.0</p>
                </div>
            </div>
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
                <div class="inline-block rounded-2xl border border-white/10 bg-white/5 p-3 backdrop-blur-sm">
                    <x-brand variant="light" size="sm" />
                </div>
                <h1 class="mt-6 text-[32px] font-black tracking-[-0.03em] text-white">Masuk ke SIAP</h1>
                <p class="mt-2 text-[13px] text-white/60">Sistem Informasi Approval</p>
            </div>
        </div>

        {{-- Form container --}}
        <div class="w-full max-w-[460px] flex-1 flex flex-col justify-center px-5 py-8 sm:px-6 lg:px-8 lg:py-0 pb-[calc(env(safe-area-inset-bottom)+2rem)] lg:pb-0"
             x-data="{ showPassword: false, email: @js(old('email', '')), password: '', focused: false }">

            <div class="animate-fade-in-up" style="animation-delay: 0.1s">
                <!-- Form card dengan design premium -->
                <div class="rounded-3xl border border-slate-200/50 bg-white/80 backdrop-blur-xl p-8 sm:p-10 shadow-[0_8px_32px_rgba(11,30,56,0.1)] lg:border-slate-200 lg:bg-white lg:shadow-[0_20px_60px_rgba(11,30,56,0.15)]">

                    <!-- Header -->
                    <div class="mb-8 lg:mb-10">
                        <h2 class="text-[28px] lg:text-[32px] font-black tracking-[-0.03em] text-brand-900">Selamat datang</h2>
                        <p class="mt-2 text-[13px] text-slate-500">Masukkan kredensial Anda untuk melanjutkan</p>
                    </div>

                    <!-- Error message -->
                    @if($errors->any())
                        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200/50 bg-rose-50/80 backdrop-blur-sm px-4 py-4">
                            <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" />
                            <div class="text-[13px] font-medium leading-relaxed text-rose-700">{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <!-- Form -->
                    <form action="{{ route('login.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Email field -->
                        <div x-data="{ focused: false }" class="space-y-2">
                            <label for="email" class="block text-[12px] font-bold uppercase tracking-widest text-slate-600">Email Anda</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none transition-all"
                                     :class="focused ? 'text-brand-600' : 'text-slate-400'">
                                    <x-icon name="mail" class="h-5 w-5" />
                                </div>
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
                                    class="input h-14 w-full pl-12 pr-4 text-[15px] transition-all bg-slate-50/50 border-slate-200 focus:bg-white @error('email') input-error @enderror"
                                >
                            </div>
                        </div>

                        <!-- Password field -->
                        <div x-data="{ focused: false }" class="space-y-2">
                            <label for="password" class="block text-[12px] font-bold uppercase tracking-widest text-slate-600">Password</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none transition-all"
                                     :class="focused ? 'text-brand-600' : 'text-slate-400'">
                                    <x-icon name="lock" class="h-5 w-5" />
                                </div>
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
                                    class="input h-14 w-full pl-12 pr-14 text-[15px] transition-all bg-slate-50/50 border-slate-200 focus:bg-white @error('password') input-error @enderror"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100/50 transition-all"
                                    aria-label="Tampilkan password"
                                    :aria-pressed="showPassword"
                                >
                                    <x-icon name="eye" class="h-5 w-5" />
                                </button>
                            </div>
                        </div>

                        <!-- Remember me -->
                        <div class="flex items-center gap-3">
                            <input 
                                type="checkbox" 
                                id="remember"
                                name="remember" 
                                value="1" 
                                class="checkbox h-5 w-5 rounded-lg border-slate-300 text-brand-600 cursor-pointer"
                            >
                            <label for="remember" class="cursor-pointer text-[13px] font-medium text-slate-600 select-none">
                                Ingat saya di perangkat ini
                            </label>
                        </div>

                        <!-- Submit button -->
                        <button 
                            type="submit" 
                            class="btn btn-primary h-14 w-full text-[14px] font-bold tracking-wide mt-8 group relative overflow-hidden"
                        >
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                Masuk
                                <x-icon name="arrow-right" class="h-5 w-5 transition-transform group-hover:translate-x-1" />
                            </span>
                        </button>
                    </form>

                    <!-- Footer info -->
                    <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                        <p class="text-[11px] text-slate-400">
                            Versi <span class="font-semibold">1.0.0</span> • Sistem Informasi Approval
                        </p>
                    </div>
                </div>
            </div>

            <!-- Bottom safe area -->
            <div class="mt-6 text-center text-[11px] text-slate-400 lg:hidden">
                <p>&copy; {{ now()->year }} {{ org_name() }} • Semua hak dilindungi</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>