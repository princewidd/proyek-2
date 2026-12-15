<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public static function storeAkunImage(UploadedFile $file): string
    {
        $name = Str::random(40).'.webp';
        $mainPath = 'akun-game/'.$name;
        $thumbPath = self::thumbPath($mainPath);

        $source = self::createImage($file->getRealPath(), (string) $file->getMimeType());
        $main = self::resizeDown($source, 1200);
        $thumb = self::resizeDown($source, 600);

        Storage::disk('public')->makeDirectory('akun-game/thumbs');
        Storage::disk('public')->put($mainPath, self::encodeWebp($main, 82));
        Storage::disk('public')->put($thumbPath, self::encodeWebp($thumb, 78));

        self::destroy($thumb, $main, $source);

        return $mainPath;
    }

    public static function deleteAkunImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'akun-game/')) {
            return;
        }

        Storage::disk('public')->delete([$path, self::thumbPath($path)]);
    }

    public static function thumbPath(string $path): string
    {
        return preg_replace('#^akun-game/#', 'akun-game/thumbs/', $path, 1) ?? $path;
    }

    private static function encodeWebp($image, int $quality): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'img');
        imagewebp($image, $tmp, $quality);
        $contents = (string) file_get_contents($tmp);
        @unlink($tmp);

        return $contents;
    }

    private static function createImage(string $path, string $mime)
    {
        return match ($mime) {
            'image/jpeg', 'image/jpg' => imagecreatefromjpeg($path),
            'image/png' => self::createPng($path),
            'image/webp' => imagecreatefromwebp($path),
            default => imagecreatefromstring((string) file_get_contents($path)),
        };
    }

    private static function createPng(string $path)
    {
        $image = imagecreatefrompng($path);
        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        return $image;
    }

    private static function resizeDown($image, int $maxWidth)
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= $maxWidth) {
            $copy = imagecreatetruecolor($width, $height);
            self::prepareCanvas($copy);
            imagecopy($copy, $image, 0, 0, 0, 0, $width, $height);

            return $copy;
        }

        $newWidth = $maxWidth;
        $newHeight = max(1, (int) round($height * ($maxWidth / $width)));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        self::prepareCanvas($resized);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $resized;
    }

    private static function prepareCanvas($image): void
    {
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $transparent = imagecolorallocatealpha($image, 255, 255, 255, 127);
        imagefilledrectangle($image, 0, 0, imagesx($image), imagesy($image), $transparent);
        imagealphablending($image, true);
    }

    private static function destroy(...$images): void
    {
        foreach ($images as $img) {
            if ($img instanceof \GdImage) {
                imagedestroy($img);
            }
        }
    }
}
