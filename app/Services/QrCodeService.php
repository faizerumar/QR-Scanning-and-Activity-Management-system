<?php

namespace App\Services;

use App\Models\Child;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class QrCodeService
{
    /**
     * Generate and save the QR code for one child.
     */
    public function generateForChild(Child $child): string
    {
        if (empty($child->qr_code)) {
            throw new RuntimeException(
                "Child ID {$child->id} does not have a QR code value."
            );
        }

        $renderer = new ImageRenderer(
            new RendererStyle(400, 16),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        // The QR code contains the child's unique QR identifier.
        $qrImage = $writer->writeString($child->qr_code);

        $filePath = 'qrcodes/' . $child->qr_code . '.svg';

        Storage::disk('public')->put($filePath, $qrImage);

        return $filePath;
    }
}