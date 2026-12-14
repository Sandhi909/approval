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
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-16px); }
        }
        @keyframes shimmer {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 1; }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out; }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .loading-spinner {
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="min-h-[100dvh] bg-[#f3f5fa] font-sans antialiased overflow-x-hidden">

<div class="flex min-h-[100dvh] flex-col lg:flex-row">

    <!-- Panel kiri: Branding (desktop only) -->
    <div class="hidden lg:flex lg:w-[48%] lg:flex-col lg:justify-between relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950">
        <!-- Background elements -->
        <div class="absolute inset-0 opacity-50">
            <div class="absolute -top-40 -left-40 h-96 w-96 rounded-full bg-azure-500/20 blur-3xl"></div>
            <div class="absolute top-1/2 -right-32 h-96 w-96 rounded-full bg-gold-500/15 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-azure-400/10 blur-3xl"></div>
        </div>

        <!-- Grid pattern -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 1px); background-size: 50px 50px;"></div>

        <!-- Content -->
        <div class="relative z-10 p-12 xl:p-16">
            <x-brand variant="light" size="lg" />
        </div>

        <div class="relative z-10 px-12 xl:px-16 pb-16">
            <h1 class="text-5xl font-black leading-[1.1] tracking-[-0.03em] text-white mb-6">
                Kelola persetujuan dokumen dengan sistem terpercaya
            </h1>
            <div class="flex items-center gap-3">
                <div class="flex -space-x-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-azure-400 text-xs font-bold text-white">S</div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gold-500 text-xs font-bold text-white">I</div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white border border-white/20">A</div>
                </div>
                <span class="text-sm font-medium text-white/60">Sistem yang digunakan ribuan pengguna</span>
            </div>
        </div>

        <div class="relative z-10 px-12 xl:px-16 pb-12 border-t border-white/10">
            <span class="text-xs font-bold uppercase tracking-widest text-white/40">{{ org_name() }}</span>
            <p class="mt-2 text-xs text-white/50">&copy; {{ now()->year }} Semua hak dilindungi</p>
        </div>
    </div>

    <!-- Panel kanan: Form -->
    <div class="flex flex-1 flex-col lg:items-center lg:justify-center">

        <!-- Mobile hero -->
        <div class="relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 px-5 pt-[calc(env(safe-area-inset-top)+1.5rem)] pb-8 lg:hidden">
            <div class="absolute inset-0">
                <div class="absolute -top-20 -right-20 h-40 w-40 rounded-full bg-azure-500/15 blur-2xl"></div>
                <div class="absolute -bottom-16 -left-16 h-40 w-40 rounded-full bg-gold-500/10 blur-2xl"></div>
            </div>
            <div class="relative z-10 flex flex-col items-center text-center">
                <x-brand variant="light" size="md" />
                <h1 class="mt-5 text-3xl font-black tracking-[-0.03em] text-white">Masuk</h1>
            </div>
        </div>

        <!-- Form section -->
        <div class="w-full max-w-[460px] flex-1 flex flex-col justify-center px-5 py-8 sm:px-6 lg:px-0 lg:py-0 pb-[calc(env(safe-area-inset-bottom)+2rem)] lg:pb-0"
             x-data="{ showPassword: false, email: @js(old('email', '')), password: '', loading: false }">

            <div class="animate-fade-in-up">
                <!-- Desktop logo (hidden on mobile) -->
                <div class="hidden lg:flex lg:justify-center lg:mb-8">
                    <div>
                        <div class="text-sm font-bold uppercase tracking-widest text-slate-400 text-center mb-2">Masuk ke SIAP</div>
                        <h2 class="text-3xl font-black tracking-[-0.03em] text-brand-900 text-center">Selamat datang</h2>
                    </div>
                </div>

                <!-- Card -->
                <div class="rounded-[20px] border border-[#e5e9f2] bg-white shadow-pop p-8 sm:p-10">

                    <!-- Error -->
                    @if($errors->any())
                        <div class="mb-6 flex items-start gap-3 rounded-[14px] border border-rose-200 bg-rose-50 px-4 py-3.5">
                            <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" />
                            <div class="text-[13px] font-medium leading-relaxed text-rose-700">{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div class="space-y-2">
                            <label for="email" class="block text-xs font-bold uppercase tracking-[0.08em] text-slate-600">Email</label>
                            <div class="relative group">
                                <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-500 transition" />
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    x-model="email"
                                    :disabled="loading"
                                    autocomplete="username"
                                    inputmode="email"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    enterkeyhint="next"
                                    required
                                    placeholder="nama@perusahaan.co.id"
                                    class="input h-12 w-full pl-12 pr-4 text-base bg-slate-50 border-[#dde3ee] focus:bg-white focus:border-brand-400 focus:ring-4 focus:ring-brand-100 disabled:opacity-50 disabled:cursor-not-allowed @error('email') border-rose-300 @enderror"
                                >
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="space-y-2">
                            <label for="password" class="block text-xs font-bold uppercase tracking-[0.08em] text-slate-600">Password</label>
                            <div class="relative group">
                                <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-500 transition" />
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    x-model="password"
                                    :disabled="loading"
                                    :type="showPassword ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    enterkeyhint="go"
                                    required
                                    placeholder="••••••••••••"
                                    class="input h-12 w-full pl-12 pr-14 text-base bg-slate-50 border-[#dde3ee] focus:bg-white focus:border-brand-400 focus:ring-4 focus:ring-brand-100 disabled:opacity-50 disabled:cursor-not-allowed @error('password') border-rose-300 @enderror"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    :disabled="loading"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all disabled:opacity-50"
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
                                class="checkbox h-4 w-4 rounded border-[#dde3ee] text-brand-900 cursor-pointer disabled:opacity-50"
                            >
                            <label for="remember" class="cursor-pointer text-sm font-medium text-slate-600 select-none">Ingat saya</label>
                        </div>

                        <!-- Submit button -->
                        <button 
                            type="submit"
                            :disabled="loading"
                            class="btn btn-primary h-12 w-full text-base font-semibold mt-6 disabled:opacity-75 disabled:cursor-wait relative overflow-hidden"
                        >
                            <span :hidden="loading" class="flex items-center justify-center gap-2">
                                Masuk
                                <x-icon name="arrow-right" class="h-5 w-5" />
                            </span>
                            <span x-show="loading" class="flex items-center justify-center gap-2">
                                <div class="h-5 w-5 rounded-full loading-spinner"></div>
                                <span>Memproses...</span>
                            </span>
                        </button>
                    </form>

                    <!-- Footer -->
                    <div class="mt-6 pt-6 border-t border-[#eef1f7] text-center">
                        <p class="text-xs text-slate-400">Versi 1.0.0 • Sistem Informasi Approval</p>
                    </div>

                </div>
            </div>

            <!-- Mobile bottom info -->
            <div class="mt-6 text-center text-xs text-slate-400 lg:hidden">
                <p>&copy; {{ now()->year }} {{ org_name() }}</p>
            </div>
        </div>
    </div>

</div>

</body>
</html>