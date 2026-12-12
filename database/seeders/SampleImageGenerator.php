<?php

namespace Database\Seeders;

use App\Services\ImageOptimizationService;

class SampleImageGenerator
{
    public function __construct(private readonly ImageOptimizationService $imageService)
    {
    }

    /**
     * Create a scenic, layered Moroccan landscape WebP image + responsive variants.
     *
     * @param  array{0: int, 1: int, 2: int}  $skyTop
     * @param  array{0: int, 1: int, 2: int}  $skyBottom
     * @param  array{0: int, 1: int, 2: int}  $mountainFar
     * @param  array{0: int, 1: int, 2: int}  $duneNear
     * @return array{path: string, width: int, height: int}
     */
    public function createScenicWebp(
        string $folder,
        array $skyTop,
        array $skyBottom,
        array $mountainFar,
        array $duneNear,
        int $width = 1600,
        int $height = 900,
        bool $variants = true,
        int $seed = 1,
        ?string $filename = null,
        int $quality = ImageOptimizationService::DEFAULT_QUALITY,
    ): array {
        $img = imagecreatetruecolor($width, $height);
        imagealphablending($img, true);

        // Smooth sky gradient
        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / max(1, $height - 1);
            $r = (int) ($skyTop[0] + ($skyBottom[0] - $skyTop[0]) * $ratio);
            $g = (int) ($skyTop[1] + ($skyBottom[1] - $skyTop[1]) * $ratio);
            $b = (int) ($skyTop[2] + ($skyBottom[2] - $skyTop[2]) * $ratio);
            $col = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $width, $y, $col);
        }

        // Warm sun / moon glow
        $sunX = (int) ($width * (0.25 + (($seed * 17) % 50) / 100));
        $sunY = (int) ($height * 0.28);
        $sunColor = imagecolorallocatealpha($img, 255, 236, 179, 30);
        imagefilledellipse($img, $sunX, $sunY, (int) ($width * 0.14), (int) ($width * 0.14), $sunColor);
        $sunCore = imagecolorallocatealpha($img, 255, 248, 220, 10);
        imagefilledellipse($img, $sunX, $sunY, (int) ($width * 0.08), (int) ($width * 0.08), $sunCore);

        // Distant Atlas Mountains / Kasbah ridge
        $farCol = imagecolorallocate($img, $mountainFar[0], $mountainFar[1], $mountainFar[2]);
        $farPoints = [0, $height];
        $steps = 16;
        for ($i = 0; $i <= $steps; $i++) {
            $x = (int) (($i / $steps) * $width);
            $wave = sin(($i + $seed) * 0.85) * ($height * 0.08) + cos(($i + $seed) * 1.7) * ($height * 0.04);
            $y = (int) ($height * 0.56 + $wave);
            $farPoints[] = $x;
            $farPoints[] = $y;
        }
        $farPoints[] = $width;
        $farPoints[] = $height;
        imagefilledpolygon($img, $farPoints, $farCol);

        // Midground Sahara dunes / hills
        $midR = (int) (($mountainFar[0] + $duneNear[0]) / 2);
        $midG = (int) (($mountainFar[1] + $duneNear[1]) / 2);
        $midB = (int) (($mountainFar[2] + $duneNear[2]) / 2);
        $midCol = imagecolorallocate($img, $midR, $midG, $midB);
        $midPoints = [0, $height];
        for ($i = 0; $i <= $steps; $i++) {
            $x = (int) (($i / $steps) * $width);
            $wave = sin(($i + $seed * 2) * 0.65) * ($height * 0.06);
            $y = (int) ($height * 0.68 + $wave);
            $midPoints[] = $x;
            $midPoints[] = $y;
        }
        $midPoints[] = $width;
        $midPoints[] = $height;
        imagefilledpolygon($img, $midPoints, $midCol);

        // Foreground sweeping dune
        $nearCol = imagecolorallocate($img, $duneNear[0], $duneNear[1], $duneNear[2]);
        $nearPoints = [0, $height];
        for ($i = 0; $i <= $steps; $i++) {
            $x = (int) (($i / $steps) * $width);
            $wave = cos(($i + $seed) * 0.5) * ($height * 0.05);
            $y = (int) ($height * 0.80 + $wave);
            $nearPoints[] = $x;
            $nearPoints[] = $y;
        }
        $nearPoints[] = $width;
        $nearPoints[] = $height;
        imagefilledpolygon($img, $nearPoints, $nearCol);

        try {
            return $this->imageService->processGdImage($img, $folder, $width, $variants, $filename, $quality);
        } finally {
            imagedestroy($img);
        }
    }

    /**
     * Create a clean transparent WebP brand logo or favicon.
     *
     * @return array{path: string, width: int, height: int}
     */
    public function createLogoWebp(string $folder, bool $lightMode = false, bool $isFavicon = false, ?string $filename = null): array
    {
        $w = $isFavicon ? 64 : 360;
        $h = $isFavicon ? 64 : 96;
        $img = imagecreatetruecolor($w, $h);
        imagesavealpha($img, true);
        $trans = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $trans);

        $amber = imagecolorallocate($img, 217, 119, 6);
        $teal = imagecolorallocate($img, 13, 148, 136);
        $textCol = $lightMode
            ? imagecolorallocate($img, 255, 255, 255)
            : imagecolorallocate($img, 15, 23, 42);

        if ($isFavicon) {
            imagefilledellipse($img, 32, 32, 58, 58, $amber);
            $inner = imagecolorallocate($img, 255, 255, 255);
            imagefilledpolygon($img, [14, 44, 32, 18, 50, 44], $inner);
        } else {
            // Emblem mark
            imagefilledellipse($img, 42, 48, 62, 62, $amber);
            $dune = imagecolorallocate($img, 255, 251, 235);
            imagefilledpolygon($img, [18, 60, 38, 30, 56, 60], $dune);
            imagefilledpolygon($img, [38, 60, 52, 38, 66, 60], $teal);

            // Clean geometric brand lettering using built-in GD font scaled cleanly
            imagestring($img, 5, 86, 26, 'ATLAS & SAHARA', $textCol);
            imagestring($img, 3, 86, 50, 'MOROCCO EXPEDITIONS', $amber);
        }

        try {
            return $this->imageService->processGdImage($img, $folder, $w, false, $filename);
        } finally {
            imagedestroy($img);
        }
    }
}
