@extends('layouts.app')

@section('title', 'Preview Template: '.$qrTemplate->label)

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start mb-6">
        <div>
            <a href="{{ route('admin.qr-templates.edit', $qrTemplate) }}" class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-400 transition hover:text-azure-600 mb-2">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke Editor
            </a>
            <h1 class="page-title">Preview Template: {{ $qrTemplate->label }}</h1>
            <p class="page-description">Pratinjau posisi QR Code pada formulir.</p>
        </div>
        <a href="{{ route('admin.qr-templates.edit', $qrTemplate) }}" class="btn btn-primary">
            <x-icon name="pencil" class="h-4 w-4" /> Edit
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mx-auto max-w-[820px]">
                <div class="relative overflow-hidden rounded-lg border border-[#cfd8e6] bg-white shadow-[0_18px_36px_-24px_rgba(11,30,56,0.5)]" style="aspect-ratio: 2 / 1;">
                    @if($qrTemplate->background_image)
                        <img src="{{ $qrTemplate->getBackgroundUrl() }}" alt="Formulir Background" class="absolute inset-0 h-full w-full object-fill">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center bg-[#f5f7fa] text-slate-400">
                            Belum ada background image
                        </div>
                    @endif

                    <!-- Signature Areas -->
                    <div class="absolute inset-0 pointer-events-none">
                        @foreach($signatureAreas as $key => $label)
                            @php
                                $pos = $qrTemplate->getPosition($key) ?? ['x' => 0, 'y' => 0];
                                $formW = $qrTemplate->form_size['width'] ?? 210;
                                $formH = $qrTemplate->form_size['height'] ?? 105;
                            @endphp
                            <div class="absolute border border-dashed border-amber-400/70 bg-amber-50/50"
                                 style="left: {{ $pos['x'] / $formW * 100 }}%; top: {{ $pos['y'] / $formH * 100 }}%; width: 20%; height: 15%; min-width: 40px; min-height: 20px;">
                                <span class="absolute -top-5 left-0 text-[9px] font-bold text-amber-800 bg-amber-50 px-1 rounded">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- QR Code Position (using active template's default position) -->
                    @php
                        $defaultPos = $qrTemplate->getPosition('menyetujui') ?? ['x' => 52, 'y' => 87];
                        $formW = $qrTemplate->form_size['width'] ?? 210;
                        $formH = $qrTemplate->form_size['height'] ?? 105;
                        $qrW = $qrTemplate->qr_size['width'] ?? 15;
                        $qrH = $qrTemplate->qr_size['height'] ?? 15;
                    @endphp
                    <div class="absolute border-2 border-dashed border-azure-500 bg-azure-50/30"
                         style="left: {{ $defaultPos['x'] / $formW * 100 }}%; top: {{ $defaultPos['y'] / $formH * 100 }}%; width: {{ $qrW / $formW * 100 }}%; height: {{ $qrH / $formH * 100 }}%;">
                        <div class="absolute inset-0 flex items-center justify-center text-azure-700 text-xs font-mono">
                            QR CODE ({{ $qrW }}×{{ $qrH }} mm)
                        </div>
                    </div>
                    <div class="absolute text-center leading-none pointer-events-none" style="left: {{ $defaultPos['x'] / $formW * 100 }}%; top: {{ ($defaultPos['y'] + $qrH + 0.6) / $formH * 100 }}%; width: {{ $qrW / $formW * 100 }}%; font-size: {{ 6.5 * 25.4 / 72 }}px;">
                        <span class="font-semibold text-slate-800">Nama Penyetujunya</span>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div class="p-3 bg-[#f8faff] rounded-xl">
                        <p class="text-slate-500">Ukuran Formulir</p>
                        <p class="font-bold text-slate-900">{{ $qrTemplate->form_size['width'] ?? 210 }} × {{ $qrTemplate->form_size['height'] ?? 105 }} mm</p>
                    </div>
                    <div class="p-3 bg-[#f8faff] rounded-xl">
                        <p class="text-slate-500">Ukuran QR Code</p>
                        <p class="font-bold text-slate-900">{{ $qrTemplate->qr_size['width'] ?? 15 }} × {{ $qrTemplate->qr_size['height'] ?? 15 }} mm</p>
                    </div>
                    <div class="p-3 bg-[#f8faff] rounded-xl">
                        <p class="text-slate-500">Posisi Default (Menyetujui)</p>
                        <p class="font-bold text-slate-900">X: {{ $qrTemplate->getPosition('menyetujui')['x'] ?? 52 }} mm, Y: {{ $qrTemplate->getPosition('menyetujui')['y'] ?? 87 }} mm</p>
                    </div>
                    <div class="p-3 bg-[#f8faff] rounded-xl">
                        <p class="text-slate-500">Status</p>
                        <p class="font-bold text-slate-900">{{ $qrTemplate->is_active ? 'Aktif' : 'Tidak Aktif' }}</p>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    <h3 class="font-semibold text-slate-700">Semua Posisi Area Tanda Tangan</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach($signatureAreas as $key => $label)
                            @php
                                $pos = $qrTemplate->getPosition($key) ?? ['x' => 0, 'y' => 0];
                            @endphp
                            <div class="p-3 border border-[#e2e7f0] rounded-xl">
                                <p class="font-medium text-slate-700">{{ $label }}</p>
                                <p class="text-sm text-slate-500 font-mono">X: {{ $pos['x'] }} mm, Y: {{ $pos['y'] }} mm</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection