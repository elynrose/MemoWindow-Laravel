<?php

namespace App\Http\Controllers;

use App\Models\Memory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\ErrorCorrectionLevel;
use getID3;
use Exception;

/**
 * MemoryController
 * 
 * Handles all memory-related operations including upload, processing,
 * waveform generation, and memory management for MemoWindow users.
 */
class MemoryController extends Controller
{
    /**
     * Display a listing of user's memories.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Get memories for the current user using firebase_uid
        $memories = Memory::where('firebase_uid', $user->firebase_uid)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // Return JSON for AJAX requests (like voice clone page)
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $memories->items()
            ]);
        }

        return view('memories.index', compact('memories'));
    }

    /**
     * Show the form for creating a new memory.
     */
    public function create()
    {
        $user = Auth::user();
        $subscription = $user->subscription;
        
        // Check subscription limits
        $maxAudioLength = $subscription ? $subscription->max_audio_length_seconds : 30;
        
        return view('memories.create', compact('maxAudioLength'));
    }

    /**
     * Store a newly created memory in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'waveform_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'background_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'text_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'font_family' => 'nullable|string|max:50',
            'font_weight' => 'nullable|string|in:normal,bold,lighter,bolder',
            'audio_file' => [
                'required',
                'file',
                function ($attribute, $value, $fail) {
                    // Check if it's a file
                    if (!$value instanceof \Illuminate\Http\UploadedFile) {
                        $fail('The audio file must be a valid file.');
                        return;
                    }
                    
                    // Check file size (10MB max)
                    if ($value->getSize() > 10 * 1024 * 1024) {
                        $fail('The audio file may not be greater than 10MB.');
                        return;
                    }
                    
                    // Check MIME type and extension
                    $mimeType = $value->getMimeType();
                    $extension = strtolower($value->getClientOriginalExtension());
                    
                    $validMimeTypes = [
                        'audio/mpeg',
                        'audio/mp3',
                        'audio/wav',
                        'audio/wave',
                        'audio/x-wav',
                        'audio/mp4',
                        'audio/m4a',
                        'audio/aac',
                        'audio/webm',
                        'audio/ogg',
                        'video/webm', // Sometimes webm audio comes as video/webm
                        'application/ogg',
                        'application/octet-stream' // Sometimes recorded audio comes as this
                    ];
                    
                    $validExtensions = ['mp3', 'wav', 'm4a', 'aac', 'webm', 'ogg'];
                    
                    // Accept if either MIME type is valid OR extension is valid
                    if (!in_array($mimeType, $validMimeTypes) && !in_array($extension, $validExtensions)) {
                        $fail('The audio file must be a valid audio file (mp3, wav, m4a, aac, webm, ogg).');
                    }
                },
            ],
            'waveform_image' => [
                'nullable',
                'file',
                File::image()
                    ->max(5 * 1024), // 5MB max for images
            ],
            'is_public' => 'boolean'
        ], [
            'audio_file.required' => 'Please either record audio or upload an audio file.',
            'audio_file.file' => 'Please provide a valid audio file.',
            'waveform_image.image' => 'Waveform must be a valid image file.',
        ]);

        try {
            // Check user's subscription limits
            $subscription = $user->subscription;
            $maxAudioLength = $subscription ? $subscription->max_audio_length_seconds : 30;

            // Generate unique ID for this memory
            $uniqueId = Memory::generateUniqueId();
            
            // Store the uploaded audio file temporarily
            $audioFile = $request->file('audio_file');
            $originalName = $audioFile->getClientOriginalName();
            
            // Debug: Log file information
            Log::info('Received audio file', [
                'original_name' => $originalName,
                'mime_type' => $audioFile->getMimeType(),
                'extension' => $audioFile->getClientOriginalExtension(),
                'size' => $audioFile->getSize(),
                'is_valid' => $audioFile->isValid()
            ]);
            
            // Create a temporary path for processing
            $tempPath = $audioFile->store('temp', 'local');
            $fullTempPath = Storage::disk('local')->path($tempPath);
            
            // Extract audio metadata
            $metadata = $this->extractAudioMetadata($fullTempPath);
            
            // Check audio length against subscription
            if (isset($metadata['duration']) && $metadata['duration'] > $maxAudioLength) {
                // Clean up temp file
                Storage::disk('local')->delete($tempPath);
                
                $durationFormatted = round($metadata['duration'], 1);
                
                return redirect()->back()
                    ->withErrors(['audio_file' => "Audio length ({$durationFormatted}s) exceeds your plan limit ({$maxAudioLength}s). Please upload a shorter audio file."])
                    ->withInput();
            }

            // For now, we'll create the memory record and handle file processing
            // In production, this should be moved to a queue job
            $memory = new Memory([
                'firebase_uid' => $user->firebase_uid,
                'title' => $validated['title'],
                'original_name' => $originalName,
                'unique_id' => $uniqueId,
                'metadata' => $metadata,
                'is_public' => $validated['is_public'] ?? false,
                'play_count' => 0,
                'waveform_color' => $validated['waveform_color'] ?? '#3B82F6',
                'background_color' => $validated['background_color'] ?? '#FFFFFF',
                'text_color' => $validated['text_color'] ?? '#1A1A1A',
                'font_family' => $validated['font_family'] ?? 'system-ui',
                'font_weight' => $validated['font_weight'] ?? 'bold',
            ]);

            // Create audio directory if it doesn't exist
            $audioDir = public_path('audio');
            if (!is_dir($audioDir)) {
                mkdir($audioDir, 0755, true);
            }
            
            // Store audio file directly in public directory
            $audioFileName = $uniqueId . '_audio.' . $audioFile->getClientOriginalExtension();
            $audioFile->move($audioDir, $audioFileName);
            $memory->audio_url = asset('audio/' . $audioFileName);

            // Handle waveform image (client-side generated or fallback)
            $waveformUrl = $this->handleWaveformImage($request, $uniqueId);
            $memory->image_url = $waveformUrl;

            // Generate QR code
            $qrUrl = $this->generateQrCode($uniqueId);
            $memory->qr_url = $qrUrl;

            // Set play URL
            $memory->play_url = route('memories.play', $uniqueId);

            // Save memory to database
            $memory->save();

            // Clean up temp file
            Storage::disk('local')->delete($tempPath);

            // TODO: Dispatch job for actual waveform generation
            // ProcessWaveformJob::dispatch($memory);

            Log::info('Memory created successfully', [
                'memory_id' => $memory->id,
                'user_id' => $user->id,
                'title' => $memory->title
            ]);

            return redirect()->route('memories.show', $memory->unique_id)
                ->with('success', 'Memory created successfully! Waveform processing will complete shortly.');

        } catch (Exception $e) {
            Log::error('Memory creation failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Clean up any temporary files
            if (isset($tempPath)) {
                Storage::disk('local')->delete($tempPath);
            }

            return redirect()->back()
                ->withErrors(['error' => 'Failed to create memory. Please try again.'])
                ->withInput();
        }
    }

    /**
     * Display the specified memory.
     */
    public function show(Memory $memory)
    {
        $user = Auth::user();
        
        // Check if user owns this memory or if it's public
        if ($memory->firebase_uid !== $user->firebase_uid && !$memory->is_public) {
            abort(403, 'Unauthorized access to this memory.');
        }

        return view('memories.show', compact('memory'));
    }

