<?php

namespace App\Console\Commands;

use App\Services\CacheService;
use App\Services\ImageOptimizationService;
use App\Services\LazyLoadingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class OptimizePerformanceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'optimize:performance {--warm-cache : Warm up the cache} {--optimize-images : Optimize images} {--clear-cache : Clear all cache}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize application performance with caching, image optimization, and lazy loading';

    private $cacheService;
    private $imageService;
    private $lazyService;

    public function __construct()
    {
        parent::__construct();
        $this->cacheService = new CacheService();
        $this->imageService = new ImageOptimizationService();
        $this->lazyService = new LazyLoadingService();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting Performance Optimization...');
        
        // Clear cache if requested
        if ($this->option('clear-cache')) {
            $this->clearCache();
        }
        
        // Warm up cache if requested
        if ($this->option('warm-cache')) {
            $this->warmUpCache();
        }
        
        // Optimize images if requested
        if ($this->option('optimize-images')) {
            $this->optimizeImages();
        }
        
        // Run Laravel optimizations
        $this->runLaravelOptimizations();
        
        // Generate performance report
        $this->generatePerformanceReport();
        
        $this->info('✅ Performance optimization completed!');
    }
    
    /**
     * Clear all cache.
     */
    private function clearCache()
    {
        $this->info('🧹 Clearing cache...');
        
        try {
            $this->cacheService->clearAllCache();
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            
            $this->info('✅ Cache cleared successfully');
        } catch (\Exception $e) {
            $this->error('❌ Failed to clear cache: ' . $e->getMessage());
        }
    }
    
    /**
     * Warm up cache with frequently accessed data.
     */
    private function warmUpCache()
    {
        $this->info('🔥 Warming up cache...');
        
        try {
            $this->cacheService->warmUpCache();
            $this->info('✅ Cache warmed up successfully');
        } catch (\Exception $e) {
            $this->error('❌ Failed to warm up cache: ' . $e->getMessage());
        }
    }
    
    /**
     * Optimize images.
     */
    private function optimizeImages()
    {
        $this->info('🖼️ Optimizing images...');
        
        try {
            $publicPath = public_path('storage');
            if (is_dir($publicPath)) {
                $results = $this->imageService->batchOptimize($publicPath);
                $optimizedCount = count(array_filter($results, fn($r) => $r['success']));
                
                $this->info("✅ Optimized {$optimizedCount} images");
            } else {
                $this->warn('⚠️ No images directory found');
            }
        } catch (\Exception $e) {
            $this->error('❌ Failed to optimize images: ' . $e->getMessage());
        }
    }
    
    /**
     * Run Laravel optimizations.
     */
    private function runLaravelOptimizations()
    {
        $this->info('⚡ Running Laravel optimizations...');
        
        try {
            // Optimize autoloader
            Artisan::call('optimize:clear');
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
            
            $this->info('✅ Laravel optimizations completed');
        } catch (\Exception $e) {
            $this->error('❌ Failed to run Laravel optimizations: ' . $e->getMessage());
        }
    }
    
    /**
     * Generate performance report.
     */
    private function generatePerformanceReport()
    {
        $this->info('📊 Generating performance report...');
        
        try {
            $cacheStats = $this->cacheService->getCacheStats();
            $lazyMetrics = $this->lazyService->getPerformanceMetrics();
            
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Cache Driver', $cacheStats['driver']],
                    ['Memory Usage', $cacheStats['memory_usage']],
                    ['Cache Hits', $cacheStats['cache_hits']],
                    ['Cache Misses', $cacheStats['cache_misses']],
                    ['Images Lazy Loaded', $lazyMetrics['images_lazy_loaded']],
                    ['Time Saved (ms)', $lazyMetrics['time_saved']],
                    ['Bandwidth Saved (KB)', $lazyMetrics['bandwidth_saved']],
                ]
            );
            
            $this->info('✅ Performance report generated');
        } catch (\Exception $e) {
            $this->error('❌ Failed to generate performance report: ' . $e->getMessage());
        }
    }
}
