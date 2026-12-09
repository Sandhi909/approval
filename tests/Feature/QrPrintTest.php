<?php

namespace Tests\Feature;

use App\Services\ApprovalService;

class QrPrintTest extends DomainTestCase
{
    public function test_approved_request_can_open_print_page_and_download_pdf(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $paperSize = config('print.paper_size');
        $formSize = config('print.form_size');

        $this->actingAs($requester)
            ->get(route('requests.print-qr', $request))
            ->assertOk()
            ->assertSee('Print ke Keluar/Masuk')
            ->assertSee((string) $formSize['width'])
            ->assertSee((string) $formSize['height']);

        $response = $this->actingAs($requester)->get(route('requests.print-qr.pdf', [
            'approvalRequest' => $request,
            'x' => 56,
            'y' => 83,
            'size' => 16,
            'calibration' => 1,
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_print_page_shows_approver_name_and_label_toggle(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($requester)
            ->get(route('requests.print-qr', $request))
            ->assertOk()
            ->assertSee('Tampilkan nama di bawah QR')
            ->assertSee($approver->name);
    }

    public function test_print_pdf_renders_qr_with_approver_name_label(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $response = $this->actingAs($requester)->get(route('requests.print-qr.pdf', [
            'approvalRequest' => $request,
            'x' => 18,
            'y' => 87,
            'qr_width' => 12,
            'qr_height' => 12,
            'calibration' => 0,
            'mode' => 'portrait',
            'show_label' => 1,
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_pending_request_cannot_be_printed(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->submitRequest($this->makeRequest($requester, $approver), $requester);

        $this->actingAs($requester)
            ->get(route('requests.print-qr', $request))
            ->assertForbidden();

        $this->actingAs($requester)
            ->get(route('requests.print-qr.pdf', [
                'approvalRequest' => $request,
                'x' => 56,
                'y' => 83,
                'size' => 16,
            ]))
            ->assertForbidden();
    }

    public function test_revoked_request_cannot_be_printed(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $admin = $this->makeAdmin();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        app(ApprovalService::class)->revoke($request->fresh(), $admin, 'Koreksi data setelah persetujuan.');

        $this->actingAs($admin)
            ->get(route('requests.print-qr', $request->fresh()))
            ->assertForbidden();
    }

    public function test_unrelated_user_cannot_print_qr(): void
    {
        $requester = $this->makeRequester();
        $otherRequester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($otherRequester)
            ->get(route('requests.print-qr', $request))
            ->assertForbidden();
    }

    public function test_print_position_is_validated(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($requester)
            ->get(route('requests.print-qr.pdf', [
                'approvalRequest' => $request,
                'x' => 999,
                'y' => 83,
                'size' => 16,
            ]))
            ->assertSessionHasErrors('x');
    }

    public function test_portrait_mode_allows_position_up_to_limit(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($requester)
            ->get(route('requests.print-qr.pdf', [
                'approvalRequest' => $request,
                'x' => 150,
                'y' => 50,
                'size' => 16,
                'mode' => 'portrait',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_universal_mode_allows_wide_qr_position(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($requester)
            ->get(route('requests.print-qr.pdf', [
                'approvalRequest' => $request,
                'x' => 150,
                'y' => 50,
                'size' => 16,
                'mode' => 'universal',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_position_beyond_mode_limit_is_rejected(): void
    {
        $requester = $this->makeRequester();
        $approver = $this->makeApprover();
        $request = $this->approveRequest(
            $this->submitRequest($this->makeRequest($requester, $approver), $requester),
            $approver
        );

        $this->actingAs($requester)
            ->get(route('requests.print-qr.pdf', [
                'approvalRequest' => $request,
                'x' => 999,
                'y' => 83,
                'size' => 16,
                'mode' => 'portrait',
            ]))
            ->assertSessionHasErrors('x');
    }
}
