@extends('layouts.app')

@section('title', 'Print ke Keluar/Masuk · '.$approvalRequest->request_number)

@section('content')
    <div id="qr-print-data" hidden>{!! json_encode([
        'slot' => $slot,
        'x' => (float) $x,
        'y' => (float) $y,
        'size' => (float) $size,
        'qrWidth' => (float) $qrWidth,
        'qrHeight' => (float) $qrHeight,
        'showLabel' => (bool) $labelEnabled,
        'approverName' => $approverName,
        'presets' => $presets,
        'pdfBase' => route('requests.print-qr.pdf', $approvalRequest),
        'mode' => $mode,
        'paperSize' => $paperSize,
        'formSize' => $formSize,
        'formOrigin' => $formOrigin,
        'limits' => config('print.mode_limits', []),
        'qrSize' => $qrSize ?? ['width' => 15, 'height' => 15],
        'labelOffsetY' => (float) ($labelOffsetY ?? 0.0),
        'labelFontSize' => (float) ($labelFontSize ?? 6.0),
        'labelOverlapMm' => (float) ($labelOverlapMm ?? 0.8),
        'labelSafeBottomMm' => (float) ($labelSafeBottomMm ?? 3.0),
        'labelMinQrMm' => (float) ($labelMinQrMm ?? 10.0),
        'template' => $template ? [
            'id' => $template->id,
            'label' => $template->label,
            'form_size' => $template->form_size,
            'qr_size' => $template->qr_size,
            'background_image' => $template?->getBackgroundUrl(),
        ] : null,
        'printerProfile' => $printerProfile ? [
            'id' => $printerProfile->id,
            'label' => $printerProfile->label,
            'print_method' => $printerProfile->print_method,
            'offset' => ['x' => $printerProfile->getOffsetX(), 'y' => $printerProfile->getOffsetY()],
            'scale' => $printerProfile->scale,
            'a4_form_position' => [
                'x' => $printerProfile->getA4FormX(),
                'y' => $printerProfile->getA4FormY(),
                'rotation' => $printerProfile->getA4FormRotation(),
            ],
        ] : null,
    ]) !!}</div>

    <div
        x-data="{
            ...JSON.parse(document.getElementById('qr-print-data').textContent),
            showGrid: false,
            calibration: false,
            applyPreset(key) {
                this.slot = key;
                const preset = this.presets[key];
                if (! preset) return;
                this.x = preset.x;
                this.y = preset.y;
            },
            reset() {
                this.applyPreset('menyetujui');
            },
            format(value) {
                return Number(value).toFixed(1).replace('.', ',');
            },
            maxX() {
                const limits = this.limits || {};
                return Number(limits[this.mode] ? limits[this.mode].x : this.formSize.width);
            },
            maxY() {
                const limits = this.limits || {};
                return Number(limits[this.mode] ? limits[this.mode].y : this.formSize.height);
            },
            get isDirect() {
                return this.printerProfile && this.printerProfile.print_method === 'direct';
            },
            get labelLineMm() {
                return ((this.labelFontSize || 6.0) * 25.4) / 72 * 1.15;
            },
            get fitQrHeight() {
                const h = Number(this.qrHeight || 0);
                if (!this.showLabel) return h;
                const formH = this.formSize ? this.formSize.height : 105;
                const available = formH
                    - Number(this.labelSafeBottomMm ?? 3.0)
                    - Number(this.y || 0)
                    - Number(this.labelOffsetY ?? 0)
                    - this.labelLineMm
                    + Number(this.labelOverlapMm ?? 0.8);
                return Math.min(h, Math.max(Number(this.labelMinQrMm ?? 10), available));
            },
            get fitQrWidth() {
                const h = Number(this.qrHeight || 0);
                const w = Number(this.qrWidth || 0);
                return h > 0 ? w * (this.fitQrHeight / h) : w;
            },
            get fitQrLeft() {
                return Number(this.x || 0) + ((Number(this.qrWidth || 0) - this.fitQrWidth) / 2);
            },
            get qrAutoShrunk() {
                return this.showLabel && (Number(this.qrWidth || 0) - this.fitQrWidth) > 0.05;
            },
            get labelTopPct() {
                const formH = this.formSize ? this.formSize.height : 105;
                const qrBottom = Number(this.y || 0) + this.fitQrHeight;
                const gap = Number(this.labelOffsetY ?? 0);
                const overlap = Number(this.labelOverlapMm ?? 0.8);
                const topMm = qrBottom + gap - overlap;
                const maxTopMm = formH - this.labelLineMm - 0.1;
                const finalMm = topMm <= maxTopMm ? topMm : Math.max(0, Number(this.y || 0) - (gap + this.labelLineMm));
                return (finalMm / formH) * 100;
            },
            get labelWidthPct() {
                const formW = this.formSize ? this.formSize.width : 210;
                return (Math.min(formW - 1, Math.max(this.qrWidth || 15, 40)) / formW) * 100;
            },
            get labelLeftPct() {
                const formW = this.formSize ? this.formSize.width : 210;
                const labelMm = Math.min(formW - 1, Math.max(this.qrWidth || 15, 40));
                const leftMm = Math.max(0.5, Math.min(this.x + ((this.qrWidth || 15) - labelMm) / 2, formW - labelMm - 0.5));
                return (leftMm / formW) * 100;
            },
            get labelFontPx() {
                return ((this.labelFontSize || 6.0) * 25.4) / 72;
            },
            get pdfUrl() {
                return this.pdfBase
                    + '?x=' + encodeURIComponent(this.x)
                    + '&y=' + encodeURIComponent(this.y)
                    + '&qr_width=' + encodeURIComponent(this.qrWidth)
                    + '&qr_height=' + encodeURIComponent(this.qrHeight)
                    + '&size=' + encodeURIComponent(this.qrWidth)
                    + '&calibration=' + (this.calibration ? 1 : 0)
                    + '&mode=' + encodeURIComponent(this.mode)
                    + '&show_label=' + (this.showLabel ? 1 : 0);
            }
        }"
    >
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <a href="{{ route('requests.show', $approvalRequest) }}" class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-400 transition hover:text-azure-600">
                    <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke pengajuan
                </a>
                <h1 class="page-title mt-2">Print ke Keluar/Masuk</h1>
                <p class="page-description">
                    Atur posisi QR pada <strong>formulir fisik ({{ $formSize['width'] }} × {{ $formSize['height'] }} mm)</strong>.
                    Posisi X/Y relatif terhadap sudut kiri atas formulir (landscape).
                    @if($template)
                        <br>Template: <strong>{{ $template->label }}</strong> · QR Default: {{ $qrSize['width'] }}×{{ $qrSize['height'] }} mm
                    @endif
                    @if($printerProfile)
                        <br>Printer: <strong>{{ $printerProfile->label }}</strong> ({{ $printerProfile->print_method === 'direct' ? 'Custom Size' : 'A4 Overlay' }})
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge badge-neutral">{{ $approvalRequest->request_number }}</span>
                <span class="badge badge-success">Disetujui</span>
            </div>
        </div>

        <div class="mt-5 grid gap-5 xl:grid-cols-[1.55fr_1fr]">
            <div class="space-y-4">
                <div class="card overflow-hidden">
                    <div class="card-header">
                        <div>
                            <h2 class="section-title">Pratinjau posisi (formulir {{ $formSize['width'] }} × {{ $formSize['height'] }} mm)</h2>
                            <p class="mt-0.5 text-[10.5px] text-slate-400">Gambar formulir hanya referensi, tidak ikut tercetak.</p>
                        </div>
                        <label class="flex cursor-pointer items-center gap-1.5 text-[10px] font-semibold text-slate-500">
                            <input type="checkbox" x-model="showGrid" class="checkbox h-3.5 w-3.5">
                            Grid 10 mm
                        </label>
                    </div>
                    <div class="card-body">
                        <div class="mx-auto w-full max-w-[820px]">
                            <div class="relative overflow-hidden rounded-lg border border-[#cfd8e6] bg-white shadow-[0_18px_36px_-24px_rgba(11,30,56,0.5)]" style="aspect-ratio: 2 / 1;">
                                @if($template && $template->background_image)
                                    <img src="{{ $template->getBackgroundUrl() }}" alt="Formulir Background" class="absolute inset-0 h-full w-full object-fill">
                                @else
                                    <img src="{{ asset('images/form-keluar-masuk.jpg') }}" alt="Referensi formulir Bukti Uang Masuk/Keluar" class="absolute inset-0 h-full w-full object-fill">
                                @endif
                                <div x-show="showGrid" x-cloak class="pointer-events-none absolute inset-0" style="background-image: linear-gradient(to right, rgba(47,107,255,0.28) 1px, transparent 1px), linear-gradient(to bottom, rgba(47,107,255,0.28) 1px, transparent 1px); background-size: 4.7619% 9.5238%;"></div>
                                <div
                                    x-cloak
                                    class="absolute border-2 border-dashed border-azure-500/70 bg-azure-500/5"
                                    :style="'left:' + (fitQrLeft / formSize.width * 100) + '%; top:' + (y / formSize.height * 100) + '%; width:' + (fitQrWidth / formSize.width * 100) + '%; height:' + (fitQrHeight / formSize.height * 100) + '%;'"
                                >
                                    <img src="{{ $qrDataUri }}" alt="Pratinjau QR Code" class="block h-full w-full object-contain">
                                </div>
                                <div x-show="showLabel" x-cloak class="pointer-events-none absolute whitespace-nowrap text-center leading-none" :style="'left:' + labelLeftPct + '%; top:' + labelTopPct + '%; width:' + labelWidthPct + '%; font-size:' + labelFontPx + 'px;'" style="z-index: 30;">
                                    <span class="font-semibold text-slate-800" x-text="approverName"></span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-center gap-x-4 gap-y-1.5 text-[10.5px] text-slate-500">
                            <span>X <strong class="font-bold text-brand-900" x-text="format(x)"></strong> mm</span>
                            <span>Y <strong class="font-bold text-brand-900" x-text="format(y)"></strong> mm</span>
                            <span>QR <strong class="font-bold text-brand-900" x-text="format(qrWidth) + ' × ' + format(qrHeight)"></strong> mm</span>
                            <span class="text-slate-300">·</span>
                            <span>Formulir {{ $formSize['width'] }} × {{ $formSize['height'] }} mm</span>
                        </div>
                        <p x-show="qrAutoShrunk" x-cloak class="mt-2 text-center text-[10px] font-semibold text-amber-600">
                            QR otomatis diperkecil menjadi <span x-text="format(fitQrWidth) + ' × ' + format(fitQrHeight)"></span> mm
                            agar nama approver tetap muat dan tidak terpotong.
                        </p>
                    </div>
                </div>

                <div class="notice notice-info">
                    <x-icon name="printer" class="mt-0.5 h-4 w-4 shrink-0" />
                    <div>
                        @if($printerProfile?->print_method === 'direct')
                            Metode <strong>Direct Custom Size</strong>: PDF berukuran {{ $formSize['width'] }} × {{ $formSize['height'] }} mm.
                            Cetak pada driver printer dengan custom paper size {{ $formSize['width'] }} × {{ $formSize['height'] }} mm, skala 100%.
                        @else
                            Metode <strong>A4 Overlay</strong>: PDF berukuran A4. Kotak biru putus-putus (saat kalibrasi ON) menunjukkan posisi formulir fisik
                            (<strong>{{ $formSize['width'] }} × {{ $formSize['height'] }} mm</strong>). Tempel formulir asli di kotak tersebut, lalu cetak ulang.
                        @endif
                        Background formulir tidak ikut tercetak — hanya QR Code.
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h2 class="section-title">Pengaturan cetak</h2>
                        </div>
                        <span class="badge badge-brand">mm</span>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="field">
                            <label for="qr_mode" class="field-label">Orientasi kertas / mode cetak</label>
                            @if($printerProfile?->print_method === 'direct')
                                <input id="qr_mode" type="text" value="Custom Size ({{ $formSize['width'] }} × {{ $formSize['height'] }} mm)" class="input" disabled>
                                <p class="mt-1.5 text-[10.5px] leading-relaxed text-slate-400">
                                    Profil printer aktif menggunakan metode <strong class="font-bold text-slate-600">Direct Custom Size</strong>.
                                    PDF dicetak langsung pada ukuran formulir.
                                </p>
                            @else
                                <select id="qr_mode" x-model="mode" class="input">
                                    <option value="portrait">Portrait — A4 tegak (210 × 297 mm)</option>
                                    <option value="universal">Universal / Landscape — A4 samping (297 × 210 mm)</option>
                                </select>
                                <p class="mt-1.5 text-[10.5px] leading-relaxed text-slate-400">
                                    Mode <strong class="font-bold text-slate-600" x-text="mode"></strong> menentukan orientasi PDF.
                                    Posisi formulir di A4 mengikuti profil printer (X: {{ $printerProfile?->getA4FormX() ?? 0 }} mm, Y: {{ $printerProfile?->getA4FormY() ?? 0 }} mm).
                                    Batas X/Y (relatif formulir): X maks. <strong class="font-bold text-slate-600" x-text="maxX()"></strong> mm · Y maks. <strong class="font-bold text-slate-600" x-text="maxY()"></strong> mm.
                                </p>
                            @endif
                        </div>

                        <div>
                            <div class="field-label">Tempat tanda tangan (posisi di formulir)</div>
                            <div class="mt-2 grid grid-cols-2 gap-2">
                                @foreach($presets as $key => $preset)
                                    @php
                                        $presetLabels = [
                                            'menerima' => 'Yang Menerima',
                                            'menyetujui' => 'Menyetujui',
                                            'mengetahui_1' => 'Mengetahui 1',
                                            'mengetahui_2' => 'Mengetahui 2',
                                            'mengetahui' => 'Mengetahui',
                                            'menyerahkan' => 'Yang Menyerahkan',
                                        ];
                                        $label = $presetLabels[$key] ?? ucfirst($key);
                                        $presetData = is_array($preset) ? $preset : ['x' => 0, 'y' => 0];
                                    @endphp
                                    <button
                                        type="button"
                                        @click="applyPreset('{{ $key }}')"
                                        :class="slot === '{{ $key }}' ? 'border-azure-400 bg-azure-50 text-azure-800' : 'border-[#e2e7f0] bg-white text-slate-600 hover:border-azure-200 hover:bg-[#f8faff]'"
                                        class="rounded-xl border px-3 py-2.5 text-left transition"
                                    >
                                        <span class="block text-[10.5px] font-bold">{{ $label }}</span>
                                        <span class="mt-0.5 block text-[9px] opacity-60">{{ $presetData['x'] }} / {{ $presetData['y'] }} mm</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="field">
                                <label for="qr_x" class="field-label">Posisi X di formulir (mm)</label>
                                <input id="qr_x" type="number" x-model.number="x" min="0" :max="maxX()" step="0.5" class="input">
                            </div>
                            <div class="field">
                                <label for="qr_y" class="field-label">Posisi Y di formulir (mm)</label>
                                <input id="qr_y" type="number" x-model.number="y" min="0" :max="maxY()" step="0.5" class="input">
                            </div>
                        </div>

                        <div class="grid grid-cols-4 gap-1.5">
                            <button type="button" class="btn btn-secondary btn-xs" @click="x = Math.max(0, x - 1)">X −1</button>
                            <button type="button" class="btn btn-secondary btn-xs" @click="x = Math.min(maxX(), x + 1)">X +1</button>
                            <button type="button" class="btn btn-secondary btn-xs" @click="y = Math.max(0, y - 1)">Y −1</button>
                            <button type="button" class="btn btn-secondary btn-xs" @click="y = Math.min(maxY(), y + 1)">Y +1</button>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="field">
                                <label for="qr_width" class="field-label">Lebar QR (mm)</label>
                                <input id="qr_width" type="number" x-model.number="qrWidth" min="5" max="100" step="1" class="input">
                            </div>
                            <div class="field">
                                <label for="qr_height" class="field-label">Tinggi QR (mm)</label>
                                <input id="qr_height" type="number" x-model.number="qrHeight" min="5" max="100" step="1" class="input">
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-[#e5e9f2] bg-[#f8fafc] p-3">
                            <input type="checkbox" x-model="calibration" class="checkbox mt-0.5">
                            <span class="text-[10.5px] leading-relaxed text-slate-600">
                                <span class="block font-bold text-slate-700">Sertakan garis bantu kalibrasi</span>
                                Gunakan saat uji coba di kertas kosong A4. Matikan untuk mencetak ke formulir asli.
                            </span>
                        </label>

                        <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-[#e5e9f2] bg-[#f8fafc] p-3">
                            <input type="checkbox" x-model="showLabel" class="checkbox mt-0.5">
                            <span class="text-[10.5px] leading-relaxed text-slate-600">
                                <span class="block font-bold text-slate-700">Tampilkan nama di bawah QR</span>
                                Nama penyetuju (approver) kecil dicetak di bawah QR Code: <strong x-text="approverName"></strong>.
                                Matikan jika tidak ingin nama yang tercetak.
                            </span>
                        </label>

                        <a :href="pdfUrl" target="_blank" rel="noopener" class="btn btn-primary w-full">
                            <x-icon name="printer" /> Print ke Keluar/Masuk
                        </a>

                        <button type="button" class="btn btn-ghost btn-sm w-full" @click="reset()">
                            <x-icon name="refresh" class="h-3.5 w-3.5" /> Reset ke posisi Menyetujui
                        </button>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Panduan cetak presisi</h2>
                    </div>
                    <div class="card-body">
                        <ol class="list-decimal space-y-2.5 pl-4 text-[10.5px] leading-relaxed text-slate-500">
                            @if($printerProfile?->print_method === 'direct')
                                <li>Setel driver printer ke <strong>custom paper size {{ $formSize['width'] }} × {{ $formSize['height'] }} mm</strong> (landscape).</li>
                                <li>Di dialog cetak: <strong>Skala 100% / Actual size</strong>, margin <strong>None</strong>, matikan header/footer.</li>
                                <li>Cetak PDF (kalibrasi ON) ke kertas kosong berukuran sama sebagai uji posisi.</li>
                                <li>Setelah posisi QR sesuai, cetak ulang (kalibrasi OFF) ke formulir asli.</li>
                                <li>Jika bergeser: koreksi Offset X/Y pada profil printer, lalu uji ulang.</li>
                            @else
                                <li>Cetak PDF ke kertas A4 kosong (mode kalibrasi ON) sebagai uji posisi.</li>
                                <li>Di dialog cetak: <strong>Skala 100% / Actual size</strong>, margin <strong>None</strong>, matikan header/footer.</li>
                                <li>PDF akan menampilkan <strong>kotak biru putus-putus</strong> = posisi formulir fisik di atas A4.</li>
                                <li>Tempel formulir asli ({{ $formSize['width'] }} × {{ $formSize['height'] }} mm) persis di dalam kotak biru tersebut.</li>
                                <li>Cetak ulang (kalibrasi OFF) → QR akan jatuh presisi di area tanda tangan formulir.</li>
                                <li>Jika bergeser: ubah X/Y via tombol ±1 mm, cetak ulang kalibrasi, bandingkan, lalu cetak final.</li>
                            @endif
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection