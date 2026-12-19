<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class Base64Image
{
    /**
     * Validasi dan simpan gambar data URI base64 ke disk public.
     *
     * @param  array<int, string>  $allowedMimes
     */
    public static function storePublic(
        string $dataUri,
        string $directory,
        string $prefix,
        array $allowedMimes = ['image/png', 'image/jpeg'],
        int $maxBytes = 2097152
    ): string {
        if (! preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,/', $dataUri, $matches)) {
            throw new InvalidArgumentException('Format foto tidak valid.');
        }

        $declaredMime = strtolower($matches[1]);
        if (! in_array($declaredMime, $allowedMimes, true)) {
            throw new InvalidArgumentException('Format foto tidak didukung.');
        }

        $base64 = substr($dataUri, strpos($dataUri, ',') + 1);
        $decoded = base64_decode($base64, true);

        if ($decoded === false || $decoded === '') {
            throw new InvalidArgumentException('Data foto tidak valid.');
        }

        if (strlen($decoded) > $maxBytes) {
            $maxMb = round($maxBytes / (1024 * 1024), 1);
            throw new InvalidArgumentException("Ukuran foto maksimal {$maxMb} MB.");
        }

        $imageInfo = @getimagesizefromstring($decoded);
        $actualMime = strtolower($imageInfo['mime'] ?? '');

        if ($imageInfo === false || ! in_array($actualMime, $allowedMimes, true)) {
            throw new InvalidArgumentException('File bukan gambar yang valid.');
        }

        $extension = match ($actualMime) {
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            default => 'png',
        };

        $path = trim($directory, '/').'/'.$prefix.'_'.Str::uuid().'.'.$extension;

        if (! Storage::disk('public')->put($path, $decoded)) {
            throw new InvalidArgumentException('Foto gagal disimpan. Silakan coba kembali.');
        }

        return $path;
    }
}
