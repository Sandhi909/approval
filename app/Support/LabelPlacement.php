<?php

namespace App\Support;

class LabelPlacement
{
    /**
     * Shrink the QR just enough so the approver name printed underneath it
     * stays clear of the printer's non-printable bottom margin.
     *
     * All measurements are in millimetres, relative to the physical form.
     */
    public static function fitQrHeight(
        float $qrHeight,
        float $formHeight,
        float $formRelativeY,
        float $labelLineHeight,
        float $offsetY,
        float $overlap,
        float $safeBottom,
        float $minQrHeight,
    ): float {
        if ($qrHeight <= 0) {
            return $qrHeight;
        }

        $available = $formHeight - $safeBottom - $formRelativeY - $offsetY - $labelLineHeight + $overlap;

        if ($available >= $qrHeight) {
            return $qrHeight;
        }

        return min($qrHeight, max($minQrHeight, $available));
    }
}
