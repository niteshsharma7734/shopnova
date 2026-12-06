<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public static function resolveUrl(?string $path, string $fallback = 'images/placeholder-product.jpg'): string
    {
        if ($path) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            if (Storage::disk('public')->exists($path)) {
                return asset('storage/'.$path);
            }
        }

        return asset($fallback);
    }

    public function storeUploadedImage(UploadedFile $file, string $directory = 'products'): string
    {
        $directory = trim($directory, '/');
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = Str::uuid()->toString();

        if ($this->canConvertToWebp($file, $extension)) {
            $webpData = $this->convertToWebp($file->getRealPath(), $extension);
            if ($webpData !== null) {
                $path = "{$directory}/{$filename}.webp";
                Storage::disk('public')->put($path, $webpData);

                return $path;
            }
        }

        return $file->storeAs($directory, "{$filename}.{$extension}", 'public');
    }

    public function delete(?string $path): void
    {
        if ($path && !str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    protected function canConvertToWebp(UploadedFile $file, string $extension): bool
    {
        if (!function_exists('imagewebp')) {
            return false;
        }

        return in_array($extension, ['jpg', 'jpeg', 'png'], true) && is_file($file->getRealPath());
    }

    protected function convertToWebp(string $sourcePath, string $extension): ?string
    {
        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($sourcePath),
            'png' => @imagecreatefrompng($sourcePath),
            default => null,
        };

        if (!$image) {
            return null;
        }

        if ($extension === 'png') {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }

        ob_start();
        $ok = imagewebp($image, null, 85);
        $data = ob_get_clean();
        imagedestroy($image);

        return ($ok && is_string($data) && $data !== '') ? $data : null;
    }
}
