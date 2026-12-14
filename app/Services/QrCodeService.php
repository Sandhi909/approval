<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use GdImage;

class QrCodeService
{
    /**
     * Generate a crisp PNG qr code without requiring the Imagick extension.
     * The background is transparent so the code can be printed or overlaid
     * directly on top of an existing form. An optional approval name is
     * rendered below the code, and optional initials are printed inside a
     * small white badge in the centre.
     */
    public function png(string $content, int $scale = 10, int $margin = 4, string $level = 'H', ?string $label = null, float $labelFontSizeMm = 2.3, float $labelOffsetMm = 0.4, ?string $initials = null): string
    {
        $image = $this->render($content, $scale, $margin, $level, true);
        $blockPx = ($this->moduleCount($content, $level) + ($margin * 2)) * $scale;

        return $this->encodeImage(
            $this->compose($image, $blockPx, $label, $this->resolveInitials($label, $initials), $labelFontSizeMm, $labelOffsetMm, true),
            'png'
        );
    }

    /**
     * Generate a crisp JPG qr code without requiring the Imagick extension.
     * An optional approval name is rendered below the code, and optional
     * initials are printed inside a small white badge in the centre.
     */
    public function jpg(string $content, int $scale = 10, int $margin = 4, string $level = 'H', ?string $label = null, float $labelFontSizeMm = 2.3, float $labelOffsetMm = 0.4, ?string $initials = null, float $quality = 94): string
    {
        $image = $this->render($content, $scale, $margin, $level, false);
        $blockPx = ($this->moduleCount($content, $level) + ($margin * 2)) * $scale;

        return $this->encodeImage(
            $this->compose($image, $blockPx, $label, $this->resolveInitials($label, $initials), $labelFontSizeMm, $labelOffsetMm, false),
            'jpg',
            $quality
        );
    }

    public function dataUri(string $content, int $scale = 10, int $margin = 4, string $level = 'H', ?string $label = null, float $labelFontSizeMm = 2.3, float $labelOffsetMm = 0.4, ?string $initials = null): string
    {
        return 'data:image/png;base64,'.base64_encode($this->png($content, $scale, $margin, $level, $label, $labelFontSizeMm, $labelOffsetMm, $initials));
    }

    /**
     * Derive up to two initials from an approver name, e.g. "Dewi Lestari" => "DL".
     */
    public static function initials(?string $name): string
    {
        $name = trim((string) $name);

        if ($name === '') {
            return '';
        }

        $words = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        // Ignore common academic / honorific prefixes.
        $titles = ['dr', 'drs', 'dra', 'ir', 'prof', 'h', 'hj'];
        $words = array_values(array_filter($words, function (string $word) use ($titles) {
            $normalized = mb_strtolower(rtrim($word, '.'));

            return ! in_array($normalized, $titles, true);
        }));

        if ($words === []) {
            return '';
        }

        if (count($words) === 1) {
            return mb_strtoupper(mb_substr($words[0], 0, 1));
        }

        $first = mb_strtoupper(mb_substr($words[0], 0, 1));
        $second = mb_strtoupper(mb_substr($words[1], 0, 1));

        return $first.$second;
    }

    private function render(string $content, int $scale, int $margin, string $level, bool $transparent): GdImage
    {
        $qr = Encoder::encode($content, $this->correctionLevel($level));
        $matrix = $qr->getMatrix();
        $moduleCount = $matrix->getWidth();
        $size = ($moduleCount + ($margin * 2)) * $scale;

        $image = $this->createCanvas($size, $size, $transparent);
        $dark = imagecolorallocate($image, 0, 0, 0);

        for ($y = 0; $y < $moduleCount; $y++) {
            for ($x = 0; $x < $moduleCount; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $left = ($x + $margin) * $scale;
                    $top = ($y + $margin) * $scale;
                    imagefilledrectangle($image, $left, $top, $left + $scale - 1, $top + $scale - 1, $dark);
                }
            }
        }