    /**
     * Show the voice recording interface.
     */
    public function record()
    {
        return view('memories.record');
    }

    /**
     * Handle audio upload from recording interface.
     */
    public function uploadAudio(Request $request)
    {
        Log::info('Upload audio request received', [
            'user_id' => Auth::id(),
            'request_data' => $request->all(),
            'files' => $request->files->all()
        ]);

        try {
            $request->validate([
                'audio' => 'required|file|mimes:wav,mp3,m4a,ogg,webm|max:50000', // 50MB max
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'is_public' => 'nullable|boolean',
                'metadata' => 'nullable|array'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', [
                'errors' => $e->errors(),
                'user_id' => Auth::id()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }

                try {
                    $user = Auth::user();
                    $audioFile = $request->file('audio');
                    
                    // Generate unique filename and ID
                    $filename = uniqid() . '_' . time() . '.' . $audioFile->getClientOriginalExtension();
                    $tempPath = 'temp/' . $filename;
                    $uniqueId = Memory::generateUniqueId();
                    
                    // Store temporarily
                    Storage::disk('local')->put($tempPath, file_get_contents($audioFile));
                    
                    // Handle waveform image
                    $waveformUrl = $this->handleWaveformImage($request, $uniqueId);
                    
                    // Generate QR code
                    $qrUrl = $this->generateQrCode($uniqueId);
                    
                    // Create memory record
                    $memory = Memory::create([
                        'firebase_uid' => $user->firebase_uid,
                        'title' => $request->title,
                        'description' => $request->description,
                        'audio_url' => $tempPath, // Temporary path
                        'image_url' => $waveformUrl,
                        'qr_url' => $qrUrl,
                        'play_url' => route('memories.play', $uniqueId),
                        'unique_id' => $uniqueId,
                        'metadata' => json_encode($request->metadata ?? []),
                        'is_public' => $request->boolean('is_public', false),
                        'waveform_color' => $request->waveform_color ?? '#3B82F6',
                        'background_color' => $request->background_color ?? '#FFFFFF',
                        'text_color' => $request->text_color ?? '#1A1A1A',
                        'font_family' => $request->font_family ?? 'system-ui',
                        'font_weight' => $request->font_weight ?? 'bold',
                        'play_count' => 0
                    ]);

                    // Clean up temp file
                    Storage::disk('local')->delete($tempPath);
                    
                    Log::info('Audio uploaded successfully with waveform and QR code', [
                        'memory_id' => $memory->id,
                        'user_id' => $user->id,
                        'title' => $memory->title,
                        'unique_id' => $uniqueId,
                        'waveform_url' => $waveformUrl,
                        'qr_url' => $qrUrl
                    ]);

                    return response()->json([
                        'success' => true,
                        'memory_id' => $memory->id,
                        'unique_id' => $uniqueId,
                        'message' => 'Memory created successfully! Waveform and QR code generated.'
                    ]);

                } catch (Exception $e) {
                    Log::error('Audio upload failed', [
                        'user_id' => Auth::id(),
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);

                    // Clean up temp file if it exists
                    if (isset($tempPath)) {
                        Storage::disk('local')->delete($tempPath);
                    }

                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload audio. Please try again.',
                        'error' => $e->getMessage()
                    ], 500);
                }
    }

    /**
     * Play a public memory by unique ID.
     */
    public function play(Memory $memory)
    {
        // Check if memory is public
        if (!$memory->is_public) {
            abort(404, 'Memory not found or not publicly accessible.');
        }

        // Increment play count
        $memory->incrementPlayCount();

        return view('memories.play', compact('memory'));
    }

    /**
     * Play a public memory by custom URL.
     */
    public function playByCustomUrl($customUrl)
    {
        $memory = Memory::where('custom_url', $customUrl)
            ->where('is_public', true)
            ->first();

        if (!$memory) {
            abort(404, 'Memory not found or not publicly accessible.');
        }

        // Increment play count
        $memory->incrementPlayCount();

        return view('memories.play', compact('memory'));
    }

    /**
     * Show the form for editing the specified memory.
     */
    public function edit(Memory $memory)
    {
        $user = Auth::user();
        
        // Check if user owns this memory
        if ($memory->firebase_uid !== $user->firebase_uid) {
            abort(403, 'Unauthorized to edit this memory.');
        }

        return view('memories.edit', compact('memory'));
    }

    /**
     * Update the specified memory in storage.
     */
    public function update(Request $request, Memory $memory)
    {
        $user = Auth::user();
        
        // Check if user owns this memory
        if ($memory->firebase_uid !== $user->firebase_uid) {
            abort(403, 'Unauthorized to edit this memory.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_public' => 'boolean'
        ]);

        try {
            $memory->update([
                'title' => $validated['title'],
                'is_public' => $validated['is_public'] ?? false,
            ]);

            Log::info('Memory updated successfully', [
                'memory_id' => $memory->id,
                'user_id' => $user->id
            ]);

            return redirect()->route('memories.show', $memory->unique_id)
                ->with('success', 'Memory updated successfully!');

        } catch (Exception $e) {
            Log::error('Memory update failed', [
                'memory_id' => $memory->id,
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Failed to update memory. Please try again.'])
                ->withInput();
        }
    }

    /**
     * Remove the specified memory from storage.
     */
    public function destroy(Memory $memory)
    {
        $user = Auth::user();
        
        // Check if user owns this memory
        if ($memory->firebase_uid !== $user->firebase_uid) {
            abort(403, 'Unauthorized to delete this memory.');
        }

        try {
            // Delete associated files
            $this->deleteMemoryFiles($memory);

            // Soft delete the memory
            $memory->delete();

            Log::info('Memory deleted successfully', [
                'memory_id' => $memory->id,
                'user_id' => $user->id
            ]);

            return redirect()->route('memories.index')
                ->with('success', 'Memory deleted successfully!');

        } catch (Exception $e) {
            Log::error('Memory deletion failed', [
                'memory_id' => $memory->id,
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Failed to delete memory. Please try again.']);
        }
    }


    /**
     * Extract audio metadata from file using getID3.
     */
    private function extractAudioMetadata(string $filePath): array
    {
        $metadata = [
            'file_size' => filesize($filePath),
            'mime_type' => mime_content_type($filePath),
            'format' => pathinfo($filePath, PATHINFO_EXTENSION),
        ];

        try {
            // Initialize getID3 engine
            $getID3 = new getID3();
            $getID3->setOption(['encoding' => 'UTF-8']);
            
            // Analyze the audio file
            $fileInfo = $getID3->analyze($filePath);
            
            // Extract duration
            if (isset($fileInfo['playtime_seconds'])) {
                $metadata['duration'] = (float) $fileInfo['playtime_seconds'];
            } else {
                // Fallback to file size estimation for very small files
                $metadata['duration'] = $this->estimateDurationFromFileSize($filePath);
            }
            
            // Extract additional metadata if available
            if (isset($fileInfo['audio'])) {
                $audio = $fileInfo['audio'];
                
                if (isset($audio['bitrate'])) {
                    $metadata['bitrate'] = $audio['bitrate'];
                }
                
                if (isset($audio['sample_rate'])) {
                    $metadata['sample_rate'] = $audio['sample_rate'];
                }
                
                if (isset($audio['channels'])) {
                    $metadata['channels'] = $audio['channels'];
                }
            }
            
            // Extract format information
            if (isset($fileInfo['fileformat'])) {
                $metadata['detected_format'] = $fileInfo['fileformat'];
            }
            
            Log::debug('Audio metadata extracted', [
                'file_path' => basename($filePath),
                'duration' => $metadata['duration'] ?? 'unknown',
                'file_size' => $metadata['file_size']
            ]);
            
        } catch (Exception $e) {
            Log::warning('getID3 metadata extraction failed', [
                'error' => $e->getMessage(),
                'file_path' => basename($filePath)
            ]);
            
            // Fallback to conservative estimation
            $metadata['duration'] = $this->estimateDurationFromFileSize($filePath);
        }

        return $metadata;
    }

    /**
     * Estimate duration from file size as a fallback method.
     */
    private function estimateDurationFromFileSize(string $filePath): float
    {
        $fileSize = filesize($filePath);
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        // Conservative estimation based on typical bitrates
        $estimatedBitrate = match($extension) {
            'mp3' => 128000, // 128 kbps
            'wav' => 1411000, // 16-bit 44.1kHz stereo
            'm4a', 'aac' => 128000, // 128 kbps
            default => 128000
        };
        
        // Calculate approximate duration (file size in bits / bitrate)
        $estimatedDuration = ($fileSize * 8) / $estimatedBitrate;
        
        // For small files (likely short sounds), provide conservative estimates
        if ($fileSize < 50000) { // Files under 50KB are likely very short
            return min($estimatedDuration, 3); // Max 3 seconds for tiny files
        } elseif ($fileSize < 100000) { // Files under 100KB
            return min($estimatedDuration, 10); // Max 10 seconds
        }
        
        return $estimatedDuration;
    }

    /**
     * Handle waveform image from client-side generation and embed QR code.
     */
    private function handleWaveformImage(Request $request, string $uniqueId): string
    {
        try {
            // Check if client-side generated waveform image was provided
            if ($request->hasFile('waveform_image')) {
                $waveformFile = $request->file('waveform_image');
                
                // Store the client-generated waveform image directly in public directory
                $waveformDir = public_path('images/waveforms');
                
                // Create directory if it doesn't exist
                if (!is_dir($waveformDir)) {
                    mkdir($waveformDir, 0755, true);
                }
                
                $waveformFileName = $uniqueId . '_waveform.png';
                $waveformPath = $waveformDir . '/' . $waveformFileName;
                $waveformFile->move($waveformDir, $waveformFileName);
                
                // Embed QR code into the waveform image
                $this->embedQrCodeIntoWaveform($waveformPath, $uniqueId);
                
                $waveformUrl = asset('images/waveforms/' . $waveformFileName);
                
                Log::info('Client-generated waveform stored with embedded QR', [
                    'unique_id' => $uniqueId,
                    'path' => $waveformPath,
                    'url' => $waveformUrl
                ]);
                
                return $waveformUrl;
            }
            
            // Fallback to placeholder if no client-side waveform provided
            Log::info('Using placeholder waveform', ['unique_id' => $uniqueId]);
            return asset('images/placeholder-waveform.png');
            
        } catch (Exception $e) {
            Log::error('Waveform handling failed', [
                'unique_id' => $uniqueId,
                'error' => $e->getMessage()
            ]);
            
            return asset('images/default-waveform.png');
        }
    }

    /**
     * Embed QR code into waveform image.
     */
    private function embedQrCodeIntoWaveform(string $waveformPath, string $uniqueId): void
    {
        try {
            // Check if GD extension is available
            if (!extension_loaded('gd')) {
                Log::warning('GD extension not available, skipping QR embedding');
                return;
            }
            
            // Generate QR code first
            $playUrl = route('memories.play', $uniqueId);
            
            $qrCode = new QrCode(
                data: $playUrl,
                errorCorrectionLevel: ErrorCorrectionLevel::Low,
                size: 120, // Smaller size for embedding
                margin: 5
            );
            
            $writer = new PngWriter();
            $qrResult = $writer->write($qrCode);
            
            // Load the waveform image
            $waveformImage = imagecreatefrompng($waveformPath);
            if (!$waveformImage) {
                Log::warning('Failed to load waveform image for QR embedding');
                return;
            }
            
            // Create QR code image from string
            $qrImage = imagecreatefromstring($qrResult->getString());
            if (!$qrImage) {
                Log::warning('Failed to create QR image for embedding');
                imagedestroy($waveformImage);
                return;
            }
            
            // Get image dimensions
            $waveformWidth = imagesx($waveformImage);
            $waveformHeight = imagesy($waveformImage);
            $qrWidth = imagesx($qrImage);
            $qrHeight = imagesy($qrImage);
            
            // Calculate QR position (bottom-left with padding)
            $padding = (int)($waveformWidth * 0.05); // 5% padding
            $qrSize = (int)($waveformHeight * 0.15); // 15% of image height
            
            $qrX = $padding;
            $qrY = $waveformHeight - $qrSize - $padding;
            
            // Create white background for QR code
            $white = imagecolorallocate($waveformImage, 255, 255, 255);
            imagefilledrectangle($waveformImage, $qrX - 5, $qrY - 5, $qrX + $qrSize + 5, $qrY + $qrSize + 5, $white);
            
            // Resize and copy QR code onto waveform
            imagecopyresampled(
                $waveformImage, $qrImage,
                $qrX, $qrY, // Destination x, y
                0, 0, // Source x, y
                $qrSize, $qrSize, // Destination width, height
                $qrWidth, $qrHeight // Source width, height
            );
            
            // Save the modified waveform
            imagepng($waveformImage, $waveformPath);
            
            // Cleanup
            imagedestroy($waveformImage);
            imagedestroy($qrImage);
            
            Log::info('QR code embedded successfully into waveform', [
                'unique_id' => $uniqueId,
                'waveform_path' => $waveformPath,
                'qr_size' => $qrSize
            ]);
            
        } catch (Exception $e) {
            Log::error('Failed to embed QR code into waveform', [
                'unique_id' => $uniqueId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
    /**
     * Generate QR code for memory sharing.
     */
    private function generateQrCode(string $uniqueId): string
    {
        try {
            $playUrl = route('memories.play', $uniqueId);
            
            // Create QR code using v6.x constructor with named parameters
            $qrCode = new QrCode(
                data: $playUrl,
                errorCorrectionLevel: ErrorCorrectionLevel::Low,
                size: 300,
                margin: 10
            );

            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            // Store QR code directly in public directory
            $qrFileName = $uniqueId . '_qr.png';
            $qrDir = public_path('images/qr');
            
            // Create directory if it doesn't exist
            if (!is_dir($qrDir)) {
                mkdir($qrDir, 0755, true);
            }
            
            $qrPath = $qrDir . '/' . $qrFileName;
            file_put_contents($qrPath, $result->getString());
            
            $qrUrl = asset('images/qr/' . $qrFileName);
            
            Log::info('QR code generated successfully', [
                'unique_id' => $uniqueId,
                'path' => $qrPath,
                'url' => $qrUrl,
                'play_url' => $playUrl
            ]);
            
            return $qrUrl;

        } catch (Exception $e) {
            Log::error('QR code generation failed', [
                'unique_id' => $uniqueId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return asset('images/placeholder-qr.png');
        }
    }

    /**
     * Delete memory files from storage.
     */
    private function deleteMemoryFiles(Memory $memory): void
    {
        try {
            // Delete audio file
            if ($memory->audio_url && !str_contains($memory->audio_url, 'placeholder')) {
                $audioPath = str_replace(url('/'), public_path(), $memory->audio_url);
                if (file_exists($audioPath)) {
                    unlink($audioPath);
                }
            }

            // Delete waveform image
            if ($memory->image_url && !str_contains($memory->image_url, 'placeholder')) {
                $imagePath = str_replace(url('/'), public_path(), $memory->image_url);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            // Delete QR code image
            if ($memory->qr_url && !str_contains($memory->qr_url, 'placeholder')) {
                $qrPath = str_replace(url('/'), public_path(), $memory->qr_url);
                if (file_exists($qrPath)) {
                    unlink($qrPath);
                }
            }

        } catch (Exception $e) {
            Log::warning('Failed to delete some memory files', [
                'memory_id' => $memory->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
y