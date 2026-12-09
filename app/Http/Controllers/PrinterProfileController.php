<?php

namespace App\Http\Controllers;

use App\Models\PrinterProfile;
use App\Models\QrTemplate;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PrinterProfileController extends Controller
{
    public function index()
    {
        $profiles = PrinterProfile::latest()->paginate(10);

        return view('printer-profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('printer-profiles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:printer_profiles,name'],
            'label' => ['required', 'string', 'max:100'],
            'paper_size' => ['required', 'string', 'in:A4,Custom'],
            'offset' => ['nullable', 'array'],
            'offset.x' => ['nullable', 'numeric'],
            'offset.y' => ['nullable', 'numeric'],
            'scale' => ['nullable', 'numeric', 'min:0.5', 'max:2.0'],
            'print_method' => ['required', 'string', 'in:direct,overlay'],
            'a4_form_position' => ['nullable', 'array'],
            'a4_form_position.x' => ['nullable', 'numeric'],
            'a4_form_position.y' => ['nullable', 'numeric'],
            'a4_form_position.rotation' => ['nullable', 'numeric', 'min:0', 'max:360'],
            'is_default' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['offset'] = $data['offset'] ?? ['x' => 0, 'y' => 0];
        $data['scale'] = $data['scale'] ?? 1.0;
        $data['a4_form_position'] = $data['a4_form_position'] ?? ['x' => 0, 'y' => 0, 'rotation' => 0];

        if ($request->boolean('is_default')) {
            PrinterProfile::where('is_default', true)->update(['is_default' => false]);
        }

        PrinterProfile::create($data);

        return redirect()->route('admin.printer-profiles.index')->with('success', 'Profil printer berhasil dibuat.');
    }

    public function edit(PrinterProfile $printerProfile)
    {
        return view('printer-profiles.edit', compact('printerProfile'));
    }

    public function update(Request $request, PrinterProfile $printerProfile)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'paper_size' => ['required', 'string', 'in:A4,Custom'],
            'offset' => ['nullable', 'array'],
            'offset.x' => ['nullable', 'numeric'],
            'offset.y' => ['nullable', 'numeric'],
            'scale' => ['nullable', 'numeric', 'min:0.5', 'max:2.0'],
            'print_method' => ['required', 'string', 'in:direct,overlay'],
            'a4_form_position' => ['nullable', 'array'],
            'a4_form_position.x' => ['nullable', 'numeric'],
            'a4_form_position.y' => ['nullable', 'numeric'],
            'a4_form_position.rotation' => ['nullable', 'numeric', 'min:0', 'max:360'],
            'is_default' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['offset'] = $data['offset'] ?? ['x' => 0, 'y' => 0];
        $data['scale'] = $data['scale'] ?? 1.0;
        $data['a4_form_position'] = $data['a4_form_position'] ?? ['x' => 0, 'y' => 0, 'rotation' => 0];

        if ($request->boolean('is_default')) {
            PrinterProfile::where('is_default', true)->update(['is_default' => false]);
        }

        $printerProfile->update($data);

        return back()->with('success', 'Profil printer berhasil diperbarui.');
    }

    public function destroy(PrinterProfile $printerProfile)
    {
        if ($printerProfile->is_default) {
            return back()->with('error', 'Tidak bisa menghapus profil default. Pilih profil default lain terlebih dahulu.');
        }

        $printerProfile->delete();

        return redirect()->route('admin.printer-profiles.index')->with('success', 'Profil printer dihapus.');
    }

    public function setDefault(PrinterProfile $printerProfile)
    {
        PrinterProfile::where('is_default', true)->update(['is_default' => false]);
        $printerProfile->update(['is_default' => true]);

        return back()->with('success', 'Profil default diubah.');
    }

    public function testPrint(PrinterProfile $printerProfile)
    {
        $templates = QrTemplate::where('is_active', true)->get();
        if ($templates->isEmpty()) {
            $templates = QrTemplate::all();
        }

        return view('printer-profiles.test-print', compact('printerProfile', 'templates'));
    }

    public function generateTestPdf(Request $request, PrinterProfile $printerProfile)
    {
        $request->validate([
            'template_id' => ['required', 'exists:qr_templates,id'],
            'area' => ['required', 'string', 'in:menerima,menyetujui,mengetahui_1,mengetahui_2,menyerahkan'],
            'x' => ['required', 'numeric', 'min:0'],
            'y' => ['required', 'numeric', 'min:0'],
            'size' => ['nullable', 'numeric', 'min:5', 'max:100'],
            'qr_width' => ['nullable', 'numeric', 'min:5', 'max:100'],
            'qr_height' => ['nullable', 'numeric', 'min:5', 'max:100'],
            'calibration' => ['nullable', 'boolean'],
            'copies' => ['nullable', 'integer', 'min:1', 'max:5'],
            'method' => ['required', 'string', 'in:direct,overlay'],
            'form_origin_x' => ['nullable', 'numeric'],
            'form_origin_y' => ['nullable', 'numeric'],
        ]);

        $template = QrTemplate::findOrFail($request->template_id);
        $qrCodeService = app(QrCodeService::class);

        // Generate a dummy QR for test
        $testUrl = route('verification.show', 'TEST-TOKEN-'.time());
        $qrPng = $qrCodeService->png($testUrl, 20, 4, 'H', null, 2.3, 0.4, $qrCodeService::initials($request->user()?->name));

        $formSize = $template->form_size ?? ['width' => 210, 'height' => 105];
        $templateQrSize = $template->qr_size ?? ['width' => 15, 'height' => 15];

        $qrWidth = (float) ($request->qr_width ?? $request->size ?? $templateQrSize['width'] ?? 15);
        $qrHeight = (float) ($request->qr_height ?? $templateQrSize['height'] ?? $qrWidth);

        $offsetX = $printerProfile->getOffsetX();
        $offsetY = $printerProfile->getOffsetY();
        $scale = $printerProfile->scale;

        $scaledX = (float) $request->x * $scale + $offsetX;
        $scaledY = (float) $request->y * $scale + $offsetY;

        if ($request->method === 'direct') {
            // Method A: PDF page is the form size (210×105 mm), form origin is (0,0).
            $pdfPage = ['width' => $formSize['width'], 'height' => $formSize['height']];
            $formOrigin = ['x' => 0, 'y' => 0];
            $qrX = $scaledX;
            $qrY = $scaledY;
            $mode = 'custom';
        } else {
            // Method B: PDF page is A4; form origin comes from the request or printer profile.
            $pdfPage = ['width' => 210, 'height' => 297];
            $formOrigin = [
                'x' => (float) ($request->form_origin_x ?? $printerProfile->getA4FormX()),
                'y' => (float) ($request->form_origin_y ?? $printerProfile->getA4FormY()),
            ];
            $qrX = $formOrigin['x'] + $scaledX;
            $qrY = $formOrigin['y'] + $scaledY;
            $mode = 'portrait';
        }

        $areaLabels = [
            'menerima' => 'Yang Menerima',
            'menyetujui' => 'Menyetujui',
            'mengetahui_1' => 'Mengetahui 1',
            'mengetahui_2' => 'Mengetahui 2',
            'menyerahkan' => 'Yang Menyerahkan',
        ];

        $pdf = Pdf::loadView('pdf.qr-form', [
            'x' => $qrX,
            'y' => $qrY,
            'size' => $qrWidth * $scale,
            'qrWidth' => $qrWidth * $scale,
            'qrHeight' => $qrHeight * $scale,
            'paperSize' => ['width' => 210, 'height' => 297],
            'formSize' => $formSize,
            'formOrigin' => $formOrigin,
            'mode' => $mode,
            'calibration' => $request->boolean('calibration'),
            'qrDataUri' => 'data:image/png;base64,'.base64_encode($qrPng),
            'requestNumber' => 'TEST-'.date('YmdHis'),
            'page' => $pdfPage,
            'labelText' => $areaLabels[$request->input('area')] ?? 'Nama Penyetuju',
            'labelFontSize' => (float) config('print.label.font_size', 6.0),
            'labelOffsetY' => (float) config('print.label.offset_y', 0.0),
        ])
            ->setPaper([0, 0, $this->millimetersToPoints($pdfPage['width']), $this->millimetersToPoints($pdfPage['height'])])
            ->setOptions(['defaultFont' => 'DejaVu Sans']);

        return $pdf->stream('Test-Kalibrasi-'.$printerProfile->name.'.pdf');
    }

    public function generateCalibrationPdf(Request $request, PrinterProfile $printerProfile)
    {
        $request->validate([
            'template_id' => ['required', 'exists:qr_templates,id'],
            'method' => ['required', 'string', 'in:direct,overlay'],
            'form_origin_x' => ['nullable', 'numeric'],
            'form_origin_y' => ['nullable', 'numeric'],
            'form_width' => ['nullable', 'numeric'],
            'form_height' => ['nullable', 'numeric'],
        ]);

        $template = QrTemplate::findOrFail($request->template_id);
        $qrCodeService = app(QrCodeService::class);

        $testUrl = route('verification.show', 'CALIBRATION-'.time());
        $qrPng = $qrCodeService->png($testUrl, 20, 4, 'H', null, 2.3, 0.4, $qrCodeService::initials($request->user()?->name));

        $formSize = [
            'width' => (float) ($request->form_width ?? $template->form_size['width'] ?? 210),
            'height' => (float) ($request->form_height ?? $template->form_size['height'] ?? 105),
        ];
        $templateQrSize = $template->qr_size ?? ['width' => 15, 'height' => 15];

        if ($request->method === 'direct') {
            $pdfPage = $formSize;
            $formOrigin = ['x' => 0, 'y' => 0];
            $mode = 'custom';
        } else {
            $pdfPage = ['width' => 210, 'height' => 297];
            $formOrigin = [
                'x' => (float) ($request->form_origin_x ?? $printerProfile->getA4FormX()),
                'y' => (float) ($request->form_origin_y ?? $printerProfile->getA4FormY()),
            ];
            $mode = 'portrait';
        }

        $pdf = Pdf::loadView('pdf.qr-form', [
            'x' => 0, // Not used for calibration-only
            'y' => 0,
            'size' => (float) $templateQrSize['width'],
            'qrWidth' => (float) $templateQrSize['width'],
            'qrHeight' => (float) $templateQrSize['height'],
            'paperSize' => ['width' => 210, 'height' => 297],
            'formSize' => $formSize,
            'formOrigin' => $formOrigin,
            'mode' => $mode,
            'calibration' => true, // Always show calibration grid
            'qrDataUri' => 'data:image/png;base64,'.base64_encode($qrPng),
            'requestNumber' => 'CALIBRATION-'.date('YmdHis'),
            'page' => $pdfPage,
            'labelText' => 'Nama Penyetuju',
            'labelFontSize' => (float) config('print.label.font_size', 6.0),
            'labelOffsetY' => (float) config('print.label.offset_y', 0.0),
        ])
            ->setPaper([0, 0, $this->millimetersToPoints($pdfPage['width']), $this->millimetersToPoints($pdfPage['height'])])
            ->setOptions(['defaultFont' => 'DejaVu Sans']);

        return $pdf->stream('Kalibrasi-Grid-'.$printerProfile->name.'.pdf');
    }

    private function millimetersToPoints(float $millimeters): float
    {
        return $millimeters * 72 / 25.4;
    }
}
