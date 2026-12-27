<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ImageOptimizer
{
    private const QUALITY = 82;

    private const MAX_FILE_SIZE = 300 * 1024;

    /**
     * Maximum number of pixels accepted before resizing, to keep GD memory usage bounded.
     */
    private const MAX_PIXELS = 30_000_000;

    /**
     * Convert an image on the given disk to WebP with an exact width and height (center-cropped).
     *
     * @return string|null The new path when converted, or null when the file is missing, unsupported, or already at the target size.
     */
    public function toWebpFixed(string $disk, string $path, int $width, int $height, int $quality = self::QUALITY): ?string
    {
        if ($width < 1 || $height < 1) {
            return null;
        }

        $storage = Storage::disk($disk);

        try {
            if ($path === '' || ! $storage->exists($path)) {
                return null;
            }

            $bytes = $storage->get($path);
        } catch (Throwable) {
            return null;
        }

        if (! is_string($bytes) || $bytes === '') {
            return null;
        }

        $size = @getimagesizefromstring($bytes);

        if ($size === false || ($size[0] * $size[1]) > self::MAX_PIXELS) {
            return null;
        }

        $image = @imagecreatefromstring($bytes);

        if (! $image instanceof GdImage) {
            return null;
        }

        try {
            $image = $this->applyExifOrientation($image, $this->localPath($storage, $path));

            $sourceWidth = imagesx($image);
            $sourceHeight = imagesy($image);

            if ($sourceWidth < 1 || $sourceHeight < 1) {
                return null;
            }

            if (Str::endsWith(Str::lower($path), '.webp')
                && $sourceWidth === $width
                && $sourceHeight === $height
                && strlen($bytes) <= self::MAX_FILE_SIZE) {
                return null;
            }

            $image = $this->cropAndResize($image, $width, $height);

            $encoded = $this->encodeWebp($image, $quality);

            if ($encoded === null) {
                return null;
            }

            $newPath = $this->webpPath($path);

            $storage->put($newPath, $encoded, ['visibility' => 'public']);

            if ($newPath !== $path) {
                $storage->delete($path);
            }

            return $newPath;
        } finally {
            imagedestroy($image);
        }
    }

    private function localPath(object $storage, string $path): ?string
    {
        if (! method_exists($storage, 'path')) {
            return null;
        }

        try {
            return $storage->path($path);
        } catch (Throwable) {
            return null;
        }
    }

    private function applyExifOrientation(GdImage $image, ?string $localPath): GdImage
    {
        if ($localPath === null || ! function_exists('exif_read_data') || ! is_readable($localPath)) {
            return $image;
        }

        $exif = @exif_read_data($localPath);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 0) : 0;

        if (! in_array($orientation, [2, 3, 4, 5, 6, 7, 8], true)) {
            return $image;
        }

        $angle = match ($orientation) {
            3, 4 => 180,
            5, 6 => -90,
            7, 8 => 90,
            default => 0,
        };

        if ($angle !== 0) {
            $rotated = imagerotate($image, $angle, 0);

            if ($rotated instanceof GdImage) {
                imagedestroy($image);
                $image = $rotated;
            }
        }

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return $image;
    }

    private function cropAndResize(GdImage $image, int $targetWidth, int $targetHeight): GdImage
    {
        $sourceWidth = imagesx($image);
        $sourceHeight = imagesy($image);
        $sourceRatio = $sourceWidth / $sourceHeight;
        $targetRatio = $targetWidth / $targetHeight;

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = max(1, min($sourceWidth, (int) round($sourceHeight * $targetRatio)));
            $cropX = (int) round(($sourceWidth - $cropWidth) / 2);
            $cropY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = max(1, min($sourceHeight, (int) round($sourceWidth / $targetRatio)));
            $cropX = 0;
            $cropY = (int) round(($sourceHeight - $cropHeight) / 2);
        }

        $resized = imagecreatetruecolor($targetWidth, $targetHeight);

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagefilledrectangle(
            $resized,
            0,
            0,
            $targetWidth,
            $targetHeight,
            imagecolorallocatealpha($resized, 0, 0, 0, 127),
        );

        imagecopyresampled(
            $resized,
            $image,
            0,
            0,
            $cropX,
            $cropY,
            $targetWidth,
            $targetHeight,
            $cropWidth,
            $cropHeight,
        );

        imagedestroy($image);

        return $resized;
    }

    /**
     * Use the highest quality that fits the file-size target whenever possible.
     */
    private function encodeWebp(GdImage $image, int $quality): ?string
    {
        $encoded = $this->encodeWebpAtQuality($image, $quality);

        if ($encoded === null || strlen($encoded) <= self::MAX_FILE_SIZE) {
            return $encoded;
        }

        $smallest = $this->encodeWebpAtQuality($image, 0);

        if ($smallest === null || strlen($smallest) > self::MAX_FILE_SIZE) {
            return $smallest;
        }

        $best = $smallest;
        $low = 1;
        $high = $quality - 1;

        while ($low <= $high) {
            $currentQuality = intdiv($low + $high, 2);
            $candidate = $this->encodeWebpAtQuality($image, $currentQuality);

            if ($candidate !== null && strlen($candidate) <= self::MAX_FILE_SIZE) {
                $best = $candidate;
                $low = $currentQuality + 1;
            } else {
                $high = $currentQuality - 1;
            }
        }

        return $best;
    }

    private function encodeWebpAtQuality(GdImage $image, int $quality): ?string
    {
        ob_start();
        $encoded = imagewebp($image, null, max(0, min(100, $quality)));
        $contents = ob_get_clean();

        if (! $encoded || ! is_string($contents) || $contents === '') {
            return null;
        }

        return $contents;
    }

    private function webpPath(string $path): string
    {
        $directory = pathinfo($path, PATHINFO_DIRNAME);
        $filename = pathinfo($path, PATHINFO_FILENAME);
        $prefix = ($directory === '.' || $directory === '') ? '' : $directory.'/';

        return $prefix.$filename.'.webp';
    }
}
