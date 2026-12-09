<?php

namespace App\Http\Controllers;

use App\Models\QrVerification;
use App\Services\QrCodeService;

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

    public function qr(string $token, QrCodeService $qrCodeService)
    {
        $verification = $this->resolveVerification($token)?->load('request.approver');
        abort_unless($verification, 404);

        $label = $verification->request?->approver?->name;
        $png = $qrCodeService->png($verification->verificationUrl(), 12, 4, 'H', $label, 2.3, 0.4, $qrCodeService::initials($label));

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=0, must-revalidate',
        ]);
    }

    public function qrDownload(string $token, string $format, QrCodeService $qrCodeService)
    {
        abort_unless(in_array($format, ['png', 'jpg'], true), 404);

        $verification = $this->resolveVerification($token)?->load('request');
        abort_unless($verification, 404);

        $content = $verification->verificationUrl();
        $label = $verification->request?->approver?->name;

        $binary = $format === 'jpg'
            ? $qrCodeService->jpg($content, 14, 5, 'H', $label, 2.3, 0.4, $qrCodeService::initials($label))
            : $qrCodeService->png($content, 14, 5, 'H', $label, 2.3, 0.4, $qrCodeService::initials($label));

        $number = $verification->request?->request_number;
        $slug = $number ? str_replace(['/', '\\', ' '], '-', $number) : substr($token, 0, 12);

        return response($binary, 200, [
            'Content-Type' => $format === 'jpg' ? 'image/jpeg' : 'image/png',
            'Content-Disposition' => 'attachment; filename="QR-Persetujuan-'.$slug.'.'.$format.'"',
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
