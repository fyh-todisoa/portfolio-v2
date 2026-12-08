<?php

namespace App\Core;

class FaviconGenerator
{
    public static function generate(string $source, string $destination, int $size = 128): bool
    {
        if (!is_file($source) || !function_exists('imagecreatetruecolor')) {
            return false;
        }

        $photo = @imagecreatefrompng($source);
        if (!$photo) {
            return false;
        }

        $canvas = imagecreatetruecolor($size, $size);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);
        imagealphablending($canvas, true);

        $radius = (int) ($size * 0.2);
        $background = imagecolorallocate($canvas, 17, 24, 39);
        imagefilledrectangle($canvas, $radius, 0, $size - $radius - 1, $size - 1, $background);
        imagefilledrectangle($canvas, 0, $radius, $size - 1, $size - $radius - 1, $background);
        foreach ([$radius, $size - $radius - 1] as $x) {
            foreach ([$radius, $size - $radius - 1] as $y) {
                imagefilledellipse($canvas, $x, $y, $radius * 2, $radius * 2, $background);
            }
        }

        $glowCenterX = $size * 0.52;
        $glowCenterY = $size * 0.42;
        $glowRadiusX = $size * 0.82;
        $glowRadiusY = $size * 0.82;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $distanceX = ($x - $glowCenterX) / $glowRadiusX;
                $distanceY = ($y - $glowCenterY) / $glowRadiusY;
                $intensity = max(0, 1 - sqrt($distanceX * $distanceX + $distanceY * $distanceY));
                $blend = 0.55 * $intensity * $intensity;
                $red = (int) round(17 + (15 - 17) * $blend);
                $green = (int) round(24 + (118 - 24) * $blend);
                $blue = (int) round(39 + (110 - 39) * $blend);
                imagesetpixel($canvas, $x, $y, imagecolorallocate($canvas, $red, $green, $blue));
            }
        }

        $dot = imagecolorallocatealpha($canvas, 45, 212, 191, 82);
        for ($y = 9; $y < $size; $y += 10) {
            for ($x = 9; $x < $size; $x += 10) {
                imagesetpixel($canvas, $x, $y, $dot);
            }
        }

        $sourceWidth = imagesx($photo);
        $cropSize = min($sourceWidth, (int) (imagesy($photo) * 0.58));
        $cropX = (int) (($sourceWidth - $cropSize) / 2);
        imagecopyresampled($canvas, $photo, 0, 0, $cropX, 0, $size, $size, $cropSize, $cropSize);

        imagealphablending($canvas, false);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        $cornerRadius = (int) ($size * 0.18);
        for ($y = 0; $y < $cornerRadius; $y++) {
            for ($x = 0; $x < $cornerRadius; $x++) {
                $distance = sqrt(($x - $cornerRadius) ** 2 + ($y - $cornerRadius) ** 2);
                if ($distance > $cornerRadius) {
                    $alpha = min(127, (int) round(($distance - $cornerRadius) * 127));
                    $pixel = imagecolorallocatealpha($canvas, 0, 0, 0, $alpha);
                    imagesetpixel($canvas, $x, $y, $pixel);
                    imagesetpixel($canvas, $size - 1 - $x, $y, $pixel);
                    imagesetpixel($canvas, $x, $size - 1 - $y, $pixel);
                    imagesetpixel($canvas, $size - 1 - $x, $size - 1 - $y, $pixel);
                }
            }
        }
        imagealphablending($canvas, true);

        $generated = imagepng($canvas, $destination, 9);
        if (PHP_VERSION_ID < 80000) {
            imagedestroy($photo);
            imagedestroy($canvas);
        }

        return $generated;
    }
}
