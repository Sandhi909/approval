<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0b1f3a">
    <title>Verifikasi Tidak Ditemukan · SIAP</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 32 32%22><rect width=%2232%22 height=%2232%22 rx=%228%22 fill=%22%230b1f3a%22/><path d=%22M9 7h9l6 6v13H9z%22 fill=%22none%22 stroke=%22white%22 stroke-width=%221.6%22 stroke-linejoin=%22round%22/><path d=%22m12 19 3 3 5-6%22 fill=%22none%22 stroke=%22%235c8cff%22 stroke-width=%222%22 stroke-linecap=%22round%22/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#f3f5fa] font-sans">
    <div class="min-h-screen">
        <header class="border-b border-slate-200/70 bg-white">
            <div class="mx-auto flex w-full max-w-5xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <x-brand />
                <div class="flex items-center gap-2 rounded-full border border-slate-200 bg-[#f7f8fc] px-3 py-1.5 text-[10px] font-semibold text-slate-500">
                    <x-icon name="shield" class="h-3.5 w-3.5" />
                    Verifikasi Publik
                </div>
            </div>
        </header>

        <main class="mx-auto flex w-full max-w-2xl flex-col items-center px-4 py-12 sm:px-6 sm:py-20 lg:px-8">
            <div class="public-card w-full overflow-hidden">
                <div class="border-b border-slate-100 bg-white px-5 py-8 text-center sm:px-10">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-rose-600 text-white">
                        <x-icon name="alert-circle" class="h-7 w-7" />
                    </div>
                    <h1 class="mt-5 text-[22px] font-bold leading-tight tracking-[-0.03em] text-brand-900 sm:text-[26px]">Kode Verifikasi Tidak Ditemukan</h1>
                    <p class="mx-auto mt-2 max-w-md text-[12px] leading-relaxed text-slate-500">
                        Token tidak valid atau tidak terdaftar dalam sistem SIAP.
                    </p>
                </div>

                <div class="px-5 py-6 sm:px-10 sm:py-8">
                    <div class="rounded-xl border border-slate-200 bg-[#f3f5fa] p-4">
                        <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Token</div>
                        <div class="mt-1.5 break-all rounded-lg bg-white p-2.5 font-mono text-[10px] leading-relaxed text-slate-500 ring-1 ring-slate-200">{{ $token ?: '—' }}</div>
                    </div>

                    <div class="mt-5 space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-azure-600">
                                <x-icon name="scan" class="h-4 w-4" />
                            </div>
                            <div class="text-[11.5px] leading-relaxed text-slate-500">Pindai ulang QR Code secara utuh.</div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-azure-600">
                                <x-icon name="link" class="h-4 w-4" />
                            </div>
                            <div class="text-[11.5px] leading-relaxed text-slate-500">Gunakan tautan resmi dari sistem.</div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-azure-600">
                                <x-icon name="mail" class="h-4 w-4" />
                            </div>
                            <div class="text-[11.5px] leading-relaxed text-slate-500">Hubungi administrator bila masalah berlanjut.</div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50/60 p-4">
                        <div class="flex items-start gap-2.5">
                            <x-icon name="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" />
                            <div class="text-[10.5px] leading-relaxed text-amber-900/80">
                                Dokumen yang tidak dapat diverifikasi bukan bukti persetujuan yang sah.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('login') }}" class="mt-6 inline-flex items-center gap-2 text-[11.5px] font-semibold text-azure-600 transition hover:text-brand-900">
                <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke halaman masuk
            </a>

            <div class="mt-8 text-center text-[10px] text-slate-400">
                &copy; {{ now()->year }} {{ org_name() }} · SIAP
            </div>
        </main>
    </div>
</body>
</html>
