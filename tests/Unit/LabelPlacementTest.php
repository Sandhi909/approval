<?php

namespace Tests\Unit;

use App\Support\LabelPlacement;
use PHPUnit\Framework\TestCase;

class LabelPlacementTest extends TestCase
{
    public function test_it_keeps_the_qr_size_when_the_name_already_fits(): void
    {
        $this->assertSame(15.0, LabelPlacement::fitQrHeight(15, 105, 80, 2.43, 0, 0.8, 3, 10));
    }

    public function test_it_shrinks_the_qr_so_the_name_clears_the_bottom_margin(): void
    {
        $fitted = LabelPlacement::fitQrHeight(15, 105, 87, 2.43, 0, 0.8, 3, 10);

        // 105 - 3 - 87 - 2.43 + 0.8 = 13.37
        $this->assertEqualsWithDelta(13.37, $fitted, 0.01);
        $this->assertLessThan(15, $fitted);
    }

    public function test_it_never_shrinks_below_the_configured_minimum(): void
    {
        $this->assertSame(10.0, LabelPlacement::fitQrHeight(15, 105, 95, 2.43, 0, 0.8, 3, 10));
    }

    public function test_it_leaves_the_qr_alone_when_it_has_no_height(): void
    {
        $this->assertSame(0.0, LabelPlacement::fitQrHeight(0, 105, 87, 2.43, 0, 0.8, 3, 10));
    }
}
