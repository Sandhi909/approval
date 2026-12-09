@extends('layouts.app')

@section('title', 'Tambah Profil Printer')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start mb-6">
        <div>
            <a href="{{ route('admin.printer-profiles.index') }}" class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-400 transition hover:text-azure-600 mb-2">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali
            </a>
            <h1 class="page-title">Tambah Profil Printer</h1>
            <p class="page-description">Buat profil kalibrasi baru untuk printer.</p>
        </div>
    </div>

    <form action="{{ route('admin.printer-profiles.store') }}" method="POST" class="max-w-2xl">
        @csrf
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="section-title">Informasi Printer</h2>
            </div>
            <div class="card-body space-y-4">
                <div class="field">
                    <label for="name" class="field-label">Nama (unik, untuk sistem)</label>
                    <input type="text" id="name" name="name" placeholder="contoh: epson-l3110-kantor" class="input" required>
                    <p class="mt-1 text-[11px] text-slate-500">Hanya huruf kecil, angka, dan tanda hubung.</p>
                </div>
                <div class="field">
                    <label for="label" class="field-label">Label Tampilan</label>
                    <input type="text" id="label" name="label" placeholder="contoh: Epson L3110 Kantor Pusat" class="input" required>
                </div>
                <div class="field">
                    <label for="notes" class="field-label">Catatan</label>
                    <textarea id="notes" name="notes" rows="2" class="input" placeholder="Lokasi, kondisi printer, dll."></textarea>
                </div>
            </div>
        </div>

        <div class="card mb-6">
            <div class="card-header">
                <h2 class="section-title">Pengaturan Cetak</h2>
            </div>
            <div class="card-body space-y-4">
                <div class="field">
                    <label for="paper_size" class="field-label">Ukuran Kertas</label>
                    <select id="paper_size" name="paper_size" class="input">
                        <option value="A4">A4 (210 × 297 mm)</option>
                        <option value="Custom">Custom Size (210 × 105 mm)</option>
                    </select>
                </div>

                <div class="field">
                    <label for="print_method" class="field-label">Metode Cetak</label>
                    <select id="print_method" name="print_method" class="input">
                        <option value="overlay">A4 Overlay — Cetak di A4, tempel formulir di kotak panduan</option>
                        <option value="direct">Direct Custom Size — Cetak langsung ke ukuran formulir (210×105 mm)</option>
                    </select>
                    <p class="mt-1 text-[11px] text-slate-500">
                        <strong>A4 Overlay:</strong> PDF berukuran A4, QR diposisikan sesuai form_origin. Tempel formulir fisik di kotak biru putus-putus.<br>
                        <strong>Direct Custom Size:</strong> PDF berukuran 210×105 mm, cetak langsung ke driver custom paper size.
                    </p>
                </div>
            </div>
        </div>

        <div class="card mb-6" id="overlay-settings">
            <div class="card-header">
                <h2 class="section-title">Pengaturan A4 Overlay (untuk metode A4 Overlay)</h2>
            </div>
            <div class="card-body space-y-4">
                <p class="text-sm text-slate-500">Posisi formulir fisik (210×105 mm) di atas kertas A4. Gunakan kalibrasi untuk menyesuaikan.</p>
                <div class="grid grid-cols-3 gap-4">
                    <div class="field">
                        <label for="offset_x" class="field-label">Offset X (mm)</label>
                        <input type="number" id="offset_x" name="offset[x]" value="0" step="0.5" class="input">
                    </div>
                    <div class="field">
                        <label for="offset_y" class="field-label">Offset Y (mm)</label>
                        <input type="number" id="offset_y" name="offset[y]" value="0" step="0.5" class="input">
                    </div>
                    <div class="field">
                        <label for="scale" class="field-label">Skala Cetak</label>
                        <input type="number" id="scale" name="scale" value="1.0" min="0.5" max="2.0" step="0.01" class="input">
                        <p class="mt-1 text-[11px] text-slate-500">1.0 = 100%</p>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="field">
                        <label for="a4_form_x" class="field-label">Form X di A4 (mm)</label>
                        <input type="number" id="a4_form_x" name="a4_form_position[x]" value="0" step="0.5" class="input">
                    </div>
                    <div class="field">
                        <label for="a4_form_y" class="field-label">Form Y di A4 (mm)</label>
                        <input type="number" id="a4_form_y" name="a4_form_position[y]" value="0" step="0.5" class="input">
                    </div>
                    <div class="field">
                        <label for="a4_form_rotation" class="field-label">Rotasi Form (°)</label>
                        <input type="number" id="a4_form_rotation" name="a4_form_position[rotation]" value="0" min="0" max="360" step="90" class="input">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-6" id="direct-settings" style="display: none;">
            <div class="card-header">
                <h2 class="section-title">Pengaturan Custom Size (untuk metode Direct Custom Size)</h2>
            </div>
            <div class="card-body space-y-4">
                <p class="text-sm text-slate-500">Pastikan driver printer sudah disetel ke Custom Paper Size 210×105 mm.</p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="field">
                        <label for="direct_offset_x" class="field-label">Offset X (mm)</label>
                        <input type="number" id="direct_offset_x" name="offset[x]" value="0" step="0.5" class="input">
                    </div>
                    <div class="field">
                        <label for="direct_offset_y" class="field-label">Offset Y (mm)</label>
                        <input type="number" id="direct_offset_y" name="offset[y]" value="0" step="0.5" class="input">
                    </div>
                    <div class="field">
                        <label for="direct_scale" class="field-label">Skala Cetak</label>
                        <input type="number" id="direct_scale" name="scale" value="1.0" min="0.5" max="2.0" step="0.01" class="input">
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_default" class="checkbox">
                        <span class="text-sm text-slate-600">Jadikan profil default</span>
                    </label>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="save" class="h-4 w-4" /> Simpan Profil
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const methodSelect = document.getElementById('print_method');
    const overlaySettings = document.getElementById('overlay-settings');
    const directSettings = document.getElementById('direct-settings');

    function toggleSettings() {
        const isDirect = methodSelect.value === 'direct';
        overlaySettings.style.display = isDirect ? 'none' : 'block';
        directSettings.style.display = isDirect ? 'block' : 'none';

        // Disable hidden section so its inputs do not override the active section.
        overlaySettings.querySelectorAll('input, select, textarea').forEach(el => { el.disabled = isDirect; });
        directSettings.querySelectorAll('input, select, textarea').forEach(el => { el.disabled = !isDirect; });
    }

    methodSelect.addEventListener('change', toggleSettings);
    toggleSettings();
});
</script>
@endpush