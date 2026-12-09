<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        $settings = [
            'organization_name' => Setting::get('organization_name', 'PT Nusantara Cakrawala'),
            'organization_short_name' => Setting::get('organization_short_name', 'Nusantara'),
            'organization_address' => Setting::get('organization_address', 'Jl. Jenderal Sudirman Kav. 52-53, Jakarta Selatan 12190'),
            'organization_email' => Setting::get('organization_email', 'corporate@nusantara.co.id'),
            'organization_phone' => Setting::get('organization_phone', '+62 21 5140 2200'),
            'verification_note' => Setting::get('verification_note', 'Dokumen ini telah mendapatkan persetujuan melalui sistem Document Approval.'),
            'proof_disclaimer' => Setting::get('proof_disclaimer', 'Persetujuan ini merupakan persetujuan elektronik internal. QR Code berfungsi sebagai sarana verifikasi dan bukan merupakan tanda tangan elektronik tersertifikasi.'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request, AuditService $audit)
    {
        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:120'],
            'organization_short_name' => ['required', 'string', 'max:60'],
            'organization_address' => ['required', 'string', 'max:255'],
            'organization_email' => ['required', 'email', 'max:120'],
            'organization_phone' => ['required', 'string', 'max:40'],
            'verification_note' => ['required', 'string', 'max:255'],
            'proof_disclaimer' => ['required', 'string', 'max:500'],
        ], [
            'organization_name.required' => 'Nama organisasi wajib diisi.',
            'organization_email.email' => 'Format email organisasi tidak valid.',
        ]);

        foreach ($validated as $key => $value) {
            Setting::put($key, $value, $key === 'proof_disclaimer' ? 'documents' : 'organization');
        }

        $audit->record($request->user(), 'settings_updated', 'settings', 'Memperbarui identitas organisasi dan pengaturan dokumen.');

        return back()->with('success', 'Pengaturan aplikasi berhasil disimpan.');
    }
}
