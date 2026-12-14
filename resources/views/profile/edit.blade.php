@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="page-title">Profil Saya</h1>
        <a href="{{ route('notifications.index') }}" class="btn btn-secondary shrink-0"><x-icon name="bell" /> Notifikasi</a>
    </div>

    <div class="mt-6 grid gap-5 xl:grid-cols-[1fr_1.55fr]">
        <div class="space-y-5">
            <div class="card overflow-hidden">
                <div class="relative h-24 overflow-hidden bg-brand-900">
                    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 16% 0%, rgba(47,107,255,0.55), transparent 46%), radial-gradient(circle at 92% 100%, rgba(227,166,61,0.3), transparent 44%), linear-gradient(145deg,#12294a,#0b1e38);"></div>
                    <div class="absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(#fff 0.8px, transparent 0.8px); background-size: 18px 18px;"></div>
                    <div class="absolute -bottom-16 -right-10 h-40 w-40 rounded-full border border-white/10"></div>
                    <div class="absolute -bottom-10 right-16 h-24 w-24 rounded-full border border-white/[0.08]"></div>
                </div>
                <div class="card-body !pt-0">
                    <div class="relative z-10 -mt-8 flex items-end justify-between">
                        <x-avatar :user="auth()->user()" size="xl" ring="true" />
                        <span class="badge {{ auth()->user()->is_active ? 'badge-success' : 'badge-danger' }} mb-1">{{ auth()->user()->is_active ? 'Akun aktif' : 'Tidak aktif' }}</span>
                    </div>
                    <div class="mt-3">
                        <h2 class="text-[18px] font-extrabold tracking-[-0.03em] text-brand-900">{{ auth()->user()->name }}</h2>
                        <div class="mt-0.5 text-[11px] text-slate-400">{{ auth()->user()->email }}</div>
                    </div>
                    <div class="mt-3 inline-flex rounded-md bg-brand-50 px-2 py-1 text-[9px] font-bold uppercase tracking-wide text-brand-700">{{ auth()->user()->roleLabel() }}</div>

                    <div class="detail-list mt-5 border-t border-slate-100 pt-3">
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Unit / bagian</div>
                            <div class="detail-value !text-[11px]">{{ auth()->user()->department?->name ?? '—' }}</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Jabatan</div>
                            <div class="detail-value !text-[11px]">{{ auth()->user()->position?->name ?? '—' }}</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Telepon</div>
                            <div class="detail-value !text-[11px]">{{ auth()->user()->phone ?: '—' }}</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Login terakhir</div>
                            <div class="detail-value !text-[11px]">{{ auth()->user()->last_login_at?->translatedFormat('d M Y, H:i') ?? '—' }}</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Terdaftar sejak</div>
                            <div class="detail-value !text-[11px]">{{ auth()->user()->created_at?->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-brand-100 bg-brand-50/50 p-4">
                <div class="flex items-start gap-2.5 text-[10px] leading-relaxed text-brand-900/70">
                    <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-azure-600" />
                    <span>Perubahan role, unit, atau jabatan dilakukan oleh administrator.</span>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="user" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Informasi Pribadi</h2>
                        </div>
                    </div>
                </div>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body space-y-4">
                        <div class="field">
                            <label for="name" class="field-label">Nama lengkap <span class="required">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="120" class="input @error('name') input-error @enderror">
                            @error('name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="field">
                                <label for="email" class="field-label">Alamat email <span class="required">*</span></label>
                                <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="160" class="input @error('email') input-error @enderror">
                                @error('email')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label for="phone" class="field-label">Nomor telepon</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" maxlength="30" placeholder="08xx xxxx xxxx" class="input @error('phone') input-error @enderror">
                                @error('phone')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer justify-end">
                        <button type="submit" class="btn btn-primary"><x-icon name="check" /> Simpan Perubahan</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600"><x-icon name="lock" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Keamanan Password</h2>
                        </div>
                    </div>
                </div>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body space-y-4">
                        <div class="field">
                            <label for="current_password" class="field-label">Password saat ini <span class="required">*</span></label>
                            <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="input @error('current_password') input-error @enderror">
                            @error('current_password')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="field">
                                <label for="password" class="field-label">Password baru <span class="required">*</span></label>
                                <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="input @error('password') input-error @enderror">
                                @error('password')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label for="password_confirmation" class="field-label">Konfirmasi password <span class="required">*</span></label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="input">
                            </div>
                        </div>
                        <div class="help-text">Minimal 8 karakter. Gunakan kombinasi huruf, angka, dan simbol.</div>
                    </div>
                    <div class="card-footer justify-end">
                        <button type="submit" class="btn btn-primary"><x-icon name="key" /> Perbarui Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
