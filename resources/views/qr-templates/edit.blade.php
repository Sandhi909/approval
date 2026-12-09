@extends('layouts.app')

@section('title', 'Editor Template: '.$qrTemplate->label)

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/interactjs@1.10.27/dist/interact.min.js"></script>
@endpush

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start mb-6">
        <div>
            <a href="{{ route('admin.qr-templates.index') }}" class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-400 transition hover:text-azure-600 mb-2">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali
            </a>
            <h1 class="page-title">Editor Visual: {{ $qrTemplate->label }}</h1>
            <p class="page-description">Seret QR Code ke posisi tanda tangan. Koordinat X/Y relatif terhadap sudut kiri atas formulir (landscape 210×105 mm).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.qr-templates.preview', $qrTemplate) }}" target="_blank" class="btn btn-secondary">
                <x-icon name="eye" class="h-4 w-4" /> Preview
            </a>
            @if($qrTemplate->is_active)
                <span class="badge badge-success ml-2">Template Aktif</span>
            @endif
        </div>
    </div>

    <form action="{{ route('admin.qr-templates.update', $qrTemplate) }}" method="POST" enctype="multipart/form-data" class="mb-6" id="template-form">
        @csrf
        @method('PUT')
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="section-title">Pengaturan Template</h2>
            </div>
            <div class="card-body space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="field">
                        <label for="label" class="field-label">Label Template</label>
                        <input type="text" id="label" name="label" value="{{ $qrTemplate->label }}" class="input" required>
                    </div>
                    <div class="field">
                        <label for="background_image" class="field-label">Gambar Background (Scan Formulir)</label>
                        <input type="file" id="background_image" name="background_image" accept="image/*" class="input">
                        @if($qrTemplate->background_image)
                            <p class="mt-1.5 text-[11px] text-slate-500">Saat ini: <a href="{{ $qrTemplate->getBackgroundUrl() }}" target="_blank" class="text-azure-600 underline">Lihat</a></p>
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-4 gap-4">
                    <div class="field">
                        <label for="form_width" class="field-label">Lebar Form (mm)</label>
                        <input type="number" id="form_width" name="form_size[width]" value="{{ $qrTemplate->form_size['width'] ?? 210 }}" min="1" max="1000" step="1" class="input" required>
                    </div>
                    <div class="field">
                        <label for="form_height" class="field-label">Tinggi Form (mm)</label>
                        <input type="number" id="form_height" name="form_size[height]" value="{{ $qrTemplate->form_size['height'] ?? 105 }}" min="1" max="1000" step="1" class="input" required>
                    </div>
                    <div class="field">
                        <label for="qr_width" class="field-label">Lebar QR (mm)</label>
                        <input type="number" id="qr_width" name="qr_size[width]" value="{{ $qrTemplate->qr_size['width'] ?? 15 }}" min="5" max="100" step="1" class="input" required>
                    </div>
                    <div class="field">
                        <label for="qr_height" class="field-label">Tinggi QR (mm)</label>
                        <input type="number" id="qr_height" name="qr_size[height]" value="{{ $qrTemplate->qr_size['height'] ?? 15 }}" min="5" max="100" step="1" class="input" required>
                    </div>
                </div>
                <div class="field">
                    <label for="notes" class="field-label">Catatan</label>
                    <textarea id="notes" name="notes" rows="2" class="input">{{ $qrTemplate->notes }}</textarea>
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" {{ $qrTemplate->is_active ? 'checked' : '' }} class="checkbox">
                        <span class="text-sm text-slate-600">Jadikan template aktif (digunakan untuk cetak otomatis)</span>
                    </label>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="save" class="h-4 w-4" /> Simpan Pengaturan
                    </button>
                </div>
            </div>
        </div>

        <!-- Visual Editor -->
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="section-title">Editor Visual Drag & Drop</h2>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-6">
                    <!-- Canvas Area -->
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-600">
                                    <input type="checkbox" id="show-grid" class="checkbox" checked>
                                    Grid 10 mm
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-600">
                                    <input type="checkbox" id="show-signature-areas" class="checkbox" checked>
                                    Area Tanda Tangan
                                </label>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] text-slate-500">
                                <span>Zoom:</span>
                                <button type="button" id="zoom-out" class="btn btn-ghost btn-xs"><x-icon name="minus" class="h-3.5 w-3.5" /></button>
                                <span id="zoom-level" class="w-16 text-center font-mono">100%</span>
                                <button type="button" id="zoom-in" class="btn btn-ghost btn-xs"><x-icon name="plus" class="h-3.5 w-3.5" /></button>
                                <button type="button" id="zoom-reset" class="btn btn-ghost btn-xs">Reset</button>
                            </div>
                        </div>

                        <div class="relative" id="canvas-container">
                            <div class="relative rounded-lg border border-[#cfd8e6] bg-white shadow-[0_18px_36px_-24px_rgba(11,30,56,0.5)]" id="canvas-wrapper" style="aspect-ratio: {{ $qrTemplate->form_size['width'] ?? 210 }} / {{ $qrTemplate->form_size['height'] ?? 105 }};">
                                <!-- Background Image -->
                                @if($qrTemplate->background_image)
                                    <img src="{{ $qrTemplate->getBackgroundUrl() }}" alt="Formulir Background" id="form-bg" class="absolute inset-0 h-full w-full object-fill">
                                @else
                                    <div id="form-bg-placeholder" class="absolute inset-0 flex items-center justify-center bg-[#f5f7fa] text-slate-400 text-sm">
                                        Belum ada background image. Upload di pengaturan di atas.
                                    </div>
                                @endif

                                <!-- Grid Overlay -->
                                <div id="grid-overlay" class="absolute inset-0 pointer-events-none" style="background-image: linear-gradient(to right, rgba(47,107,255,0.15) 1px, transparent 1px), linear-gradient(to bottom, rgba(47,107,255,0.15) 1px, transparent 1px); background-size: 10% 10%; display: none;"></div>

                                <!-- Signature Areas -->
                                <div id="signature-areas-layer" class="absolute inset-0 pointer-events-none">
                                    @foreach($signatureAreas as $key => $label)
                                        @php
                                            $pos = $qrTemplate->getPosition($key) ?? ['x' => 0, 'y' => 0];
                                        @endphp
                                        <div class="signature-area border-2 border-dashed border-amber-400/70 bg-amber-50/50"
                                             data-area="{{ $key }}"
                                             style="left: {{ $pos['x'] / ($qrTemplate->form_size['width'] ?? 210) * 100 }}%; top: {{ $pos['y'] / ($qrTemplate->form_size['height'] ?? 105) * 100 }}%; width: 20%; height: 15%; min-width: 40px; min-height: 20px;">
                                            <span class="absolute -top-5 left-0 text-[9px] font-bold text-amber-800 bg-amber-50 px-1 rounded">{{ $label }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Draggable QR Code -->
                                <div id="qr-draggable" class="absolute border-2 border-dashed border-azure-500 bg-azure-50/30 cursor-move touch-none"
                                     style="width: {{ ($qrTemplate->qr_size['width'] ?? 15) / ($qrTemplate->form_size['width'] ?? 210) * 100 }}%; height: {{ ($qrTemplate->qr_size['height'] ?? 15) / ($qrTemplate->form_size['height'] ?? 105) * 100 }}%; left: {{ ($qrTemplate->getPosition('menyetujui')['x'] ?? 52) / ($qrTemplate->form_size['width'] ?? 210) * 100 }}%; top: {{ ($qrTemplate->getPosition('menyetujui')['y'] ?? 87) / ($qrTemplate->form_size['height'] ?? 105) * 100 }}%;">
                                    <div class="absolute inset-0 flex items-center justify-center text-azure-700 text-xs font-mono">
                                        QR CODE
                                    </div>
                                    <div class="absolute -bottom-5 left-0 text-[9px] font-bold text-azure-800 bg-azure-50 px-1 rounded">QR Code (drag to move)</div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-[11px] text-slate-500">
                            <span>Form: <strong id="form-size-display">{{ $qrTemplate->form_size['width'] ?? 210 }} × {{ $qrTemplate->form_size['height'] ?? 105 }} mm</strong></span>
                            <span>QR: <strong id="qr-size-display">{{ $qrTemplate->qr_size['width'] ?? 15 }} × {{ $qrTemplate->qr_size['height'] ?? 15 }} mm</strong></span>
                        </div>
                    </div>

                    <!-- Coordinate Panel -->
                    <div class="space-y-4">
                        <div class="rounded-xl border border-[#e2e7f0] bg-[#f8faff] p-4">
                            <h3 class="font-semibold text-slate-700 mb-3">Koordinat QR Code (mm)</h3>
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div class="field">
                                    <label for="qr_x" class="field-label">X (mm)</label>
                                    <input type="number" id="qr_x" value="{{ $qrTemplate->getPosition('menyetujui')['x'] ?? 52 }}" min="0" step="0.5" class="input" readonly>
                                </div>
                                <div class="field">
                                    <label for="qr_y" class="field-label">Y (mm)</label>
                                    <input type="number" id="qr_y" value="{{ $qrTemplate->getPosition('menyetujui')['y'] ?? 87 }}" min="0" step="0.5" class="input" readonly>
                                </div>
                            </div>
                            <p class="text-[11px] text-slate-500">Koordinat di-update otomatis saat drag QR Code. Atau ketik manual lalu tekan Enter.</p>
                        </div>

                        <div class="rounded-xl border border-[#e2e7f0] bg-white p-4">
                            <h3 class="font-semibold text-slate-700 mb-3">Preset Posisi Cepat</h3>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($signatureAreas as $key => $label)
                                    @php
                                        $pos = $qrTemplate->getPosition($key) ?? ['x' => 0, 'y' => 0];
                                    @endphp
                                    <button type="button"
                                        class="preset-btn btn btn-secondary btn-sm text-left"
                                        data-area="{{ $key }}"
                                        data-x="{{ $pos['x'] }}"
                                        data-y="{{ $pos['y'] }}">
                                        <span class="block font-medium">{{ $label }}</span>
                                        <span class="text-[10px] opacity-70">{{ $pos['x'] }}, {{ $pos['y'] }} mm</span>
                                    </button>
                                @endforeach
                            </div>
                            <p class="mt-2 text-[11px] text-slate-500">Klik preset untuk memindahkan QR Code ke posisi area tanda tangan tersebut.</p>
                        </div>

                        <div class="rounded-xl border border-[#e2e7f0] bg-white p-4">
                            <h3 class="font-semibold text-slate-700 mb-3">Semua Posisi Area Tanda Tangan</h3>
                            <div class="space-y-2" id="all-positions">
                                @foreach($signatureAreas as $key => $label)
                                    @php
                                        $pos = $qrTemplate->getPosition($key) ?? ['x' => 0, 'y' => 0];
                                    @endphp
                                    <div class="flex items-center justify-between p-2 bg-[#fafbfc] rounded-lg">
                                        <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
                                        <div class="flex items-center gap-2">
                                            <input type="number" name="positions[{{ $key }}][x]" value="{{ $pos['x'] }}" min="0" step="0.5" class="input input-sm w-16" style="padding: 2px 8px; font-size: 11px;">
                                            <span class="text-slate-400 text-xs">,</span>
                                            <input type="number" name="positions[{{ $key }}][y]" value="{{ $pos['y'] }}" min="0" step="0.5" class="input input-sm w-16" style="padding: 2px 8px; font-size: 11px;">
                                            <span class="text-slate-400 text-xs">mm</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button type="button" id="save-positions" class="btn btn-primary flex-1">
                                <x-icon name="save" class="h-4 w-4" /> Simpan Semua Posisi
                            </button>
                            <button type="button" id="reset-positions" class="btn btn-ghost flex-1">
                                <x-icon name="refresh" class="h-4 w-4" /> Reset ke Default
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvasWrapper = document.getElementById('canvas-wrapper');
    const qrDraggable = document.getElementById('qr-draggable');
    const formBg = document.getElementById('form-bg');
    const gridOverlay = document.getElementById('grid-overlay');
    const signatureAreasLayer = document.getElementById('signature-areas-layer');
    const qrXInput = document.getElementById('qr_x');
    const qrYInput = document.getElementById('qr_y');
    const zoomLevel = document.getElementById('zoom-level');
    const formSizeDisplay = document.getElementById('form-size-display');
    const qrSizeDisplay = document.getElementById('qr-size-display');
    const showGridCheckbox = document.getElementById('show-grid');
    const showSignatureAreasCheckbox = document.getElementById('show-signature-areas');

    let zoom = 1;
    const formWidth = {{ $qrTemplate->form_size['width'] ?? 210 }};
    const formHeight = {{ $qrTemplate->form_size['height'] ?? 105 }};
    const qrWidth = {{ $qrTemplate->qr_size['width'] ?? 15 }};
    const qrHeight = {{ $qrTemplate->qr_size['height'] ?? 15 }};

    // Initialize interact.js for drag
    interact('#qr-draggable').draggable({
        listeners: {
            move(event) {
                const target = event.target;
                const x = (parseFloat(target.style.left) || 0) + event.dx;
                const y = (parseFloat(target.style.top) || 0) + event.dy;

                // Constrain within form boundaries
                const maxX = 100 - parseFloat(target.style.width);
                const maxY = 100 - parseFloat(target.style.height);
                const clampedX = Math.max(0, Math.min(x, maxX));
                const clampedY = Math.max(0, Math.min(y, maxY));

                target.style.left = clampedX + '%';
                target.style.top = clampedY + '%';

                updateCoordinates(clampedX, clampedY);
            },
            end() {
                savePositionToInputs();
            }
        },
        modifiers: [
            interact.modifiers.restrictRect({
                restriction: 'parent',
                endOnly: true
            })
        ]
    });

    function updateCoordinates(percentX, percentY) {
        const mmX = (percentX / 100) * formWidth;
        const mmY = (percentY / 100) * formHeight;
        qrXInput.value = mmX.toFixed(1);
        qrYInput.value = mmY.toFixed(1);
    }

    function savePositionToInputs() {
        const left = parseFloat(qrDraggable.style.left) || 0;
        const top = parseFloat(qrDraggable.style.top) || 0;
        updateCoordinates(left, top);

        // Also update the hidden form inputs for the active signature area
        const activeBtn = document.querySelector('.preset-btn.active');
        const activeArea = activeBtn?.dataset.area || 'menyetujui';
        document.querySelector(`input[name="positions[${activeArea}][x]"]`).value = qrXInput.value;
        document.querySelector(`input[name="positions[${activeArea}][y]"]`).value = qrYInput.value;

        if (activeBtn) {
            activeBtn.dataset.x = qrXInput.value;
            activeBtn.dataset.y = qrYInput.value;
        }
    }

    function setQRPosition(mmX, mmY) {
        const percentX = (mmX / formWidth) * 100;
        const percentY = (mmY / formHeight) * 100;
        const maxX = 100 - parseFloat(qrDraggable.style.width);
        const maxY = 100 - parseFloat(qrDraggable.style.height);
        const clampedX = Math.max(0, Math.min(percentX, maxX));
        const clampedY = Math.max(0, Math.min(percentY, maxY));

        qrDraggable.style.left = clampedX + '%';
        qrDraggable.style.top = clampedY + '%';
        updateCoordinates(clampedX, clampedY);
    }

    // Preset buttons
    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.preset-btn').forEach(b => b.classList.remove('active', 'border-azure-400', 'bg-azure-50', 'text-azure-800'));
            this.classList.add('active', 'border-azure-400', 'bg-azure-50', 'text-azure-800');
            this.classList.remove('border-[#e2e7f0]', 'bg-white', 'text-slate-600');

            const x = parseFloat(this.dataset.x);
            const y = parseFloat(this.dataset.y);
            setQRPosition(x, y);
        });
    });

    // Manual input change
    [qrXInput, qrYInput].forEach(input => {
        input.addEventListener('change', function() {
            const x = parseFloat(qrXInput.value) || 0;
            const y = parseFloat(qrYInput.value) || 0;
            setQRPosition(x, y);
        });
    });

    // All positions inputs
    document.querySelectorAll('#all-positions input').forEach(input => {
        input.addEventListener('change', function() {
            // Position will be saved when form submits
        });
    });

    // Save positions via AJAX
    document.getElementById('save-positions').addEventListener('click', function() {
        const positions = {};
        document.querySelectorAll('#all-positions input').forEach(input => {
            const name = input.name; // positions[key][x]
            const match = name.match(/positions\[([^\]]+)\]\[(x|y)\]/);
            if (match) {
                const key = match[1];
                const coord = match[2];
                if (!positions[key]) positions[key] = {};
                positions[key][coord] = parseFloat(input.value) || 0;
            }
        });

        fetch('{{ route("admin.qr-templates.update-positions", $qrTemplate) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ positions })
        }).then(r => r.json()).then(data => {
            if (data.success) {
                alert('Posisi berhasil disimpan!');
            } else {
                alert('Error: ' + data.message);
            }
        });
    });

    // Reset positions
    document.getElementById('reset-positions').addEventListener('click', function() {
        if (confirm('Reset semua posisi ke default?')) {
            location.reload();
        }
    });

    // Grid toggle
    showGridCheckbox.addEventListener('change', function() {
        gridOverlay.style.display = this.checked ? 'block' : 'none';
    });

    // Signature areas toggle
    showSignatureAreasCheckbox.addEventListener('change', function() {
        signatureAreasLayer.style.display = this.checked ? 'block' : 'none';
    });

    // Zoom controls
    function applyZoom() {
        canvasWrapper.style.transform = `scale(${zoom})`;
        canvasWrapper.style.transformOrigin = 'top left';
        zoomLevel.textContent = Math.round(zoom * 100) + '%';
    }

    document.getElementById('zoom-in').addEventListener('click', () => {
        zoom = Math.min(zoom + 0.25, 3);
        applyZoom();
    });
    document.getElementById('zoom-out').addEventListener('click', () => {
        zoom = Math.max(zoom - 0.25, 0.25);
        applyZoom();
    });
    document.getElementById('zoom-reset').addEventListener('click', () => {
        zoom = 1;
        applyZoom();
    });

    // Initial grid size based on form dimensions
    function updateGrid() {
        const cellWidth = 100 / (formWidth / 10);
        const cellHeight = 100 / (formHeight / 10);
        gridOverlay.style.backgroundSize = `${cellWidth}% ${cellHeight}%`;
    }
    updateGrid();

    // Handle window resize
    window.addEventListener('resize', () => {
        // Canvas will auto-scale via CSS
    });
});
</script>
@endpush