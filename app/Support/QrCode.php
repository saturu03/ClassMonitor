<?php

namespace App\Support;

use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Small wrapper around bacon/bacon-qr-code, replacing the unmaintained
 * simplesoftwareio/simple-qrcode package which conflicts with Bacon v3.
 */
class QrCode
{
    public static function svg(string $content, int $size = 220, int $margin = 1): string
    {
        $writer = new Writer(
            new ImageRenderer(new RendererStyle($size, $margin), new SvgImageBackEnd)
        );

        return $writer->writeString($content);
    }

    public static function png(string $content, int $size = 300, int $margin = 1): string
    {
        return (new Writer(new GDLibRenderer($size, $margin)))->writeString($content);
    }
}
