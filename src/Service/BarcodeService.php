<?php

namespace App\Service;

use Picqer\Barcode\BarcodeGeneratorPNG;

class BarcodeService
{
    private $barcodesPath;

    public function __construct(string $barcodesPath)
    {
        $this->barcodesPath = realpath($barcodesPath);
    }

    public function generateBarCode(string $code): string
    {
        if (!is_dir($this->barcodesPath)) {
            mkdir($this->barcodesPath, 0777, true);
        }

        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($code, $generator::TYPE_CODE_128);
        $barcodeImage = imagecreatefromstring($barcode);

        // Calculate image width and height
        $width = imagesx($barcodeImage);
        $height = imagesy($barcodeImage) + 20; // Add some space for text below the barcode

        // Create a new image with space for text
        $imageWithText = imagecreatetruecolor($width, $height);

        // Set background color to white
        $white = imagecolorallocate($imageWithText, 255, 255, 255);
        imagefilledrectangle($imageWithText, 0, 0, $width, $height, $white);

        // Copy barcode image onto our image
        imagecopy($imageWithText, $barcodeImage, 0, 0, 0, 0, $width, $height - 20);

        // Set text color to black
        $black = imagecolorallocate($imageWithText, 0, 0, 0);

        // Add the text
        $fontSize = 4;
        $textWidth = imagefontwidth($fontSize) * strlen($code);
        $textX = ($width - $textWidth) / 2; // Center the text
        imagestring($imageWithText, $fontSize, $textX, $height - 20, $code, $black);

        // Save the image
        $filename = sprintf('%s.png', uniqid('barcode_', true));
        $filePath = sprintf('%s/%s', rtrim($this->barcodesPath, '/'), $filename);

        // Output the image
        imagepng($imageWithText, $filePath);

        // Clean up
        imagedestroy($barcodeImage);
        imagedestroy($imageWithText);

        return $filePath;
    }
}
