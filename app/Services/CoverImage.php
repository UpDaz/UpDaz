<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores an article cover as a 1200×630 JPEG, used as og:image since not
 * every social network reads WebP, next to a WebP of the same name that
 * pages serve through <picture> (see elements/html/webp-image).
 */
class CoverImage
{
    public const WIDTH = 1200;

    public const HEIGHT = 630;

    private const DIRECTORY = 'articles/covers';

    /**
     * @return string the JPEG's path on the public disk
     */
    public static function store(UploadedFile $file): string
    {
        $source = imagecreatefromstring((string) file_get_contents($file->getRealPath()))
            ?: throw new RuntimeException('Image illisible.');

        $cover = self::cropToCover($source);
        $path = self::DIRECTORY . '/' . Str::random(40) . '.jpg';

        Storage::disk('public')->put($path, self::encode(fn () => imagejpeg($cover, null, 85)));
        Storage::disk('public')->put(self::webpPath($path), self::encode(fn () => imagewebp($cover, null, 80)));

        return $path;
    }

    /**
     * Removes a cover and its WebP.
     */
    public static function delete(string $path): void
    {
        Storage::disk('public')->delete([$path, self::webpPath($path)]);
    }

    public static function webpPath(string $path): string
    {
        return Str::replaceLast('.' . pathinfo($path, PATHINFO_EXTENSION), '.webp', $path);
    }

    /**
     * Scales the image to cover 1200×630 and keeps its centre, on a white
     * background for transparent PNGs that JPEG can't hold.
     */
    private static function cropToCover(GdImage $source): GdImage
    {
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $scale = max(self::WIDTH / $sourceWidth, self::HEIGHT / $sourceHeight);
        $croppedWidth = (int) round(self::WIDTH / $scale);
        $croppedHeight = (int) round(self::HEIGHT / $scale);

        $cover = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagefill($cover, 0, 0, imagecolorallocate($cover, 255, 255, 255));
        imagecopyresampled(
            $cover,
            $source,
            0,
            0,
            intdiv($sourceWidth - $croppedWidth, 2),
            intdiv($sourceHeight - $croppedHeight, 2),
            self::WIDTH,
            self::HEIGHT,
            $croppedWidth,
            $croppedHeight,
        );

        return $cover;
    }

    private static function encode(callable $write): string
    {
        ob_start();
        $write();

        return (string) ob_get_clean();
    }
}
