<?php

namespace App\Http\Controllers;

use App\Models\QrVerification;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function show(string $token)
    {
        $verification = $this->resolveVerification($token)?->load([
            'request.requester.department',
            'request.approver.position',
            'request.approver.department',
            'request.category',
        ]);

        if (! $verification) {
            return response()->view('verification.invalid', ['token' => $token], 404);
        }

        $request = $verification->request;
        $revoked = $verification->isRevoked();

        return response()
            ->view('verification.show', compact('verification', 'request', 'revoked'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function qr(Request $request, string $token, QrCodeService $qrCodeService)
    {
        $verification = $this->resolveVerification($token)?->load('request.approver');
        abort_unless($verification, 404);

        $approverName = $verification->request?->approver?->name;
        $label = $request->boolean('label', true) ? $approverName : null;
        $png = $qrCodeService->png($verification->verificationUrl(), 12, 4, 'H', $label, 2.3, 0.4, $qrCodeService::initials($approverName));

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=0, must-revalidate',
        ]);
    }

    public function qrDownload(Request $request, string $token, string $format, QrCodeService $qrCodeService)
    {
        abort_unless(in_array($format, ['png', 'jpg'], true), 404);

        $verification = $this->resolveVerification($token)?->load('request');
        abort_unless($verification, 404);

        $content = $verification->verificationUrl();
        $approverName = $verification->request?->approver?->name;

        // The approver name below the code is optional. The initials badge in
        // the centre is kept so the QR stays identifiable either way.
        $withLabel = $request->boolean('label', true);
        $label = $withLabel ? $approverName : null;
        $initials = $qrCodeService::initials($approverName);

        $binary = $format === 'jpg'
            ? $qrCodeService->jpg($content, 14, 5, 'H', $label, 2.3, 0.4, $initials)
            : $qrCodeService->png($content, 14, 5, 'H', $label, 2.3, 0.4, $initials);

        $number = $verification->request?->request_number;
        $slug = $number ? str_replace(['/', '\\', ' '], '-', $number) : substr($token, 0, 12);
        $suffix = $withLabel ? '' : '-tanpa-nama';

        return response($binary, 200, [
            'Content-Type' => $format === 'jpg' ? 'image/jpeg' : 'image/png',
            'Content-Disposition' => 'attachment; filename="QR-Persetujuan-'.$slug.$suffix.'.'.$format.'"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    /**
     * Accept both the legacy 64-char token and the new short code.
     */
    private function resolveVerification(string $code): ?QrVerification
    {
        if (strlen($code) === 64 && ctype_xdigit($code)) {
            return QrVerification::where('token', $code)->first();
        }

        return QrVerification::where('short_code', $code)->first();
    }
}
