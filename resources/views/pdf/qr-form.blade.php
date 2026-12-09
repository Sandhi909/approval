<!DOCTYPE html>
@php
    $qrWidth = $qrWidth ?? ($size ?? 25);
    $qrHeight = $qrHeight ?? ($qrWidth ?? 25);
    $labelText = $labelText ?? null;
    $labelFontSize = $labelFontSize ?? (float) config('print.label.font_size', 6.0);
    $labelOffsetY = max(0.0, $labelOffsetY ?? (float) config('print.label.offset_y', 0.0));
    // 1 pt == 0.3528 mm (PDF unit). Matches the CSS line-height below.
    $labelLineHeightMm = ($labelFontSize * 1.15) * 25.4 / 72;

    $formX = $formOrigin['x'] ?? 0;
    $formY = $formOrigin['y'] ?? 0;
    $formWidth = $formSize['width'] ?? 210;
    $formHeight = $formSize['height'] ?? 105;

    $labelOverlapMm = max(0.0, (float) config('print.label.overlap_mm', 0.8));
    $labelSafeBottomMm = max(0.0, (float) config('print.label.safe_bottom_mm', 3.0));
    $labelMinQrMm = max(5.0, (float) config('print.label.min_qr_mm', 10.0));

    // The name sits directly under the QR. When that block would land in the
    // printer's non-printable bottom margin, shrink the QR just enough so the
    // name stays on the form instead of being clipped.
    $qrFitWidth = (float) ($qrWidth ?? 25);
    $qrFitHeight = (float) ($qrHeight ?? $qrFitWidth);

    if ($labelText) {
        $available = $formHeight - $labelSafeBottomMm - (($y ?? 0) - $formY) - $labelOffsetY - $labelLineHeightMm + $labelOverlapMm;

        if ($available < $qrFitHeight) {
            $target = \App\Support\LabelPlacement::fitQrHeight(
                $qrFitHeight,
                $formHeight,
                ($y ?? 0) - $formY,
                $labelLineHeightMm,
                $labelOffsetY,
                $labelOverlapMm,
                $labelSafeBottomMm,
                $labelMinQrMm,
            );

            if ($target < $qrFitHeight) {
                $ratio = $target / $qrFitHeight;
                $qrFitWidth *= $ratio;
                $qrFitHeight *= $ratio;
            }
        }
    }

    // Keep the (possibly shrunk) QR centred on the original slot.
    $qrLeft = ($x ?? 0) + ((($qrWidth ?? 25) - $qrFitWidth) / 2);
    $qrTop = $y ?? 0;

    // Widen the label container to the measured text so a long name stays on one line.
    $labelWidth = (float) ($qrFitWidth ?? 15);
    if ($labelText) {
        $fontPath = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf');
        if (is_file($fontPath) && function_exists('imagettfbbox')) {
            $bbox = imagettfbbox($labelFontSize * 96 / 72, 0, $fontPath, $labelText);
            $textWidthMm = abs($bbox[2] - $bbox[0]) * 25.4 / 96;
            $labelWidth = max($labelWidth, $textWidthMm + 1.5);
        } else {
            $labelWidth = max($labelWidth, strlen($labelText) * $labelFontSize * 0.62);
        }
    }
    $labelWidth = min($labelWidth, $formWidth - 1.0);

    $labelLeft = ($x ?? 0) + ((($qrWidth ?? 15) - $labelWidth) / 2);
    $labelLeft = max($formX + 0.5, min($labelLeft, $formX + $formWidth - $labelWidth - 0.5));

    // Print the name tight under the QR (slightly inside the white quiet zone),
    // falling back above the QR only when even that would overflow the form.
    $labelTop = $qrTop + $qrFitHeight + $labelOffsetY - $labelOverlapMm;
    $labelBottomLimit = $formY + $formHeight - 0.1;
    if ($labelTop + $labelLineHeightMm > $labelBottomLimit) {
        $labelTop = max($formY + 0.1, $qrTop - ($labelOffsetY + $labelLineHeightMm));
    }
