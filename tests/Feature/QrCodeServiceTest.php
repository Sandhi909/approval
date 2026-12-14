<?php

namespace Tests\Feature;

use App\Services\QrCodeService;
use Tests\TestCase;

class QrCodeServiceTest extends TestCase
{
    public function test_it_derives_two_initials_from_the_approver_name(): void
    {
        $this->assertSame('DL', QrCodeService::initials('Dewi Lestari'));
        $this->assertSame('MR', QrCodeService::initials('Muhammad Rizky Pratama'));
        $this->assertSame('BS', QrCodeService::initials('Dr. Ir. Budi Santoso, M.T.'));
        $this->assertSame('S', QrCodeService::initials('Siti'));
        $this->assertSame('', QrCodeService::initials(null));
        $this->assertSame('', QrCodeService::initials('   '));
    }

    public function test_it_renders_a_png_with_the_initials_badge_and_label(): void
    {
        $service = new QrCodeService;
        $png = $service->png('https://siap.test/v/abc123', 10, 4, 'H', 'Dewi Lestari', 2.3, 0.4, 'DL');

        $this->assertSame("\x89PNG", substr($png, 0, 4));

        $image = imagecreatefromstring($png);
        $this->assertNotFalse($image);
        $this->assertGreaterThan(0, imagesx($image));
        $this->assertGreaterThan(imagesx($image), imagesy($image)); // taller because of the name label
        imagedestroy($image);
    }

    public function test_png_background_is_transparent(): void
    {
        $service = new QrCodeService;
        $png = $service->png('https://siap.test/v/abc123', 10, 4, 'H', 'Dewi Lestari', 2.3, 0.4, 'DL');

        $image = imagecreatefromstring($png);
        $this->assertNotFalse($image);

        $corner = imagecolorat($image, 1, 1);
        $labelArea = imagecolorat($image, 1, imagesy($image) - 2);

        $this->assertSame(127, ($corner >> 24) & 0x7F, 'PNG corner must be fully transparent.');
        $this->assertSame(127, ($labelArea >> 24) & 0x7F, 'PNG area below the name must be transparent.');

        imagedestroy($image);
    }

    public function test_jpg_background_stays_white(): void
    {
        $service = new QrCodeService;
        $jpg = $service->jpg('https://siap.test/v/abc123', 10, 4, 'H', 'Dewi Lestari');

        $image = imagecreatefromstring($jpg);
        $this->assertNotFalse($image);

        $corner = imagecolorat($image, 1, 1);
        $this->assertSame(255, $corner & 0xFF);
        $this->assertSame(255, ($corner >> 8) & 0xFF);
        $this->assertSame(255, ($corner >> 16) & 0xFF);

        imagedestroy($image);
    }
}
