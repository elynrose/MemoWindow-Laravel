<?php

namespace App\Services;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;

class LazyLoadingService
{
    /**
     * Generate lazy loading HTML for images.
     */
    public function generateLazyImage($src, $alt = '', $class = '', $width = null, $height = null)
    {
        $placeholder = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg width="' . ($width ?? 300) . '" height="' . ($height ?? 200) . '" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#f3f4f6"/></svg>'
        );

        return sprintf(
            '<img src="%s" data-src="%s" alt="%s" class="lazy %s" loading="lazy" width="%s" height="%s">',
            $placeholder,
            $src,
            htmlspecialchars($alt),
            $class,
            $width,
            $height
        );
    }

    /**
     * Generate lazy loading HTML for background images.
     */
    public function generateLazyBackground($imageUrl, $class = '', $content = '')
    {
        return sprintf(
            '<div class="lazy-bg %s" data-bg="%s" style="background-color: #f3f4f6; min-height: 200px;">%s</div>',
            $class,
            $imageUrl,
            $content
        );
    }

    /**
     * Generate lazy loading HTML for iframes.
     */
    public function generateLazyIframe($src, $class = '', $width = '100%', $height = '315')
    {
        return sprintf(
            '<iframe class="lazy-iframe %s" data-src="%s" width="%s" height="%s" loading="lazy" frameborder="0" allowfullscreen></iframe>',
            $class,
            $src,
            $width,
            $height
        );
    }

    /**
     * Generate lazy loading HTML for content sections.
     */
    public function generateLazyContent($content, $class = '', $placeholder = 'Loading...')
    {
        return sprintf(
            '<div class="lazy-content %s" data-content="%s">%s</div>',
            $class,
            base64_encode($content),
            $placeholder
        );
    }

    /**
     * Get lazy loading JavaScript.
     */
    public function getLazyLoadingScript()
    {
        return Cache::remember('lazy-loading-script', 3600, function () {
            return View::make('components.lazy-loading-script')->render();
        });
    }

    /**
     * Get lazy loading CSS.
     */
    public function getLazyLoadingCSS()
    {
        return Cache::remember('lazy-loading-css', 3600, function () {
            return View::make('components.lazy-loading-css')->render();
        });
    }

    /**
     * Generate responsive image with lazy loading.
     */
    public function generateResponsiveLazyImage($src, $alt = '', $class = '', $sizes = [320, 640, 1024, 1920])
    {
        $srcset = [];
        $placeholder = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg width="320" height="200" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#f3f4f6"/></svg>'
        );

        foreach ($sizes as $size) {
            $srcset[] = $src . "?w={$size} {$size}w";
        }

        return sprintf(
            '<img src="%s" data-src="%s" data-srcset="%s" alt="%s" class="lazy %s" loading="lazy" sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw">',
            $placeholder,
            $src,
            implode(', ', $srcset),
            htmlspecialchars($alt),
            $class
        );
    }

    /**
     * Generate lazy loading for memory waveforms.
     */
    public function generateLazyWaveform($memoryId, $class = '')
    {
        $placeholder = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg width="400" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#f3f4f6"/><rect x="0" y="40" width="100%" height="20" fill="#e5e7eb"/></svg>'
        );

        return sprintf(
            '<img src="%s" data-src="/memories/%s/waveform" alt="Memory Waveform" class="lazy waveform %s" loading="lazy">',
            $placeholder,
            $memoryId,
            $class
        );
    }

    /**
     * Generate lazy loading for user avatars.
     */
    public function generateLazyAvatar($userId, $size = 40, $class = '')
    {
        $placeholder = 'data:image/svg+xml;base64,' . base64_encode(
            sprintf('<svg width="%d" height="%d" xmlns="http://www.w3.org/2000/svg"><circle cx="%d" cy="%d" r="%d" fill="#e5e7eb"/></svg>',
                $size, $size, $size/2, $size/2, $size/2)
        );

        return sprintf(
            '<img src="%s" data-src="/users/%s/avatar" alt="User Avatar" class="lazy avatar %s" loading="lazy" width="%d" height="%d">',
            $placeholder,
            $userId,
            $class,
            $size,
            $size
        );
    }

    /**
     * Get lazy loading configuration.
     */
    public function getLazyLoadingConfig()
    {
        return [
            'root_margin' => '50px',
            'threshold' => 0.1,
            'placeholder_color' => '#f3f4f6',
            'animation_duration' => '300ms',
            'fade_in' => true,
            'blur_effect' => true
        ];
    }

    /**
     * Generate lazy loading for video elements.
     */
    public function generateLazyVideo($src, $poster = '', $class = '', $width = '100%', $height = '315')
    {
        $placeholder = $poster ?: 'data:image/svg+xml;base64,' . base64_encode(
            '<svg width="400" height="200" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#f3f4f6"/><circle cx="200" cy="100" r="30" fill="#9ca3af"/></svg>'
        );

        return sprintf(
            '<video class="lazy-video %s" data-src="%s" poster="%s" width="%s" height="%s" preload="none" controls></video>',
            $class,
            $src,
            $placeholder,
            $width,
            $height
        );
    }

    /**
     * Generate lazy loading for audio elements.
     */
    public function generateLazyAudio($src, $class = '')
    {
        return sprintf(
            '<audio class="lazy-audio %s" data-src="%s" preload="none" controls></audio>',
            $class,
            $src
        );
    }

    /**
     * Get performance metrics for lazy loading.
     */
    public function getPerformanceMetrics()
    {
        return Cache::remember('lazy-loading-metrics', 3600, function () {
            return [
                'images_loaded' => 0,
                'images_lazy_loaded' => 0,
                'time_saved' => 0,
                'bandwidth_saved' => 0,
                'cache_hit_rate' => 0
            ];
        });
    }
}


