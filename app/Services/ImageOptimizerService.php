<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizerService
{
    /**
     * Store an uploaded image on the public disk, converting it to WebP with optional resizing.
     * Falls back safely to standard Laravel store() if GD/WebP is unavailable or decoding fails.
     */
    public function storeAsWebp(UploadedFile $file, string $directory, int $maxWidth = 1600, int $quality = 82): string
    {
        $directory = trim($directory, '/');

        if (!function_exists('imagewebp')) {
            return $file->store($directory, 'public');
        }

        $sourcePath = $file->getRealPath();
        if (!$sourcePath || !is_readable($sourcePath)) {
            return $file->store($directory, 'public');
        }

        $relativePath = $directory . '/' . Str::random(40) . '.webp';
        $absolutePath = Storage::disk('public')->path($relativePath);

        if ($this->convertFileToWebp($sourcePath, $absolutePath, $maxWidth, $quality)) {
            return $relativePath;
        }

        return $file->store($directory, 'public');
    }

    /**
     * Convert an existing image file on disk to WebP.
     */
    public function convertFileToWebp(string $sourcePath, string $destinationPath, int $maxWidth = 1600, int $quality = 82): bool
    {
        if (!function_exists('imagewebp') || !is_file($sourcePath)) {
            return false;
        }

        $info = @getimagesize($sourcePath);
        if (!$info || empty($info['mime'])) {
            return false;
        }

        $mime = strtolower($info['mime']);
        $image = match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($sourcePath),
            'image/png'               => @imagecreatefrompng($sourcePath),
            'image/webp'              => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            'image/gif'               => @imagecreatefromgif($sourcePath),
            default                   => false,
        };

        if (!$image) {
            return false;
        }

        // Handle palette / transparency safely for PNG/GIF/WebP
        if ($mime !== 'image/jpeg' && $mime !== 'image/jpg') {
            if (!imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }

        $width = imagesx($image);
        $height = imagesy($image);

        if ($maxWidth > 0 && $width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);

            if ($mime !== 'image/jpeg' && $mime !== 'image/jpg') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
            }

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
        }

        $dir = dirname($destinationPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $saved = @imagewebp($image, $destinationPath, $quality);
        imagedestroy($image);

        return $saved && is_file($destinationPath) && filesize($destinationPath) > 0;
    }
}