@endphp
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>QR {{ $requestNumber }}</title>
    <style>
        @page {
            size: {{ $page['width'] }}mm {{ $page['height'] }}mm;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: {{ $page['width'] }}mm;
            height: {{ $page['height'] }}mm;
            background: #ffffff;
            font-family: "DejaVu Sans", sans-serif;
        }

        .page {
            position: relative;
            width: {{ $page['width'] }}mm;
            height: {{ $page['height'] }}mm;
            overflow: hidden;
        }

        /* Form guide box - shows where physical form sits on paper */
        .form-guide {
            position: absolute;
            left: {{ $formOrigin['x'] }}mm;
            top: {{ $formOrigin['y'] }}mm;
            width: {{ $formSize['width'] }}mm;
            height: {{ $formSize['height'] }}mm;
            border: 2mm dashed #2f6bff;
            z-index: 5;
            background: transparent;
            box-sizing: border-box;
            pointer-events: none;
        }

        .form-guide-label {
            position: absolute;
            left: 4mm;
            top: 4mm;
            color: #2f6bff;
            font-size: 8pt;
            background: #ffffffee;
            padding: 2px 6px;
            border-radius: 3px;
            z-index: 10;
            font-weight: bold;
        }

        .qr {
            position: absolute;
            left: {{ $qrLeft }}mm;
            top: {{ $qrTop }}mm;
            width: {{ $qrFitWidth }}mm;
            height: {{ $qrFitHeight }}mm;
            z-index: 10;
        }

        .qr img {
            display: block;
            width: {{ $qrFitWidth }}mm;
            height: {{ $qrFitHeight }}mm;
        }

        .qr-label {
            position: absolute;
            text-align: center;
            font-family: "DejaVu Sans", sans-serif;
            font-size: {{ $labelFontSize ?? 6.0 }}pt;
            line-height: 1.15;
            color: #000000;
            z-index: 11;
            white-space: nowrap;
        }

        .calibration-frame {
            position: absolute;
            left: {{ $qrLeft }}mm;
            top: {{ $qrTop }}mm;
            width: {{ $qrFitWidth }}mm;
            height: {{ $qrFitHeight }}mm;
            border: 0.25mm dashed #2f6bff;
            z-index: 20;
        }

        .grid-line {
            position: absolute;
            background: #dbe3f1;
            z-index: 1;
        }

        .grid-line.vertical {
            top: 0;
            width: 0.15mm;
            height: {{ $page['height'] }}mm;
        }

        .grid-line.horizontal {
            left: 0;
            height: 0.15mm;
            width: {{ $page['width'] }}mm;
        }

        .axis-label {
            position: absolute;
            color: #64748b;
            font-size: 4.5pt;
            line-height: 1;
            z-index: 2;
        }

        .axis-label.top {
            top: 1mm;
            transform: translateX(-50%);
        }

        .axis-label.left {
            left: 1mm;
            transform: translateY(-50%);
        }

        .crosshair {
            position: absolute;
            background: #e11d48;
            z-index: 25;
        }

        .crosshair.horizontal {
            width: 8mm;
            height: 0.2mm;
        }

        .crosshair.vertical {
            width: 0.2mm;
            height: 8mm;
        }

        .calibration-caption {
            position: absolute;
            right: 4mm;
            bottom: 1.5mm;
            color: #334155;
            font-size: 6pt;
            text-align: right;
            z-index: 30;
        }

        .paper-size-label {
            position: absolute;
            left: 4mm;
            bottom: 4mm;
            color: #94a3b8;
            font-size: 5pt;
            z-index: 30;
        }
    </style>
</head>
<body>
    <div class="page">
        @if($calibration)
            <!-- Form guide box (blue dashed) - only for calibration prints -->
            <div class="form-guide" title="Tempel formulir fisik 210×105 mm di sini">
                <div class="form-guide-label">
                    Formulir {{ $formSize['width'] }}×{{ $formSize['height'] }} mm · Origin: {{ $formOrigin['x'] }}, {{ $formOrigin['y'] }} mm
                    · {{ $mode === 'portrait' ? 'A4 Portrait' : ($mode === 'universal' ? 'A4 Landscape' : 'Custom Size') }}
                </div>
            </div>
        @endif

        <!-- QR Code positioned absolutely on paper = form_origin + form_relative_position -->
        <div class="qr">
            <img src="{{ $qrDataUri }}" alt="QR Code {{ $requestNumber }}">
        </div>

        @if(! empty($labelText ?? null))
            <!-- Nama penyetuju (approver) kecil di bawah / di atas QR Code -->
            <div class="qr-label" style="left: {{ $labelLeft }}mm; top: {{ $labelTop }}mm; width: {{ $labelWidth }}mm;">
                {{ $labelText }}
            </div>
        @endif

        @if($calibration)
            <!-- Full-page grid (paper coordinates) -->
            @for($i = 0; $i <= $page['width'] / 10; $i++)
                <div class="grid-line vertical" style="left: {{ $i * 10 }}mm;"></div>
            @endfor

            @for($i = 0; $i <= $page['height'] / 10; $i++)
                <div class="grid-line horizontal" style="top: {{ $i * 10 }}mm;"></div>
            @endfor

            @for($i = 0; $i <= $page['width'] / 20; $i++)
                <div class="axis-label top" style="left: {{ $i * 20 }}mm;">{{ $i * 20 }}</div>
            @endfor

            @for($i = 0; $i <= $page['height'] / 20; $i++)
                <div class="axis-label left" style="left: 1mm; top: {{ $i * 20 }}mm;">{{ $i * 20 }}</div>
            @endfor

            <!-- Crosshair at QR center -->
            <div class="crosshair horizontal" style="left: {{ max(0, $qrLeft + ($qrFitWidth / 2) - 4) }}mm; top: {{ $qrTop + ($qrFitHeight / 2) }}mm;"></div>
            <div class="crosshair vertical" style="left: {{ $qrLeft + ($qrFitWidth / 2) }}mm; top: {{ max(0, $qrTop + ($qrFitHeight / 2) - 4) }}mm;"></div>

            <div class="calibration-caption">
                Kalibrasi {{ $page['width'] }}×{{ $page['height'] }} mm · Form {{ $formSize['width'] }}×{{ $formSize['height'] }} mm @ ({{ $formOrigin['x'] }},{{ $formOrigin['y'] }}) · QR {{ round($qrFitWidth, 1) }}×{{ round($qrFitHeight, 1) }} mm · Paper X {{ $qrLeft }} Y {{ $qrTop }} mm
            </div>

            <div class="paper-size-label">
                Kertas: {{ $page['width'] }} × {{ $page['height'] }} mm (A4 {{ $mode === 'portrait' ? 'Portrait' : 'Landscape' }})
            </div>
        @endif
    </div>
</body>
</html>