<?php

namespace Tests\Feature;

use App\Models\ApprovalAttachment;
use App\Services\ApprovalService;

class PublicVerificationTest extends DomainTestCase
{
    public function test_valid_token_displays_public_verification_without_private_data(): void
    {
        $requester = $this->makeRequester(['phone' => '0812 9999 8888']);
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        ApprovalAttachment::create([
            'approval_request_id' => $request->id,
            'uploaded_by' => $requester->id,
            'file_name' => 'lampiran-rahasia-pemohon.pdf',
            'file_path' => 'approval-attachments/'.$request->id.'/lampiran-rahasia.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
        ]);

        $verification = $request->qrVerification;

        $this->get(route('verification.show', $verification->token))
            ->assertOk()
            ->assertSee('Dokumen Terverifikasi')
            ->assertSee($request->title)
            ->assertSee($approver->name)
            ->assertSee($verification->token)
            ->assertDontSee($verification->document_hash)
            ->assertDontSee($request->description)
            ->assertDontSee($request->notes)
            ->assertDontSee($requester->phone)
            ->assertDontSee('lampiran-rahasia-pemohon.pdf')
            ->assertDontSee('approval-attachments');
    }

    public function test_short_verification_url_stays_compatible_with_full_token(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $verification = $request->fresh()->qrVerification;

        $this->assertNotEmpty($verification->short_code);
        $this->assertStringContainsString('/v/'.$verification->short_code, $verification->verificationUrl());
        $this->assertLessThan(strlen(route('verification.show', $verification->token)), strlen($verification->verificationUrl()));

        // New short URL works.
        $this->get($verification->verificationUrl())
            ->assertOk()
            ->assertSee($request->title);

        // QR codes printed before the change (full token) keep working.
        $this->get(route('verification.show', $verification->token))
            ->assertOk()
            ->assertSee($request->title);
    }

    public function test_invalid_token_shows_explicit_error_page(): void
    {
        $this->get(route('verification.show', 'token-tidak-valid'))
            ->assertNotFound()
            ->assertSee('Kode Verifikasi Tidak Ditemukan');

        $this->get(route('verification.show', str_repeat('a', 64)))
            ->assertNotFound()
            ->assertSee('Kode Verifikasi Tidak Ditemukan');
    }

    public function test_revoked_approval_is_explicitly_shown_as_revoked(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $admin = $this->makeAdmin();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $reason = 'Ditemukan koreksi nilai kontrak setelah persetujuan diberikan.';

        app(ApprovalService::class)->revoke($request->fresh(), $admin, $reason);

        $token = $request->fresh()->qrVerification->token;

        $this->get(route('verification.show', $token))
            ->assertOk()
            ->assertSee('Persetujuan Dokumen Dicabut')
            ->assertSee($reason)
            ->assertDontSee('Dokumen Terverifikasi &amp; Disetujui');
    }

    public function test_qr_code_image_is_served_for_valid_token(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->get(route('verification.qr', $request->qrVerification->token))
            ->assertOk()
            ->assertHeader('content-type', 'image/png');
    }

    public function test_qr_code_image_returns_not_found_for_unknown_token(): void
    {
        $this->get(route('verification.qr', str_repeat('b', 64)))
            ->assertNotFound();
    }

    public function test_qr_code_can_be_downloaded_as_png_and_jpg(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $token = $request->qrVerification->token;

        $png = $this->get(route('verification.qr.download', ['token' => $token, 'format' => 'png']));
        $png->assertOk()->assertHeader('content-type', 'image/png');
        $this->assertStringContainsString('attachment', $png->headers->get('content-disposition'));
        $this->assertStringContainsString('.png', $png->headers->get('content-disposition'));
        $this->assertStringStartsWith("\x89PNG", $png->getContent());

        $jpg = $this->get(route('verification.qr.download', ['token' => $token, 'format' => 'jpg']));
        $jpg->assertOk()->assertHeader('content-type', 'image/jpeg');
        $this->assertStringContainsString('attachment', $jpg->headers->get('content-disposition'));
        $this->assertStringContainsString('.jpg', $jpg->headers->get('content-disposition'));
        $this->assertStringStartsWith("\xFF\xD8", $jpg->getContent());
    }

    public function test_qr_download_returns_not_found_for_unknown_token_or_format(): void
    {
        $this->get(route('verification.qr.download', ['token' => str_repeat('c', 64), 'format' => 'png']))
            ->assertNotFound();

        $this->get('/verify/'.str_repeat('d', 64).'/qr/download/gif')
            ->assertNotFound();
    }

    public function test_qr_download_can_omit_the_approver_name_below_the_code(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $token = $request->qrVerification->token;

        $withName = $this->get(route('verification.qr.download', [
            'token' => $token,
            'format' => 'png',
            'label' => 1,
        ]))->assertOk();

        $withoutName = $this->get(route('verification.qr.download', [
            'token' => $token,
            'format' => 'png',
            'label' => 0,
        ]))->assertOk();

        $this->assertStringNotContainsString('tanpa-nama', $withName->headers->get('content-disposition'));
        $this->assertStringContainsString('tanpa-nama', $withoutName->headers->get('content-disposition'));

        $namedImage = imagecreatefromstring($withName->getContent());
        $bareImage = imagecreatefromstring($withoutName->getContent());

        $this->assertNotFalse($namedImage);
        $this->assertNotFalse($bareImage);

        // The named version is taller because of the label under the code.
        $this->assertGreaterThan(imagesx($namedImage), imagesy($namedImage));
        $this->assertSame(imagesx($bareImage), imagesy($bareImage));

        // Both versions remain transparent PNGs.
        $this->assertSame(127, (imagecolorat($bareImage, 1, 1) >> 24) & 0x7F);

        imagedestroy($namedImage);
        imagedestroy($bareImage);
    }

    public function test_pending_request_has_no_qr_code(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->submitRequest($this->makeRequest($requester, $approver), $requester);

        $this->assertNull($request->fresh()->qrVerification);
    }
}
