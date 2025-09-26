<?php

namespace App\Http\Controllers;

use App\Models\VoiceClone;
use App\Models\VoiceCloneSettings;
use App\Models\Memory;
use App\Services\ElevenLabsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VoiceCloneController extends Controller
{
    protected $elevenLabsService;

    public function __construct(ElevenLabsService $elevenLabsService)
    {
        $this->elevenLabsService = $elevenLabsService;
    }

    /**
     * Display a listing of user's voice clones.
     */
    public function index()
    {
        $user = Auth::user();
        $voiceClones = VoiceClone::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $voiceClones,
        ]);
    }

    /**
     * Create a new voice clone.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'voice_name' => 'required|string|max:255',
            'memory_id' => 'required|exists:memories,id',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = Auth::user();
        $settings = VoiceCloneSettings::getCurrent();

        // Check if voice cloning is enabled
        if (!$settings->voice_clone_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'Voice cloning is currently disabled',
            ], 403);
        }

        // Check subscription requirement
        if ($settings->voice_clone_requires_subscription && !$user->hasActiveSubscription()) {
            return response()->json([
                'success' => false,
                'message' => 'Active subscription required for voice cloning',
            ], 403);
        }

        // Check monthly limit
        $currentMonth = now()->format('Y-m');
        $monthlyCount = VoiceClone::where('user_id', $user->id)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        if ($monthlyCount >= $settings->voice_clone_monthly_limit) {
            return response()->json([
                'success' => false,
                'message' => "Monthly limit of {$settings->voice_clone_monthly_limit} voice clones reached",
            ], 403);
        }

        try {
            // Get the selected memory
            $memory = Memory::where('id', $request->memory_id)
                ->where('firebase_uid', $user->firebase_uid)
                ->first();

            if (!$memory) {
                return response()->json([
                    'success' => false,
                    'message' => 'Memory not found or access denied',
                ], 404);
            }

            if (!$memory->audio_url) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected memory does not have an audio file',
                ], 400);
            }

            // Create voice clone record using the memory's audio
            $voiceClone = VoiceClone::create([
                'user_id' => $user->id,
                'voice_name' => $request->voice_name,
                'audio_url' => $memory->audio_url,
                'description' => $request->description,
                'status' => 'pending',
                'memory_id' => $memory->id, // Store reference to the source memory
            ]);

            // Process voice clone asynchronously
            $this->processVoiceClone($voiceClone);

            return response()->json([
                'success' => true,
                'message' => 'Voice clone creation started',
                'data' => $voiceClone,
            ]);

        } catch (\Exception $e) {
            Log::error('Voice clone creation failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create voice clone',
            ], 500);
        }
    }

    /**
     * Display the specified voice clone.
     */
    public function show(VoiceClone $voiceClone)
    {
        $user = Auth::user();

        if ($voiceClone->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Voice clone not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $voiceClone,
        ]);
    }

    /**
     * Generate speech using a voice clone by ID.
     */
    public function generateSpeech(Request $request, VoiceClone $voiceClone)
    {
        $user = Auth::user();

        if ($voiceClone->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Voice clone not found',
            ], 404);
        }

        if (!$voiceClone->isReady()) {
            return response()->json([
                'success' => false,
                'message' => 'Voice clone is not ready yet',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:5000',
            'voice_settings' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $this->elevenLabsService->generateSpeech(
                $voiceClone->elevenlabs_voice_id,
                $request->text,
                $request->voice_settings ?? []
            );

            if ($result['success']) {
                // Record usage
                $voiceClone->recordUsage();

                return response()->json([
                    'success' => true,
                    'audio_data' => base64_encode($result['audio_data']),
                    'content_type' => $result['content_type'],
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['error'],
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Speech generation failed', [
                'voice_clone_id' => $voiceClone->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate speech',
            ], 500);
        }
    }

    /**
     * Generate speech using a voice clone by ID from request.
     */
    public function generateSpeechById(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'voice_clone_id' => 'required|exists:user_voice_clones,id',
            'text' => 'required|string|max:5000',
            'voice_settings' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = Auth::user();
        $voiceClone = VoiceClone::where('id', $request->voice_clone_id)
            ->where('user_id', $user->id)
            ->first();

        if (!$voiceClone) {
            return response()->json([
                'success' => false,
                'message' => 'Voice clone not found',
            ], 404);
        }

        if (!$voiceClone->isReady()) {
            return response()->json([
                'success' => false,
                'message' => 'Voice clone is not ready yet',
            ], 400);
        }

        try {
            $result = $this->elevenLabsService->generateSpeech(
                $voiceClone->elevenlabs_voice_id,
                $request->text,
                $request->voice_settings ?? []
            );

            if ($result['success']) {
                // Record usage
                $voiceClone->recordUsage();

                return response()->json([
                    'success' => true,
                    'audio_data' => base64_encode($result['audio_data']),
                    'content_type' => $result['content_type'],
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['error'],
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Speech generation failed', [
                'voice_clone_id' => $voiceClone->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate speech',
            ], 500);
        }
    }

    /**
     * Delete a voice clone.
     */
    public function destroy(VoiceClone $voiceClone)
    {
        $user = Auth::user();

        if ($voiceClone->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Voice clone not found',
            ], 404);
        }

        try {
            // Delete from ElevenLabs if voice ID exists
            if ($voiceClone->elevenlabs_voice_id) {
                $this->elevenLabsService->deleteVoice($voiceClone->elevenlabs_voice_id);
            }

            // Delete audio file from storage
            Storage::disk('firebase')->delete($voiceClone->audio_url);

            // Delete voice clone record
            $voiceClone->delete();

            return response()->json([
                'success' => true,
                'message' => 'Voice clone deleted successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Voice clone deletion failed', [
                'voice_clone_id' => $voiceClone->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete voice clone',
            ], 500);
        }
    }

    /**
     * Get voice clone settings.
     */
    public function settings()
    {
        $settings = VoiceCloneSettings::getCurrent();
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'data' => [
                'enabled' => $settings->voice_clone_enabled,
                'monthly_limit' => $settings->voice_clone_monthly_limit,
                'requires_subscription' => $settings->voice_clone_requires_subscription,
                'price' => $settings->voice_clone_price,
                'description' => $settings->voice_clone_description,
                'user_has_subscription' => $user->hasActiveSubscription(),
                'user_monthly_usage' => VoiceClone::where('user_id', $user->id)
                    ->whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->count(),
            ],
        ]);
    }

    /**
     * Display admin voice clone settings page.
     */
    public function adminSettings()
    {
        $settings = VoiceCloneSettings::getCurrent();
        
        return view('admin.voice-clone-settings', compact('settings'));
    }

    /**
     * Update voice clone settings.
     */
    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'voice_clone_enabled' => 'required|boolean',
            'voice_clone_monthly_limit' => 'required|integer|min:1|max:100',
            'voice_clone_requires_subscription' => 'required|boolean',
            'voice_clone_price' => 'nullable|numeric|min:0|max:999.99',
            'voice_clone_description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $settings = VoiceCloneSettings::updateSettings([
                'voice_clone_enabled' => $request->voice_clone_enabled,
                'voice_clone_monthly_limit' => $request->voice_clone_monthly_limit,
                'voice_clone_requires_subscription' => $request->voice_clone_requires_subscription,
                'voice_clone_price' => $request->voice_clone_price,
                'voice_clone_description' => $request->voice_clone_description,
            ]);

            Log::info('Voice clone settings updated by admin', [
                'admin_id' => Auth::id(),
                'settings' => $settings->toArray(),
            ]);

            return redirect()->route('admin.voice-clone-settings')
                ->with('success', 'Voice clone settings updated successfully');

        } catch (\Exception $e) {
            Log::error('Failed to update voice clone settings', [
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update settings. Please try again.')
                ->withInput();
        }
    }

    /**
     * Process voice clone creation asynchronously.
     */
    private function processVoiceClone(VoiceClone $voiceClone)
    {
        try {
            // Update status to processing
            $voiceClone->update(['status' => 'processing']);

            // Create voice clone with ElevenLabs
            $result = $this->elevenLabsService->createVoiceClone(
                $voiceClone->audio_url,
                $voiceClone->voice_name,
                $voiceClone->description ?? ''
            );

            if ($result['success']) {
                $voiceClone->update([
                    'elevenlabs_voice_id' => $result['voice_id'],
                    'status' => 'completed',
                ]);
            } else {
                $voiceClone->update([
                    'status' => 'failed',
                    'error_message' => $result['error'],
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Voice clone processing failed', [
                'voice_clone_id' => $voiceClone->id,
                'error' => $e->getMessage(),
            ]);

            $voiceClone->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }
}