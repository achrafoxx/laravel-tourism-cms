<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;

class ImageOptimizationService
{
    public const HERO_WIDTH = 2560;

    public const HERO_QUALITY = 92;

    public const TOUR_WIDTH = 1920;

    public const TOUR_QUALITY = 88;

    public const DEFAULT_WIDTH = 1600;

    public const DEFAULT_QUALITY = 85;

    public const MEDIUM_WIDTH = 800;

    public const THUMB_WIDTH = 400;

    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = ImageManager::usingDriver(Driver::class);
    }

    /**
     * Process an uploaded file into WebP format with optional responsive variants.
     *
     * @return array{path: string, width: int, height: int}
     */
    public function processUpload(
        UploadedFile $file,
        string $folder = 'uploads',
        int $maxWidth = self::DEFAULT_WIDTH,
        bool $generateVariants = true,
        ?string $desiredFilename = null,
        int $quality = self::DEFAULT_QUALITY,
    ): array {
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = $file->getMimeType();

        $disallowedExtensions = ['php', 'phtml', 'php3', 'php4', 'php5', 'phar', 'inc', 'exe', 'sh', 'bat', 'cmd', 'py', 'pl', 'cgi', 'js', 'vbs'];
        if (in_array($extension, $disallowedExtensions, true)) {
            throw new \InvalidArgumentException("Disallowed file extension: {$extension}");
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
        if (! in_array($mime, $allowedMimes, true)) {
            throw new \InvalidArgumentException("Disallowed image MIME type: {$mime}");
        }

        if ($extension === 'svg' || $mime === 'image/svg+xml') {
            return $this->storeSanitizedSvg($file->get(), $folder, $desiredFilename);
        }

        $sourcePath = $file->getRealPath();

        return $this->processFromPath($sourcePath, $folder, $maxWidth, $generateVariants, $desiredFilename, $quality);
    }

    /**
     * Process a local image file into WebP format with responsive variants.
     *
     * @return array{path: string, width: int, height: int}
     */
    public function processFromPath(
        string $sourcePath,
        string $folder = 'uploads',
        int $maxWidth = self::DEFAULT_WIDTH,
        bool $generateVariants = true,
        ?string $desiredFilename = null,
        int $quality = self::DEFAULT_QUALITY,
    ): array {
        $baseName = $this->resolveBaseFilename($folder, $desiredFilename);
        $largePath = $baseName.'.webp';

        $largeImage = $this->manager->decodePath($sourcePath)->orient();
        $largeImage->scaleDown(width: $maxWidth);

        $width = $largeImage->width();
        $height = $largeImage->height();

        $this->saveWebp($largeImage, $largePath, $quality);

        if ($generateVariants) {
            $mediumImage = $this->manager->decodePath($sourcePath)->orient();
            $mediumImage->scaleDown(width: self::MEDIUM_WIDTH);
            $this->saveWebp($mediumImage, $baseName.'_medium.webp', min(85, $quality));

            $thumbImage = $this->manager->decodePath($sourcePath)->orient();
            $thumbImage->scaleDown(width: self::THUMB_WIDTH);
            $this->saveWebp($thumbImage, $baseName.'_thumb.webp', min(82, $quality));
        }

        return [
            'path' => $largePath,
            'width' => $width,
            'height' => $height,
        ];
    }

    /**
     * Process an in-memory GD image into WebP format with responsive variants.
     *
     * @return array{path: string, width: int, height: int}
     */
    public function processGdImage(
        \GdImage $gdImage,
        string $folder = 'uploads',
        int $maxWidth = self::DEFAULT_WIDTH,
        bool $generateVariants = true,
        ?string $desiredFilename = null,
        int $quality = self::DEFAULT_QUALITY,
    ): array {
        $tmpFile = tempnam(sys_get_temp_dir(), 'mt_img_');
        imagepng($gdImage, $tmpFile);

        try {
            return $this->processFromPath($tmpFile, $folder, $maxWidth, $generateVariants, $desiredFilename, $quality);
        } finally {
            if (file_exists($tmpFile)) {
                @unlink($tmpFile);
            }
        }
    }

    /**
     * Delete an image and its responsive variants from public storage.
     */
    public function deleteImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = Storage::disk('public');
        $disk->delete($path);

        if (str_ends_with($path, '.webp')) {
            $base = substr($path, 0, -5);
            $disk->delete([$base.'_medium.webp', $base.'_thumb.webp']);
        }
    }

    /**
     * Build the public URL for a given variant ('large', 'medium', 'thumb').
     */
    public static function variantUrl(?string $path, string $variant = 'large'): string
    {
        if (! $path) {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if ($variant !== 'large' && str_ends_with($path, '.webp')) {
            $candidate = substr($path, 0, -5).'_'.$variant.'.webp';
            if (Storage::disk('public')->exists($candidate)) {
                return asset('storage/'.$candidate);
            }
        }

        return asset('storage/'.$path);
    }

    /**
     * Build a responsive srcset string for WebP images that have generated variants.
     */
    public static function srcset(?string $path, int $largeWidth = self::DEFAULT_WIDTH): string
    {
        if (! $path || ! str_ends_with($path, '.webp')) {
            return '';
        }

        $base = substr($path, 0, -5);
        $disk = Storage::disk('public');
        $sources = [];

        if ($disk->exists($base.'_thumb.webp')) {
            $sources[] = asset('storage/'.$base.'_thumb.webp').' 400w';
        }
        if ($disk->exists($base.'_medium.webp')) {
            $sources[] = asset('storage/'.$base.'_medium.webp').' 800w';
        }
        if ($disk->exists($path)) {
            $sources[] = asset('storage/'.$path).' '.$largeWidth.'w';
        }

        return implode(', ', $sources);
    }

    /**
     * Resolve an SEO-friendly storage path (without file extension) for the given folder and desired filename.
     */
    public function resolveBaseFilename(string $folder, ?string $desiredFilename = null): string
    {
        $folder = trim($folder, '/');

        if ($desiredFilename) {
            $nameWithoutExt = pathinfo($desiredFilename, PATHINFO_FILENAME);
            $slug = Str::slug($nameWithoutExt);
        } else {
            $slug = '';
        }

        if ($slug === '') {
            $slug = Str::uuid()->toString();
        }

        $candidate = $folder.'/'.$slug;
        $disk = Storage::disk('public');

        if ($disk->exists($candidate.'.webp')) {
            $counter = 1;
            while ($disk->exists("{$candidate}-{$counter}.webp")) {
                $counter++;
                if ($counter > 50) {
                    $candidate .= '-'.Str::random(6);

                    return $candidate;
                }
            }
            $candidate .= "-{$counter}";
        }

        return $candidate;
    }

    private function saveWebp(ImageInterface $image, string $storagePath, int $quality = self::DEFAULT_QUALITY): void
    {
        $encoded = $image->encode(new WebpEncoder(quality: $quality));
        Storage::disk('public')->put($storagePath, (string) $encoded);
    }

    /**
     * @return array{path: string, width: int, height: int}
     */
    private function storeSanitizedSvg(string $svgContent, string $folder, ?string $desiredFilename = null): array
    {
        $cleanSvg = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $svgContent) ?? $svgContent;
        $cleanSvg = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/is', '', $cleanSvg) ?? $cleanSvg;

        $slug = $desiredFilename ? Str::slug(pathinfo($desiredFilename, PATHINFO_FILENAME)) : '';
        if ($slug === '') {
            $slug = Str::uuid()->toString();
        }
        $path = trim($folder, '/').'/'.$slug.'.svg';
        Storage::disk('public')->put($path, $cleanSvg);

        return [
            'path' => $path,
            'width' => 64,
            'height' => 64,
        ];
    }
}
