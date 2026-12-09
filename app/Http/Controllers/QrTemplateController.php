<?php

namespace App\Http\Controllers;

use App\Models\QrTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QrTemplateController extends Controller
{
    public function index()
    {
        $templates = QrTemplate::latest()->paginate(10);

        return view('qr-templates.index', compact('templates'));
    }

    public function create()
    {
        return view('qr-templates.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:qr_templates,name'],
            'label' => ['required', 'string', 'max:100'],
            'form_size' => ['required', 'array'],
            'form_size.width' => ['required', 'numeric', 'min:1', 'max:1000'],
            'form_size.height' => ['required', 'numeric', 'min:1', 'max:1000'],
            'qr_size' => ['required', 'array'],
            'qr_size.width' => ['required', 'numeric', 'min:5', 'max:100'],
            'qr_size.height' => ['required', 'numeric', 'min:5', 'max:100'],
            'background_image' => ['nullable', 'image', 'max:5120'],
            'positions' => ['nullable', 'array'],
            'positions.*.x' => ['nullable', 'numeric', 'min:0'],
            'positions.*.y' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('background_image')) {
            $path = $request->file('background_image')->store('qr-templates', 'public');
            $data['background_image'] = $path;
        }

        // Seed sensible default positions when none provided so the template is printable immediately.
        if (empty($data['positions'])) {
            $configPresets = config('print.presets', []);
            $data['positions'] = collect(['menerima', 'menyetujui', 'mengetahui_1', 'mengetahui_2', 'menyerahkan'])
                ->mapWithKeys(fn (string $key) => [
                    $key => [
                        'x' => (float) ($configPresets[$key]['x'] ?? 0),
                        'y' => (float) ($configPresets[$key]['y'] ?? 0),
                    ],
                ])
                ->all();
        }

        if ($request->boolean('is_active')) {
            QrTemplate::where('is_active', true)->update(['is_active' => false]);
        }

        $template = QrTemplate::create($data);

        return redirect()->route('admin.qr-templates.edit', $template)
            ->with('success', 'Template berhasil dibuat. Silakan atur posisi QR di editor visual.');
    }

    public function edit(QrTemplate $qrTemplate)
    {
        $signatureAreas = [
            'menerima' => 'Yang Menerima',
            'menyetujui' => 'Menyetujui',
            'mengetahui_1' => 'Mengetahui 1',
            'mengetahui_2' => 'Mengetahui 2',
            'menyerahkan' => 'Yang Menyerahkan',
        ];

        return view('qr-templates.edit', compact('qrTemplate', 'signatureAreas'));
    }

    public function update(Request $request, QrTemplate $qrTemplate)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'form_size' => ['required', 'array'],
            'form_size.width' => ['required', 'numeric', 'min:1', 'max:1000'],
            'form_size.height' => ['required', 'numeric', 'min:1', 'max:1000'],
            'qr_size' => ['required', 'array'],
            'qr_size.width' => ['required', 'numeric', 'min:5', 'max:100'],
            'qr_size.height' => ['required', 'numeric', 'min:5', 'max:100'],
            'background_image' => ['nullable', 'image', 'max:5120'],
            'positions' => ['nullable', 'array'],
            'positions.*.x' => ['nullable', 'numeric', 'min:0'],
            'positions.*.y' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('background_image')) {
            if ($qrTemplate->background_image) {
                Storage::disk('public')->delete($qrTemplate->background_image);
            }
            $path = $request->file('background_image')->store('qr-templates', 'public');
            $data['background_image'] = $path;
        }

        $data['is_active'] = $request->boolean('is_active');

        if ($data['is_active']) {
            QrTemplate::where('is_active', true)->whereKeyNot($qrTemplate->getKey())->update(['is_active' => false]);
        }

        $qrTemplate->update($data);

        return back()->with('success', 'Template berhasil diperbarui.');
    }

    public function updatePositions(Request $request, QrTemplate $qrTemplate)
    {
        $data = $request->validate([
            'positions' => ['required', 'array'],
            'positions.*.x' => ['required', 'numeric', 'min:0'],
            'positions.*.y' => ['required', 'numeric', 'min:0'],
        ]);

        $qrTemplate->update(['positions' => $data['positions']]);

        return response()->json(['success' => true, 'message' => 'Posisi berhasil disimpan']);
    }

    public function destroy(QrTemplate $qrTemplate)
    {
        if ($qrTemplate->is_active) {
            return back()->with('error', 'Tidak bisa menghapus template aktif. Nonaktifkan terlebih dahulu.');
        }

        if ($qrTemplate->background_image) {
            Storage::disk('public')->delete($qrTemplate->background_image);
        }

        $qrTemplate->delete();

        return redirect()->route('admin.qr-templates.index')->with('success', 'Template dihapus.');
    }

    public function setActive(QrTemplate $qrTemplate)
    {
        QrTemplate::where('is_active', true)->update(['is_active' => false]);
        $qrTemplate->update(['is_active' => true]);

        return back()->with('success', 'Template aktif diubah.');
    }

    public function preview(QrTemplate $qrTemplate)
    {
        $signatureAreas = [
            'menerima' => 'Yang Menerima',
            'menyetujui' => 'Menyetujui',
            'mengetahui_1' => 'Mengetahui 1',
            'mengetahui_2' => 'Mengetahui 2',
            'menyerahkan' => 'Yang Menyerahkan',
        ];

        return view('qr-templates.preview', compact('qrTemplate', 'signatureAreas'));
    }
}
