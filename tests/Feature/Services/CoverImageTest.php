<?php

namespace Tests\Feature\Services;

use App\Services\CoverImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CoverImageTest extends TestCase
{
    public function testStoresAnyImageAsAJpegAndAWebpCroppedTo1200By630(): void
    {
        $path = CoverImage::store(UploadedFile::fake()->image('carre.png', 800, 800));

        $this->assertStringEndsWith('.jpg', $path);

        $jpeg = getimagesizefromstring(Storage::disk('public')->get($path));
        $webp = getimagesizefromstring(Storage::disk('public')->get(CoverImage::webpPath($path)));

        $this->assertSame([1200, 630, IMAGETYPE_JPEG], [$jpeg[0], $jpeg[1], $jpeg[2]]);
        $this->assertSame([1200, 630, IMAGETYPE_WEBP], [$webp[0], $webp[1], $webp[2]]);
    }

    public function testDeletesTheCoverAndItsWebp(): void
    {
        $path = CoverImage::store(UploadedFile::fake()->image('illustration.jpg', 1200, 630));

        CoverImage::delete($path);

        Storage::disk('public')->assertMissing([$path, CoverImage::webpPath($path)]);
    }
}
