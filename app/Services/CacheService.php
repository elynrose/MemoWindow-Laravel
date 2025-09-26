<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Memory;
use App\Models\Order;
use App\Models\VoiceClone;

class CacheService
{
    /**
     * Cache duration constants
     */
    const CACHE_DURATION_SHORT = 300; // 5 minutes
    const CACHE_DURATION_MEDIUM = 1800; // 30 minutes
    const CACHE_DURATION_LONG = 3600; // 1 hour
    const CACHE_DURATION_VERY_LONG = 86400; // 24 hours

    /**
     * Cache key constants
     */
    const USER_COUNT_KEY = 'users:count';
    const MEMORY_COUNT_KEY = 'memories:count';
    const ORDER_COUNT_KEY = 'orders:count';
    const VOICE_CLONE_COUNT_KEY = 'voice_clones:count';
    const ANALYTICS_KEY = 'analytics:dashboard';
    const TOP_MEMORIES_KEY = 'memories:top';
    const RECENT_MEMORIES_KEY = 'memories:recent';

    /**
     * Get cached user count or fetch and cache it.
     */
    public function getUserCount(): int
    {
        return Cache::remember(self::USER_COUNT_KEY, self::CACHE_DURATION_MEDIUM, function () {
            return User::count();
        });
    }

    /**
     * Get cached memory count or fetch and cache it.
     */
    public function getMemoryCount(): int
    {
        return Cache::remember(self::MEMORY_COUNT_KEY, self::CACHE_DURATION_MEDIUM, function () {
            return Memory::count();
        });
    }

    /**
     * Get cached order count or fetch and cache it.
     */
    public function getOrderCount(): int
    {
        return Cache::remember(self::ORDER_COUNT_KEY, self::CACHE_DURATION_MEDIUM, function () {
            return Order::count();
        });
    }

    /**
     * Get cached voice clone count or fetch and cache it.
     */
    public function getVoiceCloneCount(): int
    {
        return Cache::remember(self::VOICE_CLONE_COUNT_KEY, self::CACHE_DURATION_MEDIUM, function () {
            return VoiceClone::count();
        });
    }

    /**
     * Get cached analytics data or fetch and cache it.
     */
    public function getAnalyticsData()
    {
        return Cache::remember(self::ANALYTICS_KEY, self::CACHE_DURATION_LONG, function () {
            $controller = new \App\Http\Controllers\AnalyticsController();
            return $controller->getAnalyticsData();
        });
    }

