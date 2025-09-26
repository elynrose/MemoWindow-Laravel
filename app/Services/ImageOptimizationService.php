<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageOptimizationService
{
    private $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Optimize and convert image to WebP format.
     */
    public function optimizeImage($sourcePath, $destinationPath = null, $quality = 85)
    {
        try {
            // If no destination path provided, use same directory with .webp extension
            if (!$destinationPath) {
                $pathInfo = pathinfo($sourcePath);
                $destinationPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
            }

            // Load the image
            $image = $this->imageManager->read($sourcePath);

            // Resize if too large (max 1920px width)
            if ($image->width() > 1920) {
                $image->scaleDown(width: 1920);
            }

            // Optimize and save as WebP
            $image->toWebp($quality)->save($destinationPath);

            // Get file sizes for comparison
            $originalSize = filesize($sourcePath);
            $optimizedSize = filesize($destinationPath);
            $savings = round((($originalSize - $optimizedSize) / $originalSize) * 100, 2);

            Log::info('Image optimized', [
                'source' => $sourcePath,
                'destination' => $destinationPath,
                'original_size' => $originalSize,
                'optimized_size' => $optimizedSize,
                'savings_percent' => $savings
            ]);

            return [
                'success' => true,
                'original_size' => $originalSize,
                'optimized_size' => $optimizedSize,
                'savings_percent' => $savings,
                'destination_path' => $destinationPath
            ];

        } catch (\Exception $e) {
            Log::error('Image optimization failed', [
                'source' => $sourcePath,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Create multiple sizes of an image for responsive design.
     */
    public function createResponsiveImages($sourcePath, $sizes = [320, 640, 1024, 1920])
    {
        $results = [];
        $pathInfo = pathinfo($sourcePath);

        foreach ($sizes as $size) {
            try {
                $destinationPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . "_{$size}w.webp";
                
                $image = $this->imageManager->read($sourcePath);
                
                // Resize maintaining aspect ratio
                $image->scaleDown(width: $size);
                
                // Save as WebP
                $image->toWebp(85)->save($destinationPath);
                
                $results[] = [
                    'size' => $size,
                    'path' => $destinationPath,
                    'file_size' => filesize($destinationPath)
                ];

            } catch (\Exception $e) {
                Log::error('Responsive image creation failed', [
                    'source' => $sourcePath,
                    'size' => $size,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $results;
    }

    /**
     * Compress existing image without format conversion.
     */
    public function compressImage($sourcePath, $quality = 85)
    {
        try {
            $image = $this->imageManager->read($sourcePath);
            
            // Get original format
            $extension = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));
            
            // Compress based on format
            switch ($extension) {
                case 'jpg':
                case 'jpeg':
                    $image->toJpeg($quality)->save($sourcePath);
                    break;
                case 'png':
                    $image->toPng($quality)->save($sourcePath);
                    break;
                case 'webp':
                    $image->toWebp($quality)->save($sourcePath);
                    break;
            }

            Log::info('Image compressed', [
                'source' => $sourcePath,
                'quality' => $quality
            ]);

            return [
                'success' => true,
                'path' => $sourcePath
            ];

        } catch (\Exception $e) {
            Log::error('Image compression failed', [
                'source' => $sourcePath,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate thumbnail for an image.
     */
    public function generateThumbnail($sourcePath, $width = 300, $height = 300, $crop = true)
    {
        try {
            $pathInfo = pathinfo($sourcePath);
            $thumbnailPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_thumb.webp';

            $image = $this->imageManager->read($sourcePath);

            if ($crop) {
                $image->cover($width, $height);
            } else {
                $image->scaleDown(width: $width, height: $height);
            }

            $image->toWebp(90)->save($thumbnailPath);

            return [
                'success' => true,
                'thumbnail_path' => $thumbnailPath,
                'file_size' => filesize($thumbnailPath)
            ];

        } catch (\Exception $e) {
            Log::error('Thumbnail generation failed', [
                'source' => $sourcePath,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Batch optimize all images in a directory.
     */
    public function batchOptimize($directory, $recursive = true)
    {
        $results = [];
        $files = $this->getImageFiles($directory, $recursive);

        foreach ($files as $file) {
            $result = $this->optimizeImage($file);
            $results[] = array_merge(['file' => $file], $result);
        }

        return $results;
    }

    /**
     * Get all image files in a directory.
     */
    private function getImageFiles($directory, $recursive = true)
    {
        $files = [];
        $extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];

        if ($recursive) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($directory)
            );
        } else {
            $iterator = new \DirectoryIterator($directory);
        }

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $extension = strtolower($file->getExtension());
                if (in_array($extension, $extensions)) {
                    $files[] = $file->getPathname();
                }
            }
        }

        return $files;
    }

    /**
     * Get image optimization statistics.
     */
    public function getOptimizationStats($directory)
    {
        $files = $this->getImageFiles($directory);
        $stats = [
            'total_files' => count($files),
            'total_original_size' => 0,
            'total_optimized_size' => 0,
            'total_savings' => 0,
            'webp_files' => 0,
            'other_files' => 0
        ];

        foreach ($files as $file) {
            $fileSize = filesize($file);
            $stats['total_original_size'] += $fileSize;

            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if ($extension === 'webp') {
                $stats['webp_files']++;
                $stats['total_optimized_size'] += $fileSize;
            } else {
                $stats['other_files']++;
                $stats['total_optimized_size'] += $fileSize;
            }
        }

        if ($stats['total_original_size'] > 0) {
            $stats['total_savings'] = round(
                (($stats['total_original_size'] - $stats['total_optimized_size']) / $stats['total_original_size']) * 100,
                2
            );
        }

        return $stats;
    }
}


