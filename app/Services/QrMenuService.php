<?php

namespace App\Services;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Common\ErrorCorrectionLevel;
use App\Models\RestaurantTable;

class QrMenuService
{
    /**
     * Generate pure SVG markup of the QR code
     */
    public function generateSvg(string $url, int $size = 280): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        return $writer->writeString($url);
    }

    /**
     * Generate Data URI for SVG QR Code
     */
    public function generateDataUri(string $url, int $size = 280): string
    {
        $svg = $this->generateSvg($url, $size);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Generate high-resolution PNG image with centered brand logo using PHP GD
     */
    public function generatePngWithLogo(string $url, int $targetSize = 800): string
    {
        // High error correction level (Q or H) allows up to 25-30% logo overlay without data loss
        $qr = Encoder::encode($url, ErrorCorrectionLevel::H());
        $matrix = $qr->getMatrix();
        $matrixWidth = $matrix->getWidth();
        $matrixHeight = $matrix->getHeight();

        $quietZone = 4; // modules margin
        $totalModules = $matrixWidth + ($quietZone * 2);
        $moduleSize = (int) floor($targetSize / $totalModules);
        $actualSize = $moduleSize * $totalModules;

        $im = imagecreatetruecolor($actualSize, $actualSize);
        imagesavealpha($im, true);

        // Colors
        $white = imagecolorallocate($im, 255, 255, 255);
        $darkEmerald = imagecolorallocate($im, 4, 20, 17); // #041411 royal dark emerald

        // Fill background white
        imagefilledrectangle($im, 0, 0, $actualSize, $actualSize, $white);

        // Draw QR modules
        for ($y = 0; $y < $matrixHeight; $y++) {
            for ($x = 0; $x < $matrixWidth; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $x1 = ($x + $quietZone) * $moduleSize;
                    $y1 = ($y + $quietZone) * $moduleSize;
                    $x2 = $x1 + $moduleSize;
                    $y2 = $y1 + $moduleSize;
                    imagefilledrectangle($im, $x1, $y1, $x2, $y2, $darkEmerald);
                }
            }
        }

        // Overlay Brand Logo in the Center
        $logoPath = public_resource_path('images/aura/logo.png');
        if (file_exists($logoPath)) {
            $logo = @imagecreatefrompng($logoPath);
            if ($logo) {
                // Size of logo badge: 24% of QR code
                $badgeSize = (int) ($actualSize * 0.24);
                $badgeX = (int) (($actualSize - $badgeSize) / 2);
                $badgeY = (int) (($actualSize - $badgeSize) / 2);

                // Draw rounded white badge behind logo
                $badgeBg = imagecolorallocate($im, 255, 255, 255);
                $badgeBorder = imagecolorallocate($im, 212, 175, 55); // #d4af37 gold border
                
                imagefilledrectangle($im, $badgeX - 4, $badgeY - 4, $badgeX + $badgeSize + 4, $badgeY + $badgeSize + 4, $badgeBg);
                imagerectangle($im, $badgeX - 4, $badgeY - 4, $badgeX + $badgeSize + 4, $badgeY + $badgeSize + 4, $badgeBorder);

                // Resample logo inside badge
                $origW = imagesx($logo);
                $origH = imagesy($logo);
                imagecopyresampled($im, $logo, $badgeX, $badgeY, 0, 0, $badgeSize, $badgeSize, $origW, $origH);
                imagedestroy($logo);
            }
        }

        ob_start();
        imagepng($im, null, 9);
        $pngData = ob_get_clean();
        imagedestroy($im);

        return $pngData;
    }
}

if (!function_exists('public_resource_path')) {
    function public_resource_path(string $path = ''): string
    {
        return public_path($path);
    }
}

