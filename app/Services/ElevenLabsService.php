<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ElevenLabsService
{
    private string $apiKey;
    private string $baseUrl = 'https://api.elevenlabs.io/v1';

    public function __construct()
    {
        $this->apiKey = config('services.elevenlabs.api_key');
        
        if (!$this->apiKey) {
            throw new \Exception('ElevenLabs API key not configured');
        }
    }

    /**
     * Create a voice clone from audio file.
     */
    public function createVoiceClone(string $audioUrl, string $voiceName, string $description = ''): array
    {
        try {
            // Download audio file
            $audioData = file_get_contents($audioUrl);
            if (!$audioData) {
                throw new \Exception('Failed to download audio file');
            }

            // Create temporary file for multipart upload
            $tempFile = tempnam(sys_get_temp_dir(), 'voice_clone_');
            file_put_contents($tempFile, $audioData);

            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey,
            ])->attach('files', file_get_contents($tempFile), 'audio.mp3')
            ->post($this->baseUrl . '/voices/add', [
                'name' => $voiceName,
                'description' => $description,
            ]);

            // Clean up temp file
            unlink($tempFile);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'voice_id' => $data['voice_id'] ?? null,
                    'data' => $data,
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->body(),
                    'status' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('ElevenLabs voice clone creation failed', [
                'error' => $e->getMessage(),
                'voice_name' => $voiceName,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate speech from text using a voice clone.
     */
    public function generateSpeech(string $voiceId, string $text, array $options = []): array
    {
        try {
            $defaultOptions = [
                'text' => $text,
                'model_id' => 'eleven_multilingual_v2',
                'voice_settings' => [
                    'stability' => 0.5,
                    'similarity_boost' => 0.5,
                ],
            ];

            $payload = array_merge($defaultOptions, $options);

            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey,
                'Accept' => 'audio/mpeg',
            ])->post($this->baseUrl . "/text-to-speech/{$voiceId}", $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'audio_data' => $response->body(),
                    'content_type' => 'audio/mpeg',
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->body(),
                    'status' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('ElevenLabs speech generation failed', [
                'error' => $e->getMessage(),
                'voice_id' => $voiceId,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get voice details from ElevenLabs.
     */
    public function getVoice(string $voiceId): array
    {
        try {
            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey,
            ])->get($this->baseUrl . "/voices/{$voiceId}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->body(),
                    'status' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Delete a voice from ElevenLabs.
     */
    public function deleteVoice(string $voiceId): array
    {
        try {
            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey,
            ])->delete($this->baseUrl . "/voices/{$voiceId}");

            if ($response->successful()) {
                return [
                    'success' => true,
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->body(),
                    'status' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get user's subscription details.
     */
    public function getUserSubscription(): array
    {
        try {
            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey,
            ])->get($this->baseUrl . '/user/subscription');

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->body(),
                    'status' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}