    /**
     * Get cached top memories or fetch and cache them.
     */
    public function getTopMemories($limit = 10)
    {
        $key = self::TOP_MEMORIES_KEY . ":{$limit}";
        
        return Cache::remember($key, self::CACHE_DURATION_MEDIUM, function () use ($limit) {
            return Memory::with('user')
                ->orderBy('play_count', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get cached recent memories or fetch and cache them.
     */
    public function getRecentMemories($limit = 10)
    {
        $key = self::RECENT_MEMORIES_KEY . ":{$limit}";
        
        return Cache::remember($key, self::CACHE_DURATION_SHORT, function () use ($limit) {
            return Memory::with('user')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Cache user data with relationships.
     */
    public function cacheUser($userId, $withRelations = [])
    {
        $key = "user:{$userId}:" . implode(',', $withRelations);
        
        return Cache::remember($key, self::CACHE_DURATION_MEDIUM, function () use ($userId, $withRelations) {
            $query = User::query();
            
            if (!empty($withRelations)) {
                $query->with($withRelations);
            }
            
            return $query->find($userId);
        });
    }

    /**
     * Cache memory data with relationships.
     */
    public function cacheMemory($memoryId, $withRelations = [])
    {
        $key = "memory:{$memoryId}:" . implode(',', $withRelations);
        
        return Cache::remember($key, self::CACHE_DURATION_MEDIUM, function () use ($memoryId, $withRelations) {
            $query = Memory::query();
            
            if (!empty($withRelations)) {
                $query->with($withRelations);
            }
            
            return $query->find($memoryId);
        });
    }

    /**
     * Cache order data with relationships.
     */
    public function cacheOrder($orderId, $withRelations = [])
    {
        $key = "order:{$orderId}:" . implode(',', $withRelations);
        
        return Cache::remember($key, self::CACHE_DURATION_MEDIUM, function () use ($orderId, $withRelations) {
            $query = Order::query();
            
            if (!empty($withRelations)) {
                $query->with($withRelations);
            }
            
            return $query->find($orderId);
        });
    }

    /**
     * Invalidate cache for a specific user.
     */
    public function invalidateUserCache($userId)
    {
        $patterns = [
            "user:{$userId}:*",
            self::USER_COUNT_KEY,
            self::ANALYTICS_KEY,
        ];
        
        foreach ($patterns as $pattern) {
            $this->invalidateCachePattern($pattern);
        }
    }

    /**
     * Invalidate cache for a specific memory.
     */
    public function invalidateMemoryCache($memoryId)
    {
        $patterns = [
            "memory:{$memoryId}:*",
            self::MEMORY_COUNT_KEY,
            self::TOP_MEMORIES_KEY . ":*",
            self::RECENT_MEMORIES_KEY . ":*",
            self::ANALYTICS_KEY,
        ];
        
        foreach ($patterns as $pattern) {
            $this->invalidateCachePattern($pattern);
        }
    }

    /**
     * Invalidate cache for a specific order.
     */
    public function invalidateOrderCache($orderId)
    {
        $patterns = [
            "order:{$orderId}:*",
            self::ORDER_COUNT_KEY,
            self::ANALYTICS_KEY,
        ];
        
        foreach ($patterns as $pattern) {
            $this->invalidateCachePattern($pattern);
        }
    }

    /**
     * Invalidate all analytics cache.
     */
    public function invalidateAnalyticsCache()
    {
        $patterns = [
            self::ANALYTICS_KEY,
            self::USER_COUNT_KEY,
            self::MEMORY_COUNT_KEY,
            self::ORDER_COUNT_KEY,
            self::VOICE_CLONE_COUNT_KEY,
            self::TOP_MEMORIES_KEY . ":*",
            self::RECENT_MEMORIES_KEY . ":*",
        ];
        
        foreach ($patterns as $pattern) {
            $this->invalidateCachePattern($pattern);
        }
    }

    /**
     * Clear all cache.
     */
    public function clearAllCache()
    {
        Cache::flush();
        Log::info('All cache cleared');
    }

    /**
     * Get cache statistics.
     */
    public function getCacheStats()
    {
        $stats = [
            'driver' => config('cache.default'),
            'stores' => config('cache.stores'),
            'memory_usage' => $this->getMemoryUsage(),
            'cache_hits' => $this->getCacheHits(),
            'cache_misses' => $this->getCacheMisses(),
        ];
        
        return $stats;
    }

    /**
     * Invalidate cache by pattern (Redis only).
     */
    private function invalidateCachePattern($pattern)
    {
        if (config('cache.default') === 'redis') {
            $keys = Cache::getRedis()->keys($pattern);
            if (!empty($keys)) {
                Cache::getRedis()->del($keys);
            }
        } else {
            // For other drivers, we'll need to clear specific keys
            Cache::forget($pattern);
        }
    }

    /**
     * Get memory usage (Redis only).
     */
    private function getMemoryUsage()
    {
        if (config('cache.default') === 'redis') {
            $info = Cache::getRedis()->info('memory');
            return $info['used_memory_human'] ?? 'N/A';
        }
        
        return 'N/A';
    }

    /**
     * Get cache hits (Redis only).
     */
    private function getCacheHits()
    {
        if (config('cache.default') === 'redis') {
            $info = Cache::getRedis()->info('stats');
            return $info['keyspace_hits'] ?? 0;
        }
        
        return 0;
    }

    /**
     * Get cache misses (Redis only).
     */
    private function getCacheMisses()
    {
        if (config('cache.default') === 'redis') {
            $info = Cache::getRedis()->info('stats');
            return $info['keyspace_misses'] ?? 0;
        }
        
        return 0;
    }

    /**
     * Warm up cache with frequently accessed data.
     */
    public function warmUpCache()
    {
        Log::info('Starting cache warm-up');
        
        // Warm up basic counts
        $this->getUserCount();
        $this->getMemoryCount();
        $this->getOrderCount();
        $this->getVoiceCloneCount();
        
        // Warm up analytics
        $this->getAnalyticsData();
        
        // Warm up top memories
        $this->getTopMemories(10);
        $this->getRecentMemories(10);
        
        Log::info('Cache warm-up completed');
    }
}


