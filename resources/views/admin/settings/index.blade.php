@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Pengaturan Sistem</h1>
        <span class="badge badge-brand shrink-0"><x-icon name="settings" class="h-3.5 w-3.5" /> Administrator</span>
    </div>

    <form
        action="{{ route('admin.settings.update') }}"
        method="POST"
        class="mt-6"
        x-data="{
            name: @js($settings['organization_name']),
            shortName: @js($settings['organization_short_name']),
            verificationNote: @js($settings['verification_note']),
            disclaimer: @js($settings['proof_disclaimer'])
        }"
    >
        @csrf
        @method('PUT')

        <div class="grid gap-5 xl:grid-cols-[1.55fr_1fr]">
            <div class="space-y-5">
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="building" class="h-4 w-4" /></div>
                            <div>
                                <h2 class="section-title">Identitas Organisasi</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="field">
                                <label for="organization_name" class="field-label">Nama organisasi <span class="required">*</span></label>
                                <input id="organization_name" type="text" name="organization_name" x-model="name" value="{{ old('organization_name', $settings['organization_name']) }}" required maxlength="120" class="input @error('organization_name') input-error @enderror">
                                @error('organization_name')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label for="organization_short_name" class="field-label">Nama singkat <span class="required">*</span></label>
                                <input id="organization_short_name" type="text" name="organization_short_name" x-model="shortName" value="{{ old('organization_short_name', $settings['organization_short_name']) }}" required maxlength="60" class="input @error('organization_short_name') input-error @enderror">
                                @error('organization_short_name')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="field">
                            <label for="organization_address" class="field-label">Alamat kantor <span class="required">*</span></label>
                            <input id="organization_address" type="text" name="organization_address" value="{{ old('organization_address', $settings['organization_address']) }}" required maxlength="255" class="input @error('organization_address') input-error @enderror">
                            @error('organization_address')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="field">
                                <label for="organization_email" class="field-label">Email organisasi <span class="required">*</span></label>
                                <input id="organization_email" type="email" name="organization_email" value="{{ old('organization_email', $settings['organization_email']) }}" required maxlength="120" class="input @error('organization_email') input-error @enderror">
                                @error('organization_email')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label for="organization_phone" class="field-label">Telepon organisasi <span class="required">*</span></label>
                                <input id="organization_phone" type="text" name="organization_phone" value="{{ old('organization_phone', $settings['organization_phone']) }}" required maxlength="40" class="input @error('organization_phone') input-error @enderror">
                                @error('organization_phone')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><x-icon name="verified" class="h-4 w-4" /></div>
                            <div>
                                <h2 class="section-title">Catatan Dokumen</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-4">
                        <div class="field">
                            <label for="verification_note" class="field-label">Catatan verifikasi <span class="required">*</span></label>
                            <textarea id="verification_note" name="verification_note" rows="2" maxlength="255" required class="textarea @error('verification_note') input-error @enderror" x-model="verificationNote">{{ old('verification_note', $settings['verification_note']) }}</textarea>
                            <div class="help-text">Ditampilkan pada bagian footer halaman verifikasi publik.</div>
                            @error('verification_note')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="field">
                            <label for="proof_disclaimer" class="field-label">Penafian verifikasi QR <span class="required">*</span></label>
                            <textarea id="proof_disclaimer" name="proof_disclaimer" rows="4" maxlength="500" required class="textarea @error('proof_disclaimer') input-error @enderror" x-model="disclaimer">{{ old('proof_disclaimer', $settings['proof_disclaimer']) }}</textarea>
                            <div class="help-text">Tegaskan bahwa ini persetujuan internal, bukan tanda tangan tersertifikasi.</div>
                            @error('proof_disclaimer')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="notice notice-warning">
                            <x-icon name="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0" />
                            <span>Jangan klaim sertifikasi PSrE. Verifikasi internal melalui satu QR Code per persetujuan.</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-card sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('dashboard') }}" class="btn btn-ghost"><x-icon name="arrow-left" /> Kembali</a>
                    <button type="submit" class="btn btn-primary"><x-icon name="check" /> Simpan Pengaturan</button>
                </div>
            </div>

            <div class="space-y-5">
                <div class="card overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-3">
                        <div class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400">Pratinjau Header</div>
                    </div>
                    <div class="card-body">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-azure-500 via-azure-600 to-brand-900 text-white shadow-[0_8px_18px_-10px_rgba(47,107,255,0.8)]">
                                <x-icon name="file-check" class="h-5 w-5" />
                            </div>
                            <div class="min-w-0">
                                <div class="truncate text-[13.5px] font-extrabold tracking-[-0.02em] text-brand-900" x-text="name || 'Nama Organisasi'"></div>
                                <div class="mt-0.5 text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">Sistem Persetujuan Dokumen</div>
                            </div>
                        </div>

                        <div class="mt-4 rounded-xl border border-slate-200 bg-white p-3.5">
                            <div class="text-[9px] font-bold uppercase tracking-[0.12em] text-slate-400">QR Persetujuan</div>
                            <div class="mt-1.5 text-[12px] font-bold text-brand-900">Dokumen telah disetujui</div>
                            <div class="mt-1 text-[10px] leading-relaxed text-slate-500" x-text="verificationNote || 'Catatan verifikasi akan tampil di sini.'"></div>
                        </div>

                        <div class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50/60 p-3.5">
                            <div class="flex items-center gap-2 text-[10px] font-bold text-emerald-800">
                                <x-icon name="qr-code" class="h-3.5 w-3.5" /> Verifikasi QR Code
                            </div>
                            <div class="mt-1 text-[9.5px] leading-relaxed text-emerald-800/70" x-text="disclaimer || 'Penafian akan tampil di sini.'"></div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Informasi Sistem</h2>
                    </div>
                    <div class="card-body">
                        <div class="detail-list">
                            <div class="detail-row !py-2.5">
                                <div class="detail-label">Nama aplikasi</div>
                                <div class="detail-value !text-[11px]">SIAP Sistem Persetujuan Dokumen</div>
                            </div>
                            <div class="detail-row !py-2.5">
                                <div class="detail-label">Versi Laravel</div>
                                <div class="detail-value !text-[11px]">{{ app()->version() }}</div>
                            </div>
                            <div class="detail-row !py-2.5">
                                <div class="detail-label">Versi PHP</div>
                                <div class="detail-value !text-[11px]">{{ PHP_VERSION }}</div>
                            </div>
                            <div class="detail-row !py-2.5">
                                <div class="detail-label">Zona waktu</div>
                                <div class="detail-value !text-[11px]">{{ config('app.timezone') }}</div>
                            </div>
                            <div class="detail-row !py-2.5">
                                <div class="detail-label">Bahasa</div>
                                <div class="detail-value !text-[11px]">Indonesia</div>
                            </div>
                            <div class="detail-row !py-2.5">
                                <div class="detail-label">Verifikasi QR</div>
                                <div class="detail-value !text-[11px]"><span class="badge badge-success">Aktif</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-100/60 p-4">
                    <div class="flex items-start gap-2.5 text-[10px] leading-relaxed text-slate-500">
                        <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                        <span>Setiap perubahan dicatat dalam audit log.</span>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
