<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0b1f3a">
    <title>Verifikasi Dokumen · SIAP</title>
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

        <main class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
            @if($revoked)
                <div class="public-card overflow-hidden">
                    <div class="border-b border-rose-100 bg-rose-50/60 px-5 py-6 sm:px-8 sm:py-8">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rose-600 text-white">
                                <x-icon name="shield-off" class="h-6 w-6" />
                            </div>
                            <div class="min-w-0">
                                <h1 class="text-[22px] font-bold leading-tight tracking-[-0.03em] text-rose-900 sm:text-[26px]">Persetujuan Dokumen Dicabut</h1>
                                <p class="mt-1.5 max-w-2xl text-[12px] leading-relaxed text-rose-800/70">Dokumen ini tidak lagi berstatus disetujui.</p>
                            </div>
                        </div>
                    </div>
                    <div class="px-5 py-5 sm:px-8 sm:py-6">
                        <div class="rounded-xl border border-rose-200 bg-rose-50/40 p-4">
                            <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-rose-500">Alasan pencabutan</div>
                            <div class="mt-1.5 text-[12px] leading-relaxed text-rose-900">{{ $request->revocation_reason ?: 'Tidak ada alasan yang dicatat.' }}</div>
                            <div class="mt-2 text-[10px] text-rose-700/60">Dicabut {{ $request->revoked_at?->translatedFormat('d F Y, H:i') }} WIB</div>
                        </div>
                    </div>
                </div>
            @else
                <div class="public-card overflow-hidden">
                    <div class="border-b border-emerald-100 bg-emerald-50/50 px-5 py-6 sm:px-8 sm:py-8">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white">
                                <x-icon name="check-circle" class="h-6 w-6" />
                            </div>
                            <div class="min-w-0">
                                <h1 class="text-[22px] font-bold leading-tight tracking-[-0.03em] text-emerald-950 sm:text-[26px]">Dokumen Terverifikasi</h1>
                                <p class="mt-1.5 max-w-2xl text-[12px] leading-relaxed text-emerald-800/70">Tercatat dan disetujui secara elektronik di sistem SIAP.</p>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-6 sm:px-8 sm:py-8">
                        <div class="border-b border-slate-100 pb-6">
                            <h2 class="max-w-3xl text-[18px] font-bold leading-snug tracking-[-0.02em] text-brand-900 sm:text-[21px]">{{ $request->title }}</h2>
                            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-400">
                                <span class="font-mono font-semibold text-slate-500">{{ $request->request_number }}</span>
                                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                <span>{{ $request->category?->name }}</span>
                                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                <span>{{ $request->approved_at?->translatedFormat('d F Y, H:i') }} WIB</span>
                            </div>
                        </div>

                        <div class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
                            <div class="space-y-6">
                                <div>
                                    <div class="public-label">Disetujui oleh</div>
                                    <div class="mt-2 flex items-center gap-3 rounded-xl border border-slate-200 bg-[#f3f5fa] p-4">
                                        <x-avatar :user="$request->approver" size="lg" />
                                        <div class="min-w-0">
                                            <div class="text-[13px] font-bold text-brand-900">{{ $request->approver?->name }}</div>
                                            <div class="mt-0.5 text-[10.5px] text-slate-500">{{ $request->approver?->position?->name }}</div>
                                        </div>
                                        <span class="ml-auto hidden shrink-0 items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-semibold text-emerald-700 sm:flex">
                                            <x-icon name="verified" class="h-3.5 w-3.5" /> Disetujui
                                        </span>
                                    </div>
                                </div>

                                <div class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                                    <div>
                                        <div class="public-label">Pemohon</div>
                                        <div class="public-value">{{ $request->requester?->name }}</div>
                                    </div>
                                    <div>
                                        <div class="public-label">Nomor dokumen</div>
                                        <div class="public-value">{{ $request->document_number ?: '—' }}</div>
                                    </div>
                                    <div>
                                        <div class="public-label">Tanggal dokumen</div>
                                        <div class="public-value">{{ $request->document_date?->translatedFormat('d F Y') }}</div>
                                    </div>
                                    <div>
                                        <div class="public-label">Nominal</div>
                                        <div class="public-value">{{ $request->amountFormatted() }}</div>
                                    </div>
                                    <div>
                                        <div class="public-label">Disetujui</div>
                                        <div class="public-value">{{ $request->approved_at?->translatedFormat('d F Y, H:i') }} WIB</div>
                                    </div>
                                    <div>
                                        <div class="public-label">Kategori</div>
                                        <div class="public-value">{{ $request->category?->name }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-xl border border-slate-200 bg-white p-4">
                                    <div class="flex items-center justify-center">
                                        <img src="{{ route('verification.qr', ['token' => $verification->token, 'v' => filemtime(app_path('Services/QrCodeService.php'))]) }}" alt="QR Code verifikasi" class="h-40 w-auto max-w-full object-contain">
                                    </div>
                                    <div class="mt-3 grid grid-cols-2 gap-2">
                                        <a href="{{ route('verification.qr.download', ['token' => $verification->token, 'format' => 'png', 'v' => filemtime(app_path('Services/QrCodeService.php'))]) }}" class="btn btn-primary btn-xs">
                                            <x-icon name="download" class="h-3 w-3" /> PNG
                                        </a>
                                        <a href="{{ route('verification.qr.download', ['token' => $verification->token, 'format' => 'jpg', 'v' => filemtime(app_path('Services/QrCodeService.php'))]) }}" class="btn btn-secondary btn-xs">
                                            <x-icon name="download" class="h-3 w-3" /> JPG
                                        </a>
                                    </div>
                                    <div class="mt-3 space-y-2 border-t border-slate-100 pt-3">
                                        <div>
                                            <div class="text-[9px] font-bold uppercase tracking-[0.08em] text-slate-400">Token</div>
                                            <div class="mt-1 break-all font-mono text-[8px] leading-relaxed text-slate-500">{{ $verification->token }}</div>
                                        </div>
                                        <div>
                                            <div class="text-[9px] font-bold uppercase tracking-[0.08em] text-slate-400">Diterbitkan</div>
                                            <div class="mt-1 text-[11px] font-semibold text-slate-600">{{ $verification->issued_at?->translatedFormat('d F Y, H:i') }} WIB</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl border border-slate-200 bg-[#f7f8fc] p-4">
                                    <div class="flex items-start gap-2.5">
                                        <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-brand-700" />
                                        <div class="text-[10.5px] leading-relaxed text-slate-600">
                                            Lampiran dan data pribadi tidak ditampilkan.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-card sm:p-5">
                <div class="flex items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon name="info" class="h-4 w-4" />
                    </div>
                    <div class="text-[10.5px] leading-relaxed text-slate-500">
                        <span class="font-semibold text-slate-700">Catatan.</span>
                        Persetujuan elektronik internal, bukan tanda tangan elektronik tersertifikasi (PSrE).
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col items-center justify-between gap-2 text-center text-[10px] text-slate-400 sm:flex-row sm:text-left">
                <div>&copy; {{ now()->year }} {{ org_name() }} · SIAP</div>
                <div class="flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Sistem Persetujuan Dokumen
                </div>
            </div>
        </main>
    </div>
</body>
</html>
