<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Memory;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\Affiliate;
use App\Models\AdminAuditLog;
use App\Http\Requests\Admin\ToggleUserAdminRequest;
use App\Http\Requests\Admin\DeleteUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin.access', 'admin.rate.limit']);
    }

    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        $stats = $this->getDashboardStats();
        $recentActivity = $this->getRecentActivity();
        $topMemories = $this->getTopMemories();
        $revenueData = $this->getRevenueData();
        
        return view('admin.dashboard', compact(
            'stats', 
            'recentActivity', 
            'topMemories', 
            'revenueData'
        ));
    }

    /**
     * Display all users with pagination and filtering.
     */
    public function users(Request $request)
    {
        $query = User::with(['subscription', 'memories', 'orders']);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('firebase_uid', 'like', "%{$search}%");
            });
        }
        
        // Filter by subscription status
        if ($request->filled('subscription_status')) {
            $status = $request->subscription_status;
            if ($status === 'active') {
                $query->whereHas('subscription', function($q) {
                    $q->where('status', 'active');
                });
            } elseif ($status === 'inactive') {
                $query->whereDoesntHave('subscription');
            }
        }
        
        // Filter by admin status
        if ($request->filled('is_admin')) {
            $query->where('is_admin', $request->boolean('is_admin'));
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.users', compact('users'));
    }

    /**
     * Display all memories with pagination and filtering.
     */
    public function memories(Request $request)
    {
        // Include soft-deleted memories for admin view
        $query = Memory::withTrashed()->with(['user']);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('unique_id', 'like', "%{$search}%");
            });
        }
        
        // Filter by public/private
        if ($request->filled('is_public')) {
            $query->where('is_public', $request->boolean('is_public'));
        }
        
        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $memories = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.memories', compact('memories'));
    }

    /**
     * Display all orders with pagination and filtering.
     */
    public function orders(Request $request)
    {
        $query = Order::with(['user']);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('stripe_payment_intent_id', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('firebase_uid', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.orders', compact('orders'));
    }

    /**
     * Display all subscriptions with pagination and filtering.
     */
    public function subscriptions(Request $request)
    {
        $query = Subscription::with(['user']);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('plan_name', 'like', "%{$search}%")
                  ->orWhere('firebase_uid', 'like', "%{$search}%")
                  ->orWhere('stripe_subscription_id', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by plan
        if ($request->filled('plan_type')) {
            $query->where('plan_type', $request->plan_type);
        }
        
        $subscriptions = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.subscriptions', compact('subscriptions'));
    }

    /**
     * Display all affiliates with pagination and filtering.
     */
    public function affiliates(Request $request)
    {
        $query = Affiliate::with(['user']);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('firebase_uid', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $affiliates = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.affiliates', compact('affiliates'));
    }

    /**
     * Toggle user admin status.
     */
    public function toggleUserAdmin(ToggleUserAdminRequest $request, User $user)
    {
        // Prevent admin from revoking their own admin status
        if ($user->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot modify your own admin status'
            ], 400);
        }

        $oldStatus = $user->is_admin;
        $user->update(['is_admin' => !$user->is_admin]);
        
        // Log to audit trail
        AdminAuditLog::logAction(
            Auth::id(),
            'user_admin_toggled',
            'user',
            $user->id,
            ['is_admin' => $oldStatus],
            ['is_admin' => $user->is_admin],
            "Admin status changed from " . ($oldStatus ? 'admin' : 'user') . " to " . ($user->is_admin ? 'admin' : 'user')
        );
        
        Log::info('User admin status toggled', [
            'target_user_id' => $user->id,
            'target_user_email' => $user->email,
            'old_status' => $oldStatus,
            'new_status' => $user->is_admin,
            'admin_id' => Auth::id(),
            'admin_email' => Auth::user()->email,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        return response()->json([
            'success' => true,
            'is_admin' => $user->is_admin,
            'message' => $user->is_admin ? 'User granted admin access' : 'Admin access revoked'
        ]);
    }

    /**
     * Delete a user and all associated data.
     */
    public function deleteUser(DeleteUserRequest $request, User $user)
    {
        $userEmail = $user->email;
        $userId = $user->id;
        
        try {
            DB::beginTransaction();
            
            // Delete associated data
            $user->memories()->delete();
            $user->orders()->delete();
            $user->subscription()->delete();
            $user->affiliate()->delete();
            
            // Delete user
            $user->delete();
            
            DB::commit();
            
            // Log to audit trail
            AdminAuditLog::logAction(
                Auth::id(),
                'user_deleted',
                'user',
                $userId,
                ['email' => $userEmail],
                null,
                "User account and all associated data deleted"
            );
            
            Log::info('User deleted by admin', [
                'deleted_user_id' => $userId,
                'deleted_user_email' => $userEmail,
                'admin_id' => Auth::id(),
                'admin_email' => Auth::user()->email,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'User and all associated data deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to delete user', [
                'user_id' => $userId,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
                'ip' => request()->ip()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user. Please try again.'
            ], 500);
        }
    }

    /**
     * Toggle memory public status.
     */
    public function toggleMemoryPublic($memoryId)
    {
        // Find memory including soft-deleted ones for admin operations
        $memory = Memory::withTrashed()->findOrFail($memoryId);
        
        // If memory is soft-deleted, restore it first
        if ($memory->trashed()) {
            $memory->restore();
        }
        
        $memory->update(['is_public' => !$memory->is_public]);
        
        Log::info('Memory public status toggled', [
            'memory_id' => $memory->id,
            'is_public' => $memory->is_public,
            'admin_id' => Auth::id()
        ]);
        
        return response()->json([
            'success' => true,
            'is_public' => $memory->is_public,
            'message' => $memory->is_public ? 'Memory made public' : 'Memory made private'
        ]);
    }

    /**
     * Delete a memory.
     */
    public function deleteMemory($memoryId)
    {
        // Find memory including soft-deleted ones for admin operations
        $memory = Memory::withTrashed()->findOrFail($memoryId);
        
        // If already soft-deleted, force delete it
        if ($memory->trashed()) {
            // Delete associated files
            if ($memory->image_url && strpos($memory->image_url, 'images/waveforms/') === 0) {
                $imagePath = public_path($memory->image_url);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            
            if ($memory->qr_url && strpos($memory->qr_url, 'images/qr/') === 0) {
                $qrPath = public_path($memory->qr_url);
                if (file_exists($qrPath)) {
                    unlink($qrPath);
                }
            }
            
            $memory->forceDelete();
            
            Log::info('Memory permanently deleted by admin', [
                'memory_id' => $memory->id,
                'admin_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Memory permanently deleted'
            ]);
        } else {
            // Soft delete the memory
            $memory->delete();
            
            Log::info('Memory soft deleted by admin', [
                'memory_id' => $memory->id,
                'admin_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Memory deleted successfully'
            ]);
        }
    }

    /**
     * Restore a soft-deleted memory.
     */
    public function restoreMemory($memoryId)
    {
        // Find memory including soft-deleted ones for admin operations
        $memory = Memory::withTrashed()->findOrFail($memoryId);
        
        if (!$memory->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'Memory is not deleted'
            ], 400);
        }
        
        $memory->restore();
        
        Log::info('Memory restored by admin', [
            'memory_id' => $memory->id,
            'admin_id' => Auth::id()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Memory restored successfully'
        ]);
    }

    /**
     * Get dashboard statistics.
     */
    private function getDashboardStats()
    {
        $now = now();
        $lastMonth = $now->copy()->subMonth();
        $lastWeek = $now->copy()->subWeek();
        
        return [
            'total_users' => User::count(),
            'new_users_this_month' => User::where('created_at', '>=', $lastMonth)->count(),
            'new_users_this_week' => User::where('created_at', '>=', $lastWeek)->count(),
            'active_users' => User::where('last_login_at', '>=', $lastWeek)->count(),
            
            'total_memories' => Memory::count(),
            'public_memories' => Memory::where('is_public', true)->count(),
            'memories_this_month' => Memory::where('created_at', '>=', $lastMonth)->count(),
            'total_plays' => Memory::sum('play_count'),
            
            'total_orders' => Order::count(),
            'orders_this_month' => Order::where('created_at', '>=', $lastMonth)->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
            'revenue_this_month' => Order::where('status', 'completed')
                ->where('created_at', '>=', $lastMonth)
                ->sum('total_amount'),
            
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'total_affiliates' => Affiliate::count(),
        ];
    }

    /**
     * Get recent activity for dashboard.
     */
    private function getRecentActivity()
    {
        $activities = collect();
        
        // Recent users
        $recentUsers = User::orderBy('created_at', 'desc')->limit(5)->get();
        foreach ($recentUsers as $user) {
            $activities->push([
                'type' => 'user_registered',
                'message' => "New user registered: {$user->name}",
                'timestamp' => $user->created_at,
                'user' => $user
            ]);
        }
        
        // Recent memories
        $recentMemories = Memory::with('user')->orderBy('created_at', 'desc')->limit(5)->get();
        foreach ($recentMemories as $memory) {
            $activities->push([
                'type' => 'memory_created',
                'message' => "New memory created: {$memory->title}",
                'timestamp' => $memory->created_at,
                'user' => $memory->user,
                'memory' => $memory
            ]);
        }
        
        // Recent orders
        $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->limit(5)->get();
        foreach ($recentOrders as $order) {
            $activities->push([
                'type' => 'order_placed',
                'message' => "New order placed: $" . number_format($order->total_amount / 100, 2),
                'timestamp' => $order->created_at,
                'user' => $order->user,
                'order' => $order
            ]);
        }
        
        return $activities->sortByDesc('timestamp')->take(10);
    }

    /**
     * Get top memories by play count.
     */
    private function getTopMemories()
    {
        return Memory::with('user')
            ->where('is_public', true)
            ->orderBy('play_count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get revenue data for charts.
     */
    private function getRevenueData()
    {
        $last12Months = collect();
        
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = Order::where('status', 'completed')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
            
            $last12Months->push([
                'month' => $month->format('M Y'),
                'revenue' => $revenue ? $revenue / 100 : 0, // Convert cents to dollars, handle null
            ]);
        }
        
        return $last12Months;
    }

    /**
     * Display admin audit logs.
     */
    public function auditLogs(Request $request)
    {
        $query = AdminAuditLog::with('admin');
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('admin', function($adminQuery) use ($search) {
                      $adminQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        // Filter by admin
        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->admin_id);
        }
        
        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        $auditLogs = $query->orderBy('created_at', 'desc')->paginate(50);
        $admins = User::where('is_admin', true)->get(['id', 'name', 'email']);
        
        return view('admin.audit-logs', compact('auditLogs', 'admins'));
    }
}
