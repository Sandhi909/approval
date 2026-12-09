@extends('layouts.app')

@section('title', 'Test Print: '.$printerProfile->label)

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start mb-6">
        <div>
            <a href="{{ route('admin.printer-profiles.edit', $printerProfile) }}" class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-400 transition hover:text-azure-600 mb-2">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke Edit
            </a>
            <h1 class="page-title">Test Print Kalibrasi</h1>
            <p class="page-description">Cetak halaman test untuk mengkalibrasi posisi QR Code pada formulir fisik.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_350px] gap-6">
        <!-- Panduan Kalibrasi -->
        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Profil: {{ $printerProfile->label }}</h2>
                </div>
                <div class="card-body space-y-4">
                    <div class="rounded-xl border border-[#e2e7f0] bg-[#f8faff] p-4">
                        <h4 class="font-semibold text-slate-700 mb-2">Pengaturan Saat Ini</h4>
                        <dl class="grid grid-cols-2 gap-2 text-sm">
                            <dt class="text-slate-500">Metode Cetak</dt>
                            <dd class="font-mono text-slate-700">{{ $printerProfile->print_method === 'direct' ? 'Custom Size 210×105' : 'A4 Overlay' }}</dd>
                            <dt class="text-slate-500">Offset X</dt>
                            <dd class="font-mono text-slate-700">{{ $printerProfile->getOffsetX() }} mm</dd>
                            <dt class="text-slate-500">Offset Y</dt>
                            <dd class="font-mono text-slate-700">{{ $printerProfile->getOffsetY() }} mm</dd>
                            <dt class="text-slate-500">Skala</dt>
                            <dd class="font-mono text-slate-700">{{ $printerProfile->scale * 100 }}%</dd>
                            @if($printerProfile->print_method === 'overlay')
                                <dt class="text-slate-500">Form X di A4</dt>
                                <dd class="font-mono text-slate-700">{{ $printerProfile->getA4FormX() }} mm</dd>
                                <dt class="text-slate-500">Form Y di A4</dt>
                                <dd class="font-mono text-slate-700">{{ $printerProfile->getA4FormY() }} mm</dd>
                                <dt class="text-slate-500">Rotasi Form</dt>
                                <dd class="font-mono text-slate-700">{{ $printerProfile->getA4FormRotation() }}°</dd>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Langkah Kalibrasi</h2>
                </div>
                <div class="card-body">
                    <ol class="list-decimal space-y-3 pl-4 text-sm text-slate-600">
                        <li><strong>Siapkan kertas A4 biasa</strong> (bukan formulir asli) untuk test print.</li>
                        <li><strong>Cetak halaman test</strong> menggunakan tombol di bawah. Pastikan pengaturan printer:
                            <ul class="list-disc list-inside mt-1 ml-4 space-y-1 text-[11px]">
                                <li>Paper Size: <strong>A4</strong></li>
                                <li>Orientation: <strong>Portrait</strong> (untuk A4 Overlay) atau <strong>Landscape</strong> (untuk Custom Size)</li>
                                <li>Scale: <strong>100% / Actual Size</strong> (JANGAN "Fit to Page")</li>
                                <li>Margins: <strong>None / Minimum</strong></li>
                            </ul>
                        </li>
                        <li><strong>Ukur posisi QR Code</strong> pada kertas test menggunakan penggaris (mm dari tepi kertas).</li>
                        <li><strong>Bandingkan dengan target</strong>:
                            <ul class="list-disc list-inside mt-1 ml-4 space-y-1 text-[11px]">
                                @if($printerProfile->print_method === 'overlay')
                                    <li>Kotak biru putus-putus = posisi formulir (harus di X:{{ $printerProfile->getA4FormX() }}, Y:{{ $printerProfile->getA4FormY() }} mm dari tepi kertas A4)</li>
                                    <li>QR Code harus berada di dalam kotak biru, di posisi area tanda tangan</li>
                                @else
                                    <li>QR Code harus di X:{{ $printerProfile->getOffsetX() }}, Y:{{ $printerProfile->getOffsetY() }} mm dari tepi kertas custom</li>
                                @endif
                            </ul>
                        </li>
                        <li><strong>Hitung koreksi</strong>:
                            <ul class="list-disc list-inside mt-1 ml-4 space-y-1 text-[11px]">
                                <li>Offset X baru = Offset X lama + (Target X - Ukur X)</li>
                                <li>Offset Y baru = Offset Y lama + (Target Y - Ukur Y)</li>
                            </ul>
                        </li>
                        <li><strong>Update profil</strong> di halaman Edit, lalu cetak test ulang hingga presisi.</li>
                        <li><strong>Setelah presisi di kertas test</strong>, cetak ke formulir asli.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Panel Cetak Test -->
        <div class="space-y-4">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Cetak Test</h2>
                </div>
                <div class="card-body space-y-4">
                    <div class="field">
                        <label for="test_template" class="field-label">Template QR</label>
                        <select id="test_template" class="input">
                            @foreach($templates as $template)
                                <option value="{{ $template->id }}" {{ $template->is_active ? 'selected' : '' }}>
                                    {{ $template->label }} ({{ $template->form_size['width'] ?? 210 }}×{{ $template->form_size['height'] ?? 105 }}, QR {{ $template->qr_size['width'] ?? 15 }}×{{ $template->qr_size['height'] ?? 15 }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="test_area" class="field-label">Area Tanda Tangan</label>
                        <select id="test_area" class="input">
                            <option value="menyetujui">Menyetujui</option>
                            <option value="menerima">Yang Menerima</option>
                            <option value="mengetahui_1">Mengetahui 1</option>
                            <option value="mengetahui_2">Mengetahui 2</option>
                            <option value="menyerahkan">Yang Menyerahkan</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="field">
                            <label for="test_qr_width" class="field-label">Lebar QR (mm)</label>
                            <input type="number" id="test_qr_width" value="15" min="5" max="100" step="1" class="input">
                        </div>
                        <div class="field">
                            <label for="test_qr_height" class="field-label">Tinggi QR (mm)</label>
                            <input type="number" id="test_qr_height" value="15" min="5" max="100" step="1" class="input">
                        </div>
                        <div class="field">
                            <label for="test_copies" class="field-label">Jumlah Kopi</label>
                            <input type="number" id="test_copies" value="1" min="1" max="5" step="1" class="input">
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 rounded-xl border border-[#e5e9f2] bg-[#f8fafc] p-3">
                        <input type="checkbox" id="test_calibration" checked class="checkbox">
                        <span class="text-[10.5px] leading-relaxed text-slate-600">
                            <span class="block font-bold text-slate-700">Sertakan Grid Kalibrasi & Kotak Panduan Form</span>
                            Wajib untuk test print pertama. Matikan hanya saat cetak final ke formulir asli.
                        </span>
                    </label>

                    <div class="flex gap-2">
                        <button type="button" id="btn-print-test" class="btn btn-primary flex-1" onclick="generateTestPdf()">
                            <x-icon name="printer" class="h-4 w-4" /> Generate Test PDF
                        </button>
                        <button type="button" id="btn-print-calibration-only" class="btn btn-secondary flex-1" onclick="generateCalibrationOnlyPdf()">
                            <x-icon name="grid" class="h-4 w-4" /> Grid Kalibrasi Saja
                        </button>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Kalkulator Koreksi Cepat</h2>
                </div>
                <div class="card-body space-y-3">
                    <p class="text-sm text-slate-500">Masukkan hasil pengukuran di kertas test untuk menghitung offset baru.</p>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="field">
                            <label for="measured_x" class="field-label">Ukur X (mm dari tepi kertas)</label>
                            <input type="number" id="measured_x" step="0.5" class="input" placeholder="contoh: 55.0">
                        </div>
                        <div class="field">
                            <label for="target_x" class="field-label">Target X (mm dari tepi kertas)</label>
                            <input type="number" id="target_x" step="0.5" class="input" value="{{ $printerProfile->getA4FormX() + ($templates->first()?->getPosition('menyetujui')['x'] ?? 52) }}" readonly>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="field">
                            <label for="measured_y" class="field-label">Ukur Y (mm dari tepi kertas)</label>
                            <input type="number" id="measured_y" step="0.5" class="input" placeholder="contoh: 90.0">
                        </div>
                        <div class="field">
                            <label for="target_y" class="field-label">Target Y (mm dari tepi kertas)</label>
                            <input type="number" id="target_y" step="0.5" class="input" value="{{ $printerProfile->getA4FormY() + ($templates->first()?->getPosition('menyetujui')['y'] ?? 87) }}" readonly>
                        </div>
                    </div>
                    <button type="button" id="calc-correction" class="btn btn-brand w-full">
                        <x-icon name="calculator" class="h-4 w-4" /> Hitung Koreksi
                    </button>
                    <div id="correction-result" class="hidden rounded-xl border border-[#e2e7f0] bg-[#f8faff] p-4">
                        <h4 class="font-semibold text-slate-700 mb-2">Offset Baru yang Direkomendasikan</h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-slate-500">Offset X Baru</p>
                                <p class="font-bold text-brand-600 text-lg" id="new_offset_x">0 mm</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Offset Y Baru</p>
                                <p class="font-bold text-brand-600 text-lg" id="new_offset_y">0 mm</p>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Salin nilai ini ke halaman Edit Profil Printer → Offset X/Y</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const templates = {{ json_encode($templates) }};
    const profile = {{ json_encode($printerProfile) }};

    function getSelectedTemplate() {
        const id = document.getElementById('test_template').value;
        return templates.find(t => t.id == id) || templates[0];
    }

    function getFormOrigin() {
        if (profile.print_method === 'direct') {
            return { x: 0, y: 0 };
        }
        return { x: profile.a4_form_position?.x || 0, y: profile.a4_form_position?.y || 0 };
    }

    function getAreaPosition(template, area) {
        const pos = template.positions?.[area];
        if (!pos) return { x: 52, y: 87 };
        return { x: pos.x || 0, y: pos.y || 0 };
    }

    function generateTestPdf() {
        const template = getSelectedTemplate();
        const area = document.getElementById('test_area').value;
        const qrWidth = parseInt(document.getElementById('test_qr_width').value) || 15;
        const qrHeight = parseInt(document.getElementById('test_qr_height').value) || 15;
        const calibration = document.getElementById('test_calibration').checked;
        const copies = parseInt(document.getElementById('test_copies').value) || 1;

        const pos = getAreaPosition(template, area);
        const formOrigin = getFormOrigin();

        // For overlay method: PDF is A4, QR position = formOrigin + pos
        // For direct method: PDF is form size, QR position = pos
        let pdfUrl = `{{ url('/admin/printer-profiles') }}/${profile.id}/test-pdf?` + new URLSearchParams({
            template_id: template.id,
            area: area,
            x: pos.x,
            y: pos.y,
            size: qrWidth,
            qr_width: qrWidth,
            qr_height: qrHeight,
            calibration: calibration ? '1' : '0',
            copies: copies,
            method: profile.print_method,
            form_origin_x: formOrigin.x,
            form_origin_y: formOrigin.y,
        });

        window.open(pdfUrl, '_blank');
    }

    function generateCalibrationOnlyPdf() {
        const template = getSelectedTemplate();
        const formOrigin = getFormOrigin();

        let pdfUrl = `{{ url('/admin/printer-profiles') }}/${profile.id}/calibration-pdf?` + new URLSearchParams({
            template_id: template.id,
            method: profile.print_method,
            form_origin_x: formOrigin.x,
            form_origin_y: formOrigin.y,
            form_width: template.form_size?.width || 210,
            form_height: template.form_size?.height || 105,
        });

        window.open(pdfUrl, '_blank');
    }

    // Correction calculator
    document.getElementById('calc-correction').addEventListener('click', function() {
        const measuredX = parseFloat(document.getElementById('measured_x').value);
        const measuredY = parseFloat(document.getElementById('measured_y').value);
        const targetX = parseFloat(document.getElementById('target_x').value);
        const targetY = parseFloat(document.getElementById('target_y').value);
        const currentOffsetX = parseFloat(profile.offset?.x || 0);
        const currentOffsetY = parseFloat(profile.offset?.y || 0);

        if (isNaN(measuredX) || isNaN(measuredY)) {
            alert('Masukkan hasil pengukuran X dan Y');
            return;
        }

        const newOffsetX = (currentOffsetX + (targetX - measuredX)).toFixed(1);
        const newOffsetY = (currentOffsetY + (targetY - measuredY)).toFixed(1);

        document.getElementById('new_offset_x').textContent = newOffsetX + ' mm';
        document.getElementById('new_offset_y').textContent = newOffsetY + ' mm';
        document.getElementById('correction-result').classList.remove('hidden');
    });
});
</script>
@endpush