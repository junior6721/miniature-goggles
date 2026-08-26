<?php

namespace App\Services;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class QRCodeService
{
    public function generate(string $text): string
    {
        $qrCode = new QrCode(
            data: $text,
            size: 300,
            margin: 10,
            errorCorrectionLevel: \Endroid\QrCode\ErrorCorrectionLevel::Medium,
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        return 'data:image/png;base64,' . base64_encode($result->getString());
    }
}
