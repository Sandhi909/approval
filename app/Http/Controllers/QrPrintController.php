<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Models\PrinterProfile;
use App\Models\QrTemplate;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class QrPrintController extends Controller
{
    public function edit(Request $request, ApprovalRequest $approvalRequest, QrCodeService $qrCodeService)
    {
        $this->authorize('view', $approvalRequest);
        $this->ensurePrintable($approvalRequest);

        // Template & printer profile: configured once by admin, reused for every request.
        $template = $approvalRequest->qrTemplate ?? QrTemplate::getDefault() ?? QrTemplate::getActive();
        $printerProfile = $approvalRequest->printerProfile ?? PrinterProfile::getDefault();

        $paperSize = config('print.paper_size');
        $formSize = $template?->form_size ?? config('print.form_size');
        $presets = $template?->positions ?? config('print.presets');
        $defaultSlot = (string) config('print.default_slot', 'menyetujui');
        $qrSize = $template?->qr_size ?? ['width' => 15, 'height' => 15];

        // Default print mode follows the printer profile method.
        $mode = (string) $request->query('mode', $printerProfile?->print_method === 'direct' ? 'custom' : config('print.mode', 'portrait'));
        if (! in_array($mode, ['universal', 'custom', 'portrait'], true)) {
            $mode = 'portrait';
        }

        $slot = (string) $request->query('slot', $defaultSlot);
        if (! array_key_exists($slot, $presets)) {
            $slot = $defaultSlot;
        }

        $preset = $presets[$slot] ?? ['x' => 0, 'y' => 0];
        $limits = config('print.mode_limits', []);
        $maxX = (float) ($limits[$mode]['x'] ?? $formSize['width']);
        $maxY = (float) ($limits[$mode]['y'] ?? $formSize['height']);
        $x = $this->clamp((float) $request->query('x', $preset['x']), 0, $maxX);
        $y = $this->clamp((float) $request->query('y', $preset['y']), 0, $maxY);

        $qrWidth = $this->clamp(
            (float) $request->query('qr_width', $request->query('size', $qrSize['width'] ?? 15)),
            5,
            100
        );
        $qrHeight = $this->clamp(
            (float) $request->query('qr_height', $qrSize['height'] ?? $qrWidth),
            5,
            100
        );
        $size = $qrWidth; // backward compatible value

        $qrDataUri = $qrCodeService->dataUri(
            $approvalRequest->qrVerification->verificationUrl(),
            10,
            4,
            'H',
            null,
            2.3,
            0.4,
            $qrCodeService::initials($approvalRequest->approver?->name)
        );

        $labelEnabled = (bool) config('print.label.enabled', true);
        $labelText = $labelEnabled ? $approvalRequest->approver?->name : null;
        $approverName = $approvalRequest->approver?->name;
        $labelFontSize = (float) config('print.label.font_size', 6.0);
        $labelOffsetY = (float) config('print.label.offset_y', 0.0);
        $labelOverlapMm = (float) config('print.label.overlap_mm', 0.8);
        $labelSafeBottomMm = (float) config('print.label.safe_bottom_mm', 3.0);
        $labelMinQrMm = (float) config('print.label.min_qr_mm', 10.0);

        $formOrigin = $this->resolveOrigin($mode, $printerProfile);

        return view('requests.print-qr', compact(
            'approvalRequest',
            'template',
            'printerProfile',
            'paperSize',
            'formSize',
            'formOrigin',
            'presets',
            'slot',
            'x',
            'y',
            'size',
            'qrWidth',
            'qrHeight',
            'qrSize',
            'qrDataUri',
            'mode',
            'labelEnabled',
            'labelText',
            'approverName',
            'labelFontSize',
            'labelOffsetY',
            'labelOverlapMm',
            'labelSafeBottomMm',
            'labelMinQrMm'
        ));
    }

    public function pdf(Request $request, ApprovalRequest $approvalRequest, QrCodeService $qrCodeService)
    {
        $this->authorize('view', $approvalRequest);
        $this->ensurePrintable($approvalRequest);

        $template = $approvalRequest->qrTemplate ?? QrTemplate::getDefault() ?? QrTemplate::getActive();
        $printerProfile = $approvalRequest->printerProfile ?? PrinterProfile::getDefault();

        $paperSize = config('print.paper_size');
        $formSize = $template?->form_size ?? config('print.form_size');
        $qrSize = $template?->qr_size ?? ['width' => 15, 'height' => 15];

        $mode = (string) $request->query('mode', $printerProfile?->print_method === 'direct' ? 'custom' : config('print.mode', 'portrait'));
        if (! in_array($mode, ['universal', 'custom', 'portrait'], true)) {
            $mode = 'portrait';
        }

        $limits = config('print.mode_limits', []);
        $maxX = (float) ($limits[$mode]['x'] ?? $formSize['width']);
        $maxY = (float) ($limits[$mode]['y'] ?? $formSize['height']);

        $data = $request->validate([
            'x' => ['required', 'numeric', 'min:0', 'max:'.$maxX],
            'y' => ['required', 'numeric', 'min:0', 'max:'.$maxY],
            'size' => ['nullable', 'numeric', 'min:5', 'max:100'],
            'qr_width' => ['nullable', 'numeric', 'min:5', 'max:100'],
            'qr_height' => ['nullable', 'numeric', 'min:5', 'max:100'],
            'calibration' => ['nullable', 'boolean'],
            'mode' => ['nullable', 'in:universal,custom,portrait'],
            'show_label' => ['nullable', 'boolean'],
        ], [
            'x.max' => 'Posisi X tidak boleh melebihi '.$maxX.' mm pada mode cetak ini.',
            'y.max' => 'Posisi Y tidak boleh melebihi '.$maxY.' mm pada mode cetak ini.',
        ]);

        $qrWidth = (float) ($data['qr_width'] ?? $data['size'] ?? $qrSize['width'] ?? 25);
        $qrHeight = (float) ($data['qr_height'] ?? $qrSize['height'] ?? $qrWidth);

        $qrPng = $qrCodeService->png(
            $approvalRequest->qrVerification->verificationUrl(),
            20,
            4,
            'H',
            null,
            2.3,
            0.4,
            $qrCodeService::initials($approvalRequest->approver?->name)
        );

        // Printer profile drives direct (210×105) vs overlay (A4) behaviour.
        $offsetX = $printerProfile?->getOffsetX() ?? 0;
        $offsetY = $printerProfile?->getOffsetY() ?? 0;
        $scale = $printerProfile?->scale ?? 1.0;

        if ($printerProfile?->print_method === 'direct') {
            $mode = 'custom';
            $origin = ['x' => 0, 'y' => 0];
            $pdfPage = $formSize;
        } else {
            $origin = $this->resolveOrigin($mode, $printerProfile);
            $pdfPage = $mode === 'universal'
                ? ['width' => $paperSize['height'], 'height' => $paperSize['width']]  // A4 landscape 297×210
                : ['width' => $paperSize['width'], 'height' => $paperSize['height']]; // A4 portrait 210×297
        }

        // QR coordinate = form origin on paper + scaled form-relative position + calibration offset.
        $qrX = $origin['x'] + ((float) $data['x'] * $scale) + $offsetX;
        $qrY = $origin['y'] + ((float) $data['y'] * $scale) + $offsetY;
        $qrWidthFinal = $qrWidth * $scale;
        $qrHeightFinal = $qrHeight * $scale;

        $labelEnabled = $request->has('show_label')
            ? $request->boolean('show_label')
            : (bool) config('print.label.enabled', true);
        $labelText = $labelEnabled ? $approvalRequest->approver?->name : null;
        $labelFontSize = (float) config('print.label.font_size', 6.0);
        $labelOffsetY = (float) config('print.label.offset_y', 0.0);

        $pdf = Pdf::loadView('pdf.qr-form', [
            'x' => $qrX,
            'y' => $qrY,
            'size' => $qrWidthFinal,
            'qrWidth' => $qrWidthFinal,
            'qrHeight' => $qrHeightFinal,
            'paperSize' => $paperSize,
            'formSize' => $formSize,
            'formOrigin' => $origin,
            'mode' => $mode,
            'calibration' => $request->boolean('calibration'),
            'qrDataUri' => 'data:image/png;base64,'.base64_encode($qrPng),
            'requestNumber' => $approvalRequest->request_number,
            'page' => $pdfPage,
            'labelText' => $labelText,
            'labelFontSize' => $labelFontSize,
            'labelOffsetY' => $labelOffsetY,
        ])
            ->setPaper([0, 0, $this->millimetersToPoints($pdfPage['width']), $this->millimetersToPoints($pdfPage['height'])])
            ->setOptions(['defaultFont' => 'DejaVu Sans']);

        $filename = str_replace(['/', '\\\\'], '-', $approvalRequest->request_number ?: 'pengajuan-'.$approvalRequest->id);

        return $pdf->stream('QR-'.$filename.'.pdf');
    }

    /**
     * Resolve the physical form origin (top-left) on the printed page.
     * For overlay printing the printer profile's a4_form_position is authoritative.
     */
    private function resolveOrigin(string $mode, ?PrinterProfile $printerProfile): array
    {
        if ($mode === 'custom' || $printerProfile?->print_method === 'direct') {
            return ['x' => 0, 'y' => 0];
        }

        if ($printerProfile) {
            return [
                'x' => $printerProfile->getA4FormX(),
                'y' => $printerProfile->getA4FormY(),
            ];
        }

        $config = config('print.form_origin', []);

        return $config[$mode] ?? ['x' => 0, 'y' => 0];
    }

    private function ensurePrintable(ApprovalRequest $approvalRequest): void
    {
        abort_unless(
            $approvalRequest->isApproved() && $approvalRequest->qrVerification,
            403,
            'QR hanya dapat dicetak untuk pengajuan yang telah disetujui.'
        );
    }

    private function clamp(float $value, float $min, float $max): float
    {
        return max($min, min($max, $value));
    }

    private function millimetersToPoints(float $millimeters): float
    {
        return $millimeters * 72 / 25.4;
    }
}
