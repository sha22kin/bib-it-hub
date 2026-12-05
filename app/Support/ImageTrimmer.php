<?php

namespace App\Support;

/**
 * Crops the empty border (transparent, or the same colour as the corner) off an image,
 * so a logo exported on a big canvas still fills the space the theme gives it.
 */
class ImageTrimmer
{
    public static function trim(string $path, int $padding = 2): void
    {
        $data = @file_get_contents($path);
        $type = @getimagesizefromstring((string) $data)[2] ?? null;
        if (! in_array($type, [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_WEBP], true)) {
            return;
        }
        $img = @imagecreatefromstring($data);
        if (! $img) {
            return;
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $bg = imagecolorsforindex($img, imagecolorat($img, 0, 0));
        $isEmpty = function (int $x, int $y) use ($img, $bg): bool {
            $c = imagecolorsforindex($img, imagecolorat($img, $x, $y));
            if ($c['alpha'] >= 120) {
                return true; // (almost) fully transparent
            }

            return $bg['alpha'] < 120
                && abs($c['red'] - $bg['red']) + abs($c['green'] - $bg['green']) + abs($c['blue'] - $bg['blue']) < 30;
        };

        // Step through big images; the result is then padded, so this stays safe.
        $step = max(1, intdiv(max($w, $h), 1200));
        $top = $h; $left = $w; $bottom = -1; $right = -1;
        for ($y = 0; $y < $h; $y += $step) {
            for ($x = 0; $x < $w; $x += $step) {
                if (! $isEmpty($x, $y)) {
                    $top = min($top, $y); $bottom = max($bottom, $y);
                    $left = min($left, $x); $right = max($right, $x);
                }
            }
        }
        if ($bottom < 0) {
            return; // blank image
        }

        $pad = $padding + $step;
        $left = max(0, $left - $pad);
        $top = max(0, $top - $pad);
        $right = min($w - 1, $right + $pad);
        $bottom = min($h - 1, $bottom + $pad);
        if ($left === 0 && $top === 0 && $right === $w - 1 && $bottom === $h - 1) {
            return; // nothing to trim
        }

        $out = imagecrop($img, ['x' => $left, 'y' => $top, 'width' => $right - $left + 1, 'height' => $bottom - $top + 1]);
        if (! $out) {
            return;
        }
        imagealphablending($out, false);
        imagesavealpha($out, true);

        match ($type) {
            IMAGETYPE_PNG => imagepng($out, $path, 9),
            IMAGETYPE_JPEG => imagejpeg($out, $path, 92),
            IMAGETYPE_WEBP => imagewebp($out, $path, 92),
        };
    }
}