        return $image;
    }

    /**
     * Create a white (JPG) or fully transparent (PNG) GD canvas.
     */
    private function createCanvas(int $width, int $height, bool $transparent): GdImage
    {
        $image = imagecreatetruecolor($width, $height);

        if (! $transparent) {
            $white = imagecolorallocate($image, 255, 255, 255);
            imagefilledrectangle($image, 0, 0, $width, $height, $white);

            return $image;
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);
        $clear = imagecolorallocatealpha($image, 0, 0, 0, 127);
        imagefilledrectangle($image, 0, 0, $width, $height, $clear);
        imagealphablending($image, true);

        return $image;
    }

    private function moduleCount(string $content, string $level): int
    {
        $qr = Encoder::encode($content, $this->correctionLevel($level));

        return $qr->getMatrix()->getWidth();
    }

    private function resolveInitials(?string $label, ?string $initials): ?string
    {
        $initials = $initials !== null && trim($initials) !== ''
            ? $initials
            : static::initials($label);

        $initials = trim((string) $initials);

        return $initials === '' ? null : mb_strtoupper(mb_substr($initials, 0, 3));
    }

    /**
     * Draw the initials badge and, when provided, the name below the qr code.
     */
    private function compose(GdImage $qr, int $blockPx, ?string $label, ?string $initials, float $labelFontSizeMm, float $labelOffsetMm, bool $transparent): GdImage
    {
        if ($initials !== null) {
            $this->drawInitialsBadge($qr, $blockPx, $initials);
        }

        if ($label === null || trim($label) === '') {
            return $qr;
        }

        $fontFile = $this->fontFile();
        // The label must scale with the image, not with the printed millimetres,
        // because this bitmap has no reliable DPI attached to it.
        $fontPx = max(14, (int) round($blockPx * 0.05));
        $maxTextWidth = (int) floor($blockPx * 0.94);
        $offsetPx = max(4, (int) round($blockPx * 0.012));

        if ($fontFile !== null) {
            // Shrink the font when the name is too long so it never gets clipped.
            do {
                $bbox = imagettfbbox($fontPx, 0, $fontFile, $label);
                $textWidth = abs($bbox[2] - $bbox[0]);
                $textHeight = abs($bbox[1] - $bbox[7]);
                if ($textWidth <= $maxTextWidth || $fontPx <= 9) {
                    break;
                }
                $fontPx--;
            } while ($fontPx > 9);

            $ascent = abs($bbox[7]);
        } else {
            $font = 5;
            $textWidth = imagefontwidth($font) * strlen($label);
            $textHeight = imagefontheight($font);
            $ascent = $textHeight;
        }

        $newHeight = (int) ceil($blockPx + $offsetPx + $textHeight + $offsetPx);

        $image = $this->createCanvas($blockPx, $newHeight, $transparent);
        $dark = imagecolorallocate($image, 0, 0, 0);

        // Copy the complete QR image (not just one row) into the taller canvas.
        imagecopy($image, $qr, 0, 0, 0, 0, $blockPx, $blockPx);
        imagedestroy($qr);

        if ($fontFile !== null) {
            $x = (int) round(($blockPx - $textWidth) / 2 - $bbox[0]);
            $baseline = (int) round($blockPx + $offsetPx + $ascent);
            imagettftext($image, $fontPx, 0, $x, $baseline, $dark, $fontFile, $label);
        } else {
            $x = (int) round(($blockPx - $textWidth) / 2);
            $baseline = (int) round($blockPx + $offsetPx);
            imagestring($image, $font, $x, $baseline, $label, $dark);
        }

        return $image;
    }

    private function drawInitialsBadge(GdImage $image, int $blockPx, string $initials): void
    {
        $box = (int) round($blockPx * 0.22);
        $box = max(12, min($box, (int) round($blockPx * 0.28)));
        $left = (int) round(($blockPx - $box) / 2);
        $top = (int) round(($blockPx - $box) / 2);

        $white = imagecolorallocate($image, 255, 255, 255);
        $dark = imagecolorallocate($image, 11, 31, 58);

        // White badge keeps the centre readable and is recoverable by EC level H.
        imagefilledrectangle($image, $left, $top, $left + $box, $top + $box, $white);

        $fontFile = $this->fontFile(true);

        if ($fontFile !== null) {
            $fontPx = max(10, (int) round($box * 0.62));
            $maxWidth = (int) floor($box * 0.72);
            $maxHeight = (int) floor($box * 0.62);

            do {
                $bbox = imagettfbbox($fontPx, 0, $fontFile, $initials);
                $textWidth = abs($bbox[2] - $bbox[0]);
                $textHeight = abs($bbox[1] - $bbox[7]);
                if (($textWidth <= $maxWidth && $textHeight <= $maxHeight) || $fontPx <= 8) {
                    break;
                }
                $fontPx--;
            } while ($fontPx > 8);

            $ascent = abs($bbox[7]);
            $x = (int) round($left + (($box - $textWidth) / 2) - $bbox[0]);
            $baseline = (int) round($top + (($box - $textHeight) / 2) + $ascent);

            imagettftext($image, $fontPx, 0, $x, $baseline, $dark, $fontFile, $initials);

            return;
        }

        $font = 5;
        $textWidth = imagefontwidth($font) * strlen($initials);
        $textHeight = imagefontheight($font);
        $x = (int) round($left + (($box - $textWidth) / 2));
        $y = (int) round($top + (($box - $textHeight) / 2));
        imagestring($image, $font, $x, $y, $initials, $dark);
    }

    /**
     * Pick the first available TrueType font for the label / badge.
     */
    private function fontFile(bool $bold = false): ?string
    {
        $candidates = $bold
            ? [
                resource_path('fonts/DejaVuSans-Bold.ttf'),
                resource_path('fonts/arialbd.ttf'),
                'C:\\Windows\\Fonts\\arialbd.ttf',
                'C:\\Windows\\Fonts\\segoeuib.ttf',
                'C:\\Windows\\Fonts\\calibrib.ttf',
                'C:\\Windows\\Fonts\\tahomabd.ttf',
                '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
                '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
            ]
            : [
                resource_path('fonts/DejaVuSans.ttf'),
                resource_path('fonts/arial.ttf'),
                'C:\\Windows\\Fonts\\arial.ttf',
                'C:\\Windows\\Fonts\\segoeui.ttf',
                'C:\\Windows\\Fonts\\calibri.ttf',
                'C:\\Windows\\Fonts\\tahoma.ttf',
                '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
                '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
                '/System/Library/Fonts/Supplemental/Arial.ttf',
            ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function encodeImage(GdImage $image, string $format, float $quality = 94): string
    {
        if ($format === 'jpg') {
            ob_start();
            imagejpeg($image, null, $quality);
            $binary = (string) ob_get_clean();
            imagedestroy($image);

            return $binary;
        }

        ob_start();
        imagepng($image, null, 9);
        $binary = (string) ob_get_clean();
        imagedestroy($image);

        return $binary;
    }

    private function correctionLevel(string $level): ErrorCorrectionLevel
    {
        return match (strtoupper($level)) {
            'L' => ErrorCorrectionLevel::L(),
            'M' => ErrorCorrectionLevel::M(),
            'Q' => ErrorCorrectionLevel::Q(),
            default => ErrorCorrectionLevel::H(),
        };
    }
}
