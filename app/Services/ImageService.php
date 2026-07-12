<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageService
{
    private ImageManager $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Compress an image
     */
    public function compress(\Illuminate\Http\UploadedFile $file, string $outputPath, int $quality = 60): array
    {
        $originalExtension = $file->getClientOriginalExtension();
        $outputFileName    = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.' . $originalExtension;
        $fullOutputPath    = $outputPath . DIRECTORY_SEPARATOR . $outputFileName;

        try {
            $image = $this->imageManager->read($file->getPathname());
            $image->save($fullOutputPath, $quality);

            return [
                'output'       => $fullOutputPath,
                'output_name'  => $outputFileName,
                'size'         => filesize($fullOutputPath),
                'download_url' => Storage::url('public/' . $outputFileName),
                'message'      => 'Image compressed successfully!',
            ];
        } catch (\Exception $e) {
            throw new \RuntimeException("Image compression failed: " . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Resize an image
     */
    public function resize(string $filePath, string $outputPath, int $width, int $height, bool $maintainAspectRatio = true): string
    {
        $image = $this->imageManager->read($filePath);
        
        if ($maintainAspectRatio) {
            $image->scale($width, $height);
        } else {
            $image->resize($width, $height);
        }

        $image->save($outputPath);
        return $outputPath;
    }

    /**
     * Crop an image
     */
    public function crop(string $filePath, string $outputPath, int $x, int $y, int $width, int $height): string
    {
        $image = $this->imageManager->read($filePath);
        $image->crop($width, $height, $x, $y);
        $image->save($outputPath);
        return $outputPath;
    }

    /**
     * Rotate an image
     */
    public function rotate(string $filePath, string $outputPath, float $degrees): string
    {
        $image = $this->imageManager->read($filePath);
        $image->rotate($degrees);
        $image->save($outputPath);
        return $outputPath;
    }

    /**
     * Convert image format
     */
    public function convert(string $filePath, string $outputPath, string $format): string
    {
        $image = $this->imageManager->read($filePath);

        $encoded = match ($format) {
            'jpg', 'jpeg' => $image->toJpeg(),
            'png'         => $image->toPng(),
            'webp'        => $image->toWebp(),
            'gif'         => $image->toGif(),
            default       => $image->toJpeg(),
        };

        file_put_contents($outputPath, $encoded);
        return $outputPath;
    }
}
