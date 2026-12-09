@extends('layouts.app')

@section('title', 'Edit Profil: '.$printerProfile->label)

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start mb-6">
        <div>
            <a href="{{ route('admin.printer-profiles.index') }}" class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-400 transition hover:text-azure-600 mb-2">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali
            </a>
            <h1 class="page-title">Edit Profil: {{ $printerProfile->label }}</h1>
            <p class="page-description">Sesuaikan kalibrasi printer untuk pencetakan presisi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.printer-profiles.test-print', $printerProfile) }}" class="btn btn-secondary">
                <x-icon name="printer" class="h-4 w-4" /> Test Print
            </a>
        </div>
    </div>

    <form action="{{ route('admin.printer-profiles.update', $printerProfile) }}" method="POST" class="max-w-2xl">
        @csrf
        @method('PUT')
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="section-title">Informasi Printer</h2>
            </div>
            <div class="card-body space-y-4">
                <div class="field">
                    <label for="label" class="field-label">Label Tampilan</label>
                    <input type="text" id="label" name="label" value="{{ $printerProfile->label }}" class="input" required>
                </div>
                <div class="field">
                    <label for="notes" class="field-label">Catatan</label>
                    <textarea id="notes" name="notes" rows="2" class="input">{{ $printerProfile->notes }}</textarea>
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
                        <option value="A4" {{ $printerProfile->paper_size === 'A4' ? 'selected' : '' }}>A4 (210 × 297 mm)</option>
                        <option value="Custom" {{ $printerProfile->paper_size === 'Custom' ? 'selected' : '' }}>Custom Size (210 × 105 mm)</option>
                    </select>
                </div>

                <div class="field">
                    <label for="print_method" class="field-label">Metode Cetak</label>
                    <select id="print_method" name="print_method" class="input">
                        <option value="overlay" {{ $printerProfile->print_method === 'overlay' ? 'selected' : '' }}>A4 Overlay — Cetak di A4, tempel formulir di kotak panduan</option>
                        <option value="direct" {{ $printerProfile->print_method === 'direct' ? 'selected' : '' }}>Direct Custom Size — Cetak langsung ke ukuran formulir (210×105 mm)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card mb-6" id="overlay-settings">
            <div class="card-header">
                <h2 class="section-title">Pengaturan A4 Overlay (untuk metode A4 Overlay)</h2>
            </div>
            <div class="card-body space-y-4">
                <p class="text-sm text-slate-500">Posisi formulir fisik (210×105 mm) di atas kertas A4. Gunakan test print untuk kalibrasi.</p>

                <div class="rounded-xl border border-[#e2e7f0] bg-[#f8faff] p-4 mb-4">
                    <h4 class="font-semibold text-slate-700 mb-3">Offset QR Code (Koreksi Posisi QR)</h4>
                    <p class="text-sm text-slate-500 mb-3">Jika QR tercetak bergeser, masukkan offset di sini. Positif = geser kanan/bawah.</p>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="field">
                            <label for="offset_x" class="field-label">Offset X (mm)</label>
                            <input type="number" id="offset_x" name="offset[x]" value="{{ $printerProfile->getOffsetX() }}" step="0.5" class="input">
                        </div>
                        <div class="field">
                            <label for="offset_y" class="field-label">Offset Y (mm)</label>
                            <input type="number" id="offset_y" name="offset[y]" value="{{ $printerProfile->getOffsetY() }}" step="0.5" class="input">
                        </div>
                        <div class="field">
                            <label for="scale" class="field-label">Skala Cetak</label>
                            <input type="number" id="scale" name="scale" value="{{ $printerProfile->scale }}" min="0.5" max="2.0" step="0.01" class="input">
                            <p class="mt-1 text-[11px] text-slate-500">1.0 = 100%</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-[#e2e7f0] bg-white p-4">
                    <h4 class="font-semibold text-slate-700 mb-3">Posisi Formulir di A4 (Form Origin)</h4>
                    <p class="text-sm text-slate-500 mb-3">Titik kiri-atas formulir fisik (210×105 mm) di atas kertas A4.</p>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="field">
                            <label for="a4_form_x" class="field-label">Form X (mm)</label>
                            <input type="number" id="a4_form_x" name="a4_form_position[x]" value="{{ $printerProfile->getA4FormX() }}" step="0.5" class="input">
                        </div>
                        <div class="field">
                            <label for="a4_form_y" class="field-label">Form Y (mm)</label>
                            <input type="number" id="a4_form_y" name="a4_form_position[y]" value="{{ $printerProfile->getA4FormY() }}" step="0.5" class="input">
                        </div>
                        <div class="field">
                            <label for="a4_form_rotation" class="field-label">Rotasi (°)</label>
                            <input type="number" id="a4_form_rotation" name="a4_form_position[rotation]" value="{{ $printerProfile->getA4FormRotation() }}" min="0" max="360" step="90" class="input">
                        </div>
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
                        <input type="number" id="direct_offset_x" name="offset[x]" value="{{ $printerProfile->getOffsetX() }}" step="0.5" class="input">
                    </div>
                    <div class="field">
                        <label for="direct_offset_y" class="field-label">Offset Y (mm)</label>
                        <input type="number" id="direct_offset_y" name="offset[y]" value="{{ $printerProfile->getOffsetY() }}" step="0.5" class="input">
                    </div>
                    <div class="field">
                        <label for="direct_scale" class="field-label">Skala Cetak</label>
                        <input type="number" id="direct_scale" name="scale" value="{{ $printerProfile->scale }}" min="0.5" max="2.0" step="0.01" class="input">
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_default" {{ $printerProfile->is_default ? 'checked' : '' }} class="checkbox">
                        <span class="text-sm text-slate-600">Jadikan profil default</span>
                    </label>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="save" class="h-4 w-4" /> Simpan Perubahan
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