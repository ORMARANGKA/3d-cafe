<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
class MenuPhoto
{
    public static function optimize(string $originalPath): ?string
    {
        try {
            if (! function_exists('imagecreatefromstring') || ! function_exists('imagejpeg')) {
                return null;
            }

            $disk = Storage::disk('public');
            $contents = $disk->get($originalPath);
            $source = @imagecreatefromstring($contents);

            if (! $source) {
                return null;
            }

            $width = imagesx($source);
            $height = imagesy($source);
            $size = min($width, $height, 1600);
            $canvas = imagecreatetruecolor($size, $size);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefill($canvas, 0, 0, $white);
            imagecopyresampled(
                $canvas,
                $source,
                0,
                0,
                0,
                0,
                $size,
                $size,
                $width,
                $height
            );

            ob_start();
            $saved = imagejpeg($canvas, null, 88);
            $jpeg = ob_get_clean();
            imagedestroy($canvas);
            imagedestroy($source);

            if (! $saved || $jpeg === false) {
                return null;
            }

            $basename = pathinfo($originalPath, PATHINFO_FILENAME);
            $optimizedPath = 'menus/optimized/'.$basename.'.jpg';
            $disk->put($optimizedPath, $jpeg);

            return $optimizedPath;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function optimizedUrl(?string $originalPath): ?string
    {
        if (! $originalPath) {
            return null;
        }

        $disk = Storage::disk('public');
        $basename = pathinfo($originalPath, PATHINFO_FILENAME);
        $optimizedPath = 'menus/optimized/'.$basename.'.jpg';

        if ($disk->exists($optimizedPath)) {
            return $disk->url($optimizedPath);
        }

        return $disk->exists($originalPath) ? $disk->url($originalPath) : null;
    }

    public static function deleteVariants(?string $originalPath): void
    {
        if (! $originalPath) {
            return;
        }

        $disk = Storage::disk('public');
        $disk->delete($originalPath);

        $basename = pathinfo($originalPath, PATHINFO_FILENAME);
        $disk->delete('menus/optimized/'.$basename.'.jpg');
    }
}
