<?php

namespace App\Http\Controllers;

use App\Models\AffiliateApplication;
use App\Models\Affiliate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AffiliateApplicationController extends Controller
{
    /**
     * Display the affiliate application form.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Check if user already has an application
        $existingApplication = AffiliateApplication::where('user_id', $user->id)->first();
        
        // Check if user is already an affiliate
        $isAffiliate = Affiliate::where('user_id', $user->id)->exists();
        
        if ($isAffiliate) {
            return redirect()->route('affiliate.dashboard')->with('info', 'You are already an affiliate!');
        }
        
        if ($existingApplication) {
            return redirect()->route('affiliate.application.status')
                ->with('info', 'You already have a pending application.');
        }
        
        return view('affiliate.application');
    }

    /**
     * Store a new affiliate application.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Check if user already has an application
        $existingApplication = AffiliateApplication::where('user_id', $user->id)->first();
        if ($existingApplication) {
            return response()->json([
                'success' => false,
                'message' => 'You already have a pending application.',
            ], 400);
        }
        
        // Check if user is already an affiliate
        $isAffiliate = Affiliate::where('user_id', $user->id)->exists();
        if ($isAffiliate) {
            return response()->json([
                'success' => false,
                'message' => 'You are already an affiliate!',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'business_name' => 'nullable|string|max:255',
            'website_url' => 'nullable|url|max:255',
            'social_media_handle' => 'nullable|string|max:255',
            'marketing_plan' => 'required|string|min:50|max:2000',
            'target_audience' => 'required|string|min:20|max:1000',
            'previous_experience' => 'nullable|string|max:1000',
            'expected_monthly_referrals' => 'nullable|integer|min:1|max:10000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $application = AffiliateApplication::create([
                'user_id' => $user->id,
                'business_name' => $request->business_name,
                'website_url' => $request->website_url,
                'social_media_handle' => $request->social_media_handle,
                'marketing_plan' => $request->marketing_plan,
                'target_audience' => $request->target_audience,
                'previous_experience' => $request->previous_experience,
                'expected_monthly_referrals' => $request->expected_monthly_referrals,
                'status' => 'pending',
            ]);

            Log::info('Affiliate application submitted', [
                'application_id' => $application->id,
                'user_id' => $user->id,
                'user_email' => $user->email,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Your affiliate application has been submitted successfully! We will review it within 2-3 business days.',
                'data' => $application,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to submit affiliate application', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit application. Please try again.',
            ], 500);
        }
    }

    /**
     * Display the application status.
     */
    public function status()
    {
        $user = Auth::user();
        $application = AffiliateApplication::where('user_id', $user->id)->first();
        
        if (!$application) {
            return redirect()->route('affiliate.application.create');
        }
        
        return view('affiliate.status', compact('application'));
    }

    /**
     * Display the application details.
     */
    public function show(AffiliateApplication $application)
    {
        $user = Auth::user();
        
        // Check if user owns this application or is admin
        if ($application->user_id !== $user->id && !$user->is_admin) {
            abort(403);
        }
        
        return response()->json([
            'success' => true,
            'data' => $application->load(['user', 'reviewer']),
        ]);
    }

    /**
     * Admin: Display all applications.
     */
    public function index(Request $request)
    {
        $query = AffiliateApplication::with(['user', 'reviewer']);
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                  ->orWhere('website_url', 'like', "%{$search}%")
                  ->orWhere('social_media_handle', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
        $applications = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.affiliate-applications', compact('applications'));
    }

    /**
     * Admin: Approve an application.
     */
    public function approve(Request $request, AffiliateApplication $application)
    {
        if ($application->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Application is not pending.',
            ], 400);
        }

        try {
            // Update application status
            $application->update([
                'status' => 'approved',
                'admin_notes' => $request->admin_notes,
                'reviewed_at' => now(),
                'reviewed_by' => Auth::id(),
            ]);

            // Create affiliate record
            $affiliate = Affiliate::create([
                'user_id' => $application->user_id,
                'affiliate_code' => $this->generateAffiliateCode($application->user),
                'commission_rate' => 0.10, // 10% default commission
                'status' => 'active',
            ]);

            Log::info('Affiliate application approved', [
                'application_id' => $application->id,
                'affiliate_id' => $affiliate->id,
                'user_id' => $application->user_id,
                'admin_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application approved and affiliate created successfully.',
                'data' => $affiliate,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to approve affiliate application', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
                'admin_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to approve application.',
            ], 500);
        }
    }

    /**
     * Admin: Reject an application.
     */
    public function reject(Request $request, AffiliateApplication $application)
    {
        if ($application->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Application is not pending.',
            ], 400);
        }

        try {
            $application->update([
                'status' => 'rejected',
                'admin_notes' => $request->admin_notes,
                'reviewed_at' => now(),
                'reviewed_by' => Auth::id(),
            ]);

            Log::info('Affiliate application rejected', [
                'application_id' => $application->id,
                'user_id' => $application->user_id,
                'admin_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application rejected successfully.',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to reject affiliate application', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
                'admin_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to reject application.',
            ], 500);
        }
    }

    /**
     * Generate unique affiliate code.
     */
    private function generateAffiliateCode($user): string
    {
        $baseCode = strtoupper(substr($user->name, 0, 3) . substr($user->email, 0, 3));
        $code = $baseCode;
        $counter = 1;
        
        while (Affiliate::where('affiliate_code', $code)->exists()) {
            $code = $baseCode . $counter;
            $counter++;
        }
        
        return $code;
    }
}