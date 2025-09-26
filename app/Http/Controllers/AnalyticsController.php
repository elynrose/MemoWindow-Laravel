<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Memory;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\Affiliate;
use App\Models\VoiceClone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Display the analytics dashboard.
     */
    public function index()
    {
        $analytics = $this->getAnalyticsData();
        
        return view('admin.analytics', compact('analytics'));
    }

    /**
     * Get comprehensive analytics data.
     */
    public function getAnalyticsData()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfYear = $now->copy()->startOfYear();
        $lastMonth = $now->copy()->subMonth();
        $lastYear = $now->copy()->subYear();

        // Basic metrics
        $totalUsers = User::count();
        $activeUsers = User::where('created_at', '>=', $startOfMonth)->count();
        $totalMemories = Memory::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount');
        $totalSubscriptions = Subscription::where('status', 'active')->count();
        $totalAffiliates = Affiliate::count();
        $totalVoiceClones = VoiceClone::count();

        // Growth metrics
        $userGrowth = $this->getGrowthMetrics(User::class, 'created_at', $lastMonth, $startOfMonth);
        $memoryGrowth = $this->getGrowthMetrics(Memory::class, 'created_at', $lastMonth, $startOfMonth);
        $orderGrowth = $this->getGrowthMetrics(Order::class, 'created_at', $lastMonth, $startOfMonth);
        $revenueGrowth = $this->getRevenueGrowth($lastMonth, $startOfMonth);

        // Time series data
        $userRegistrations = $this->getTimeSeriesData(User::class, 'created_at', 12);
        $memoryCreations = $this->getTimeSeriesData(Memory::class, 'created_at', 12);
        $orderTrends = $this->getTimeSeriesData(Order::class, 'created_at', 12);
        $revenueTrends = $this->getRevenueTimeSeries(12);

        // Top performing content
        $topMemories = Memory::with('user')
            ->orderBy('play_count', 'desc')
            ->limit(10)
            ->get();

        $topUsers = User::withCount(['memories', 'orders'])
            ->orderBy('memories_count', 'desc')
            ->limit(10)
            ->get();

        // Geographic data (if available)
        $userLocations = $this->getUserLocations();

        // Device and browser analytics
        $deviceStats = $this->getDeviceStats();

        // Conversion funnels
        $conversionFunnel = $this->getConversionFunnel();

        // Revenue analytics
        $revenueByMonth = $this->getRevenueByMonth(12);
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        $revenuePerUser = $totalUsers > 0 ? $totalRevenue / $totalUsers : 0;

        // Subscription analytics
        $subscriptionStats = $this->getSubscriptionStats();

        // Voice clone analytics
        $voiceCloneStats = $this->getVoiceCloneStats();

        return [
            'overview' => [
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'total_memories' => $totalMemories,
                'total_orders' => $totalOrders,
                'total_revenue' => $totalRevenue,
                'total_subscriptions' => $totalSubscriptions,
                'total_affiliates' => $totalAffiliates,
                'total_voice_clones' => $totalVoiceClones,
            ],
            'growth' => [
                'users' => $userGrowth,
                'memories' => $memoryGrowth,
                'orders' => $orderGrowth,
                'revenue' => $revenueGrowth,
            ],
            'time_series' => [
                'user_registrations' => $userRegistrations,
                'memory_creations' => $memoryCreations,
                'order_trends' => $orderTrends,
                'revenue_trends' => $revenueTrends,
            ],
            'top_content' => [
                'memories' => $topMemories,
                'users' => $topUsers,
            ],
            'geographic' => [
                'user_locations' => $userLocations,
            ],
            'devices' => $deviceStats,
            'conversion' => $conversionFunnel,
            'revenue' => [
                'by_month' => $revenueByMonth,
                'average_order_value' => $averageOrderValue,
                'revenue_per_user' => $revenuePerUser,
            ],
            'subscriptions' => $subscriptionStats,
            'voice_clones' => $voiceCloneStats,
        ];
    }

    /**
     * Get growth metrics for a model.
     */
    private function getGrowthMetrics($model, $dateField, $previousPeriod, $currentPeriod)
    {
        $previousCount = $model::where($dateField, '>=', $previousPeriod->startOfMonth())
            ->where($dateField, '<', $previousPeriod->endOfMonth())
            ->count();

        $currentCount = $model::where($dateField, '>=', $currentPeriod->startOfMonth())
            ->where($dateField, '<', $currentPeriod->endOfMonth())
            ->count();

        $growthRate = $previousCount > 0 ? (($currentCount - $previousCount) / $previousCount) * 100 : 0;

        return [
            'previous' => $previousCount,
            'current' => $currentCount,
            'growth_rate' => round($growthRate, 2),
            'growth_absolute' => $currentCount - $previousCount,
        ];
    }

    /**
     * Get revenue growth metrics.
     */
    private function getRevenueGrowth($previousPeriod, $currentPeriod)
    {
        $previousRevenue = Order::where('created_at', '>=', $previousPeriod->startOfMonth())
            ->where('created_at', '<', $previousPeriod->endOfMonth())
            ->sum('total_amount');

        $currentRevenue = Order::where('created_at', '>=', $currentPeriod->startOfMonth())
            ->where('created_at', '<', $currentPeriod->endOfMonth())
            ->sum('total_amount');

        $growthRate = $previousRevenue > 0 ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100 : 0;

        return [
            'previous' => $previousRevenue,
            'current' => $currentRevenue,
            'growth_rate' => round($growthRate, 2),
            'growth_absolute' => $currentRevenue - $previousRevenue,
        ];
    }

    /**
     * Get time series data for charts.
     */
    private function getTimeSeriesData($model, $dateField, $months = 12)
    {
        $data = [];
        $now = Carbon::now();

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = $now->copy()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();

            $count = $model::where($dateField, '>=', $startOfMonth)
                ->where($dateField, '<=', $endOfMonth)
                ->count();

            $data[] = [
                'month' => $date->format('M Y'),
                'count' => $count,
                'date' => $date->format('Y-m'),
            ];
        }

        return $data;
    }

    /**
     * Get revenue time series data.
     */
    private function getRevenueTimeSeries($months = 12)
    {
        $data = [];
        $now = Carbon::now();

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = $now->copy()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();

            $revenue = Order::where('created_at', '>=', $startOfMonth)
                ->where('created_at', '<=', $endOfMonth)
                ->sum('total_amount');

            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue / 100, // Convert cents to dollars
                'date' => $date->format('Y-m'),
            ];
        }

        return $data;
    }

    /**
     * Get user locations (if available).
     */
    private function getUserLocations()
    {
        // This would require additional user location data
        // For now, return empty array
        return [];
    }

    /**
     * Get device statistics.
     */
    private function getDeviceStats()
    {
        // This would require tracking user agents or device data
        // For now, return mock data
        return [
            'desktop' => 65,
            'mobile' => 30,
            'tablet' => 5,
        ];
    }

    /**
     * Get conversion funnel data.
     */
    private function getConversionFunnel()
    {
        $totalVisitors = User::count();
        $registeredUsers = User::count();
        $usersWithMemories = User::whereHas('memories')->count();
        $usersWithOrders = User::whereHas('orders')->count();

        return [
            'visitors' => $totalVisitors,
            'registered' => $registeredUsers,
            'created_memories' => $usersWithMemories,
            'made_purchases' => $usersWithOrders,
            'conversion_rates' => [
                'registration' => $totalVisitors > 0 ? ($registeredUsers / $totalVisitors) * 100 : 0,
                'memory_creation' => $registeredUsers > 0 ? ($usersWithMemories / $registeredUsers) * 100 : 0,
                'purchase' => $usersWithMemories > 0 ? ($usersWithOrders / $usersWithMemories) * 100 : 0,
            ],
        ];
    }

    /**
     * Get revenue by month.
     */
    private function getRevenueByMonth($months = 12)
    {
        $data = [];
        $now = Carbon::now();

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = $now->copy()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();

            $revenue = Order::where('created_at', '>=', $startOfMonth)
                ->where('created_at', '<=', $endOfMonth)
                ->sum('total_amount');

            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue / 100,
                'date' => $date->format('Y-m'),
            ];
        }

        return $data;
    }

    /**
     * Get subscription statistics.
     */
    private function getSubscriptionStats()
    {
        $totalSubscriptions = Subscription::count();
        $activeSubscriptions = Subscription::where('status', 'active')->count();
        $cancelledSubscriptions = Subscription::where('status', 'cancelled')->count();
        $expiredSubscriptions = Subscription::where('status', 'expired')->count();

        return [
            'total' => $totalSubscriptions,
            'active' => $activeSubscriptions,
            'cancelled' => $cancelledSubscriptions,
            'expired' => $expiredSubscriptions,
            'active_rate' => $totalSubscriptions > 0 ? ($activeSubscriptions / $totalSubscriptions) * 100 : 0,
        ];
    }

    /**
     * Get voice clone statistics.
     */
    private function getVoiceCloneStats()
    {
        $totalClones = VoiceClone::count();
        $completedClones = VoiceClone::where('status', 'completed')->count();
        $processingClones = VoiceClone::where('status', 'processing')->count();
        $failedClones = VoiceClone::where('status', 'failed')->count();

        return [
            'total' => $totalClones,
            'completed' => $completedClones,
            'processing' => $processingClones,
            'failed' => $failedClones,
            'success_rate' => $totalClones > 0 ? ($completedClones / $totalClones) * 100 : 0,
        ];
    }

    /**
     * Get analytics data as JSON for API calls.
     */
    public function getData(Request $request)
    {
        $analytics = $this->getAnalyticsData();
        
        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }
}