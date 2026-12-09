@extends('layouts.app')

@section('title', 'Tambah Template QR')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start mb-6">
        <div>
            <a href="{{ route('admin.qr-templates.index') }}" class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-400 transition hover:text-azure-600 mb-2">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali
            </a>
            <h1 class="page-title">Tambah Template QR</h1>
            <p class="page-description">Buat template posisi QR Code baru. Setelah disimpan Anda akan diarahkan ke editor visual untuk mengatur posisi setiap area tanda tangan.</p>
        </div>
    </div>

    <form action="{{ route('admin.qr-templates.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl">
        @csrf
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="section-title">Informasi Template</h2>
            </div>
            <div class="card-body space-y-4">
                <div class="field">
                    <label for="name" class="field-label">Nama (unik, untuk sistem)</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="contoh: bukti-kas-kantor" class="input" required>
                    <p class="mt-1 text-[11px] text-slate-500">Hanya huruf kecil, angka, dan tanda hubung.</p>
                </div>
                <div class="field">
                    <label for="label" class="field-label">Label Tampilan</label>
                    <input type="text" id="label" name="label" value="{{ old('label', 'Template Formulir Bukti Uang') }}" class="input" required>
                </div>
                <div class="field">
                    <label for="background_image" class="field-label">Gambar Background (Scan Formulir)</label>
                    <input type="file" id="background_image" name="background_image" accept="image/*" class="input">
                    <p class="mt-1 text-[11px] text-slate-500">Opsional. Digunakan sebagai latar pada editor visual. Tidak ikut tercetak.</p>
                </div>
            </div>
        </div>

        <div class="card mb-6">
            <div class="card-header">
                <h2 class="section-title">Ukuran</h2>
            </div>
            <div class="card-body space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="field">
                        <label for="form_width" class="field-label">Lebar Formulir (mm)</label>
                        <input type="number" id="form_width" name="form_size[width]" value="{{ old('form_size.width', 210) }}" min="1" max="1000" step="1" class="input" required>
                    </div>
                    <div class="field">
                        <label for="form_height" class="field-label">Tinggi Formulir (mm)</label>
                        <input type="number" id="form_height" name="form_size[height]" value="{{ old('form_size.height', 105) }}" min="1" max="1000" step="1" class="input" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="field">
                        <label for="qr_width" class="field-label">Lebar QR Code (mm)</label>
                        <input type="number" id="qr_width" name="qr_size[width]" value="{{ old('qr_size.width', 15) }}" min="5" max="100" step="1" class="input" required>
                    </div>
                    <div class="field">
                        <label for="qr_height" class="field-label">Tinggi QR Code (mm)</label>
                        <input type="number" id="qr_height" name="qr_size[height]" value="{{ old('qr_size.height', 15) }}" min="5" max="100" step="1" class="input" required>
                    </div>
                </div>
                <div class="field">
                    <label for="notes" class="field-label">Catatan</label>
                    <textarea id="notes" name="notes" rows="2" class="input" placeholder="Keterangan tambahan...">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="checkbox">
                        <span class="text-sm text-slate-600">Jadikan template aktif</span>
                    </label>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="save" class="h-4 w-4" /> Simpan & Atur Posisi
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
