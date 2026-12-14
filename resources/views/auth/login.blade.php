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
                <h1 class="max-w-[15ch] text-[38px] font-extrabold leading-[1.08] tracking-[-0.045em] text-white xl:text-[44px]">
                    Setiap dokumen, satu jejak yang jelas.
                </h1>
            </div>
        </div>

        {{-- Kolom kanan: hero singkat (mobile) + form --}}
        <div class="flex flex-1 flex-col lg:justify-center lg:px-8 lg:py-10">
            {{-- Hero mobile --}}
            <div class="relative overflow-hidden bg-brand-900 px-5 pb-16 pt-[calc(env(safe-area-inset-top)+1.25rem)] text-white lg:hidden">
                <div class="pointer-events-none absolute inset-0 opacity-80" style="background-image: radial-gradient(circle at 12% 0%, rgba(47,107,255,0.6), transparent 42%), radial-gradient(circle at 92% 100%, rgba(227,166,61,0.22), transparent 46%), linear-gradient(160deg, #12294a 0%, #0b1e38 58%, #061426 100%);"></div>
                <div class="pointer-events-none absolute -right-14 -top-12 h-52 w-52 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -left-16 bottom-2 h-40 w-40 rounded-full border border-white/[0.07]"></div>

                <div class="relative z-10">
                    <x-brand variant="light" size="md" />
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
                    </div>

                    @if($errors->any())
                        <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-3">
                            <x-icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-rose-500" />
                            <div class="text-[12px] font-medium leading-relaxed text-rose-700">{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="email" class="sr-only">Email</label>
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

                        <div>
                            <label for="password" class="sr-only">Password</label>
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
                </div>
            </div>
        </div>
    </div>
</body>
</html>
