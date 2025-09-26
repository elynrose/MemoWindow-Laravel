<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Record a Memory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="recording-interface">
                        <!-- Recording Controls -->
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Record Your Voice Memory</h3>
                            <p class="text-gray-600 mb-6">Click the microphone to start recording. Speak clearly and from the heart.</p>
                            
                            <!-- Recording Button -->
                            <button id="recordBtn" class="bg-red-500 hover:bg-red-600 text-white font-bold py-4 px-8 rounded-full text-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <i class="fas fa-microphone mr-2"></i>
                                <span id="recordBtnText">Start Recording</span>
                            </button>
                            
                            <!-- Recording Status -->
                            <div id="recordingStatus" class="mt-4 hidden">
                                <div class="flex items-center justify-center">
                                    <div class="animate-pulse bg-red-500 w-3 h-3 rounded-full mr-2"></div>
                                    <span class="text-red-600 font-semibold">Recording...</span>
                                </div>
                                <div class="mt-2 text-sm text-gray-500">Click stop when you're finished</div>
                            </div>
                        </div>

                        <!-- Audio Visualization -->
                        <div class="mb-8">
                            <canvas id="audioVisualizer" class="w-full h-32 bg-gray-100 rounded-lg border-2 border-gray-200"></canvas>
                        </div>

                        <!-- Recording Info -->
                        <div id="recordingInfo" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 hidden">
                            <div class="flex items-center">
                                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                <div>
                                    <h4 class="font-semibold text-blue-800">Recording Tips</h4>
                                    <ul class="text-sm text-blue-700 mt-1">
                                        <li>• Speak clearly and at a normal pace</li>
                                        <li>• Keep the microphone close but not too close</li>
                                        <li>• Record in a quiet environment</li>
                                        <li>• Aim for 30 seconds to 5 minutes</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Audio Player (for playback) -->
                        <div id="audioPlayer" class="mb-6 hidden">
                            <h4 class="font-semibold text-gray-800 mb-2">Preview Your Recording</h4>
                            <audio id="playbackAudio" controls class="w-full"></audio>
                            <div class="mt-2 flex justify-center space-x-4">
                                <button id="playBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                                    <i class="fas fa-play mr-1"></i> Play
                                </button>
                                <button id="stopPlayBtn" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                    <i class="fas fa-stop mr-1"></i> Stop
                                </button>
                            </div>
                        </div>

                        <!-- Memory Details Form -->
                        <div id="memoryForm" class="bg-gray-50 rounded-lg p-6 hidden">
                            <h4 class="font-semibold text-gray-800 mb-4">Save Your Memory</h4>
                            
                            <form id="saveMemoryForm">
                                @csrf
                                <div class="mb-4">
                                    <label for="memoryTitle" class="block text-sm font-medium text-gray-700 mb-2">
                                        Memory Title <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="memoryTitle" name="title" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="e.g., Mom's Laughter, Grandpa's Story, Our Wedding Vows">
                                </div>

                                <div class="mb-4">
                                    <label for="memoryDescription" class="block text-sm font-medium text-gray-700 mb-2">
                                        Description (optional)
                                    </label>
                                    <textarea id="memoryDescription" name="description" rows="3"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                              placeholder="Add any additional context about this memory..."></textarea>
                                </div>

                                <div class="flex items-center mb-4">
                                    <input type="checkbox" id="isPublic" name="is_public" value="1"
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="isPublic" class="ml-2 block text-sm text-gray-700">
                                        Make this memory public (others can view and play it)
                                    </label>
                                </div>

                                <div class="flex justify-end space-x-4">
                                    <button type="button" id="recordAgainBtn" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded">
                                        <i class="fas fa-redo mr-1"></i> Record Again
                                    </button>
                                    <button type="submit" id="saveBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                                        <i class="fas fa-save mr-1"></i> Save Memory
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Processing Status -->
                        <div id="processingStatus" class="text-center hidden">
                            <div class="inline-flex items-center">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mr-3"></div>
                                <span class="text-lg font-semibold text-gray-700">Processing your memory...</span>
                            </div>
                            <p class="text-gray-500 mt-2">This may take a few moments</p>
                        </div>

                        <!-- Success Message -->
                        <div id="successMessage" class="text-center hidden">
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                                <i class="fas fa-check-circle mr-2"></i>
                                <strong>Memory saved successfully!</strong>
                                <p class="mt-1">Your voice memory has been processed and is ready to view.</p>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('memories.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                                    View My Memories
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        class VoiceRecorder {
            constructor() {
                this.mediaRecorder = null;
                this.audioChunks = [];
                this.audioBlob = null;
                this.audioUrl = null;
                this.isRecording = false;
                this.audioContext = null;
                this.analyser = null;
                this.microphone = null;
                this.visualizer = null;
                this.animationId = null;
                
                this.initializeElements();
                this.initializeEventListeners();
            }

            initializeElements() {
                this.recordBtn = document.getElementById('recordBtn');
                this.recordBtnText = document.getElementById('recordBtnText');
                this.recordingStatus = document.getElementById('recordingStatus');
                this.recordingInfo = document.getElementById('recordingInfo');
                this.audioPlayer = document.getElementById('audioPlayer');
                this.playbackAudio = document.getElementById('playbackAudio');
                this.playBtn = document.getElementById('playBtn');
                this.stopPlayBtn = document.getElementById('stopPlayBtn');
                this.memoryForm = document.getElementById('memoryForm');
                this.saveMemoryForm = document.getElementById('saveMemoryForm');
                this.recordAgainBtn = document.getElementById('recordAgainBtn');
                this.saveBtn = document.getElementById('saveBtn');
                this.processingStatus = document.getElementById('processingStatus');
                this.successMessage = document.getElementById('successMessage');
                this.visualizer = document.getElementById('audioVisualizer');
            }

            initializeEventListeners() {
                this.recordBtn.addEventListener('click', () => this.toggleRecording());
                this.playBtn.addEventListener('click', () => this.playAudio());
                this.stopPlayBtn.addEventListener('click', () => this.stopAudio());
                this.recordAgainBtn.addEventListener('click', () => this.resetRecording());
                this.saveMemoryForm.addEventListener('submit', (e) => this.saveMemory(e));
            }

            async toggleRecording() {
                if (!this.isRecording) {
                    await this.startRecording();
                } else {
                    this.stopRecording();
                }
            }

            async startRecording() {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ 
                        audio: {
                            echoCancellation: true,
                            noiseSuppression: true,
                            sampleRate: 44100
                        } 
                    });
                    
                    this.mediaRecorder = new MediaRecorder(stream, {
                        mimeType: 'audio/webm;codecs=opus'
                    });
                    
                    this.audioChunks = [];
                    
                    this.mediaRecorder.ondataavailable = (event) => {
                        this.audioChunks.push(event.data);
                    };
                    
                    this.mediaRecorder.onstop = () => {
                        this.audioBlob = new Blob(this.audioChunks, { type: 'audio/webm' });
                        this.audioUrl = URL.createObjectURL(this.audioBlob);
                        this.playbackAudio.src = this.audioUrl;
                        this.showAudioPlayer();
                        this.showMemoryForm();
                    };
                    
                    this.mediaRecorder.start();
                    this.isRecording = true;
                    
                    // Update UI
                    this.recordBtn.classList.remove('bg-red-500', 'hover:bg-red-600');
                    this.recordBtn.classList.add('bg-red-600', 'hover:bg-red-700');
                    this.recordBtnText.innerHTML = '<i class="fas fa-stop mr-2"></i>Stop Recording';
                    this.recordingStatus.classList.remove('hidden');
                    this.recordingInfo.classList.remove('hidden');
                    
                    // Start audio visualization
                    this.setupAudioVisualization(stream);
                    
                } catch (error) {
                    console.error('Error accessing microphone:', error);
                    alert('Unable to access microphone. Please check your permissions.');
                }
            }

            stopRecording() {
                if (this.mediaRecorder && this.isRecording) {
                    this.mediaRecorder.stop();
                    this.isRecording = false;
                    
                    // Update UI
                    this.recordBtn.classList.remove('bg-red-600', 'hover:bg-red-700');
                    this.recordBtn.classList.add('bg-red-500', 'hover:bg-red-600');
                    this.recordBtnText.innerHTML = '<i class="fas fa-microphone mr-2"></i>Start Recording';
                    this.recordingStatus.classList.add('hidden');
                    
                    // Stop audio visualization
                    if (this.animationId) {
                        cancelAnimationFrame(this.animationId);
                    }
                }
            }

            setupAudioVisualization(stream) {
                this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
                this.analyser = this.audioContext.createAnalyser();
                this.microphone = this.audioContext.createMediaStreamSource(stream);
                
                this.analyser.fftSize = 256;
                this.microphone.connect(this.analyser);
                
                const bufferLength = this.analyser.frequencyBinCount;
                const dataArray = new Uint8Array(bufferLength);
                const canvas = this.visualizer;
                const ctx = canvas.getContext('2d');
                
                const draw = () => {
                    if (!this.isRecording) return;
                    
                    this.animationId = requestAnimationFrame(draw);
                    this.analyser.getByteFrequencyData(dataArray);
                    
                    ctx.fillStyle = '#f3f4f6';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    
                    const barWidth = (canvas.width / bufferLength) * 2.5;
                    let barHeight;
                    let x = 0;
                    
                    for (let i = 0; i < bufferLength; i++) {
                        barHeight = (dataArray[i] / 255) * canvas.height;
                        
                        const r = barHeight + 25 * (i / bufferLength);
                        const g = 250 * (i / bufferLength);
                        const b = 50;
                        
                        ctx.fillStyle = `rgb(${r},${g},${b})`;
                        ctx.fillRect(x, canvas.height - barHeight, barWidth, barHeight);
                        
                        x += barWidth + 1;
                    }
                };
                
                draw();
            }

            showAudioPlayer() {
                this.audioPlayer.classList.remove('hidden');
            }

            showMemoryForm() {
                this.memoryForm.classList.remove('hidden');
            }

            playAudio() {
                this.playbackAudio.play();
            }

            stopAudio() {
                this.playbackAudio.pause();
                this.playbackAudio.currentTime = 0;
            }

            resetRecording() {
                // Reset all UI elements
                this.audioPlayer.classList.add('hidden');
                this.memoryForm.classList.add('hidden');
                this.processingStatus.classList.add('hidden');
                this.successMessage.classList.add('hidden');
                
                // Reset form
                this.saveMemoryForm.reset();
                
                // Clean up audio
                if (this.audioUrl) {
                    URL.revokeObjectURL(this.audioUrl);
                    this.audioUrl = null;
                }
                
                this.audioBlob = null;
            }

            async saveMemory(e) {
                e.preventDefault();
                
                if (!this.audioBlob) {
                    alert('No audio recorded. Please record something first.');
                    return;
                }
                
                const formData = new FormData();
                formData.append('audio', this.audioBlob, 'recording.webm');
                formData.append('title', document.getElementById('memoryTitle').value);
                formData.append('description', document.getElementById('memoryDescription').value);
                formData.append('is_public', document.getElementById('isPublic').checked ? '1' : '0');
                formData.append('_token', '{{ csrf_token() }}');
                
                // Generate waveform from recorded audio
                try {
                    console.log('Generating waveform for recorded audio...');
                    const waveformBlob = await this.generateWaveformFromAudio(this.audioBlob, document.getElementById('memoryTitle').value);
                    if (waveformBlob) {
                        formData.append('waveform_image', waveformBlob, 'waveform.png');
                        console.log('Waveform generated and added to form data');
                    }
                } catch (error) {
                    console.warn('Waveform generation failed:', error);
                    // Continue without waveform - will use placeholder
                }
                
                // Show processing status
                this.memoryForm.classList.add('hidden');
                this.processingStatus.classList.remove('hidden');
                
                try {
                    const response = await fetch('{{ route("memories.upload-audio") }}', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.processingStatus.classList.add('hidden');
                        this.successMessage.classList.remove('hidden');
                    } else {
                        throw new Error(result.message || 'Failed to save memory');
                    }
                    
                } catch (error) {
                    console.error('Error saving memory:', error);
                    this.processingStatus.classList.add('hidden');
                    this.memoryForm.classList.remove('hidden');
                    alert('Failed to save memory. Please try again.');
                }
            }

            /**
             * Generate waveform from audio blob.
             */
            async generateWaveformFromAudio(audioBlob, title = 'Untitled Memory') {
                try {
                    console.log('Starting waveform generation for:', audioBlob.name || 'recorded audio');
                    
                    // Create audio context and decode audio data
                    const arrayBuffer = await audioBlob.arrayBuffer();
                    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    const audioBuffer = await audioContext.decodeAudioData(arrayBuffer);
                    
                    // Generate waveform peaks
                    const peaks = this.computePeaksFromBuffer(audioBuffer, 800); // 800 points for good resolution
                    
                    // Create high-quality canvas for waveform
                    const canvas = document.createElement('canvas');
                    const W = 1200; // Width for good quality
                    const H = 800;  // Height for good quality
                    canvas.width = W;
                    canvas.height = H;
                    const ctx = canvas.getContext('2d');
                    
                    // Enable high-quality rendering
                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';
                    
                    // White background
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, W, H);
                    
                    // Calculate layout
                    const titleHeight = Math.floor(H * 0.15); // 15% for title
                    const padding = Math.floor(W * 0.05); // 5% padding
                    const qrSize = Math.floor(H * 0.15); // QR code size
                    
                    const waveformArea = {
                        x: padding,
                        y: titleHeight + padding,
                        width: W - (padding * 2),
                        height: H - titleHeight - qrSize - (padding * 3)
                    };
                    
                    // Draw title
                    ctx.fillStyle = '#1a1a1a';
                    const fontSize = Math.floor(W * 0.04);
                    ctx.font = `bold ${fontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(title, W / 2, titleHeight / 2);
                    
                    // Draw waveform
                    this.drawWaveform(ctx, peaks, waveformArea);
                    
                    // Convert canvas to blob
                    return new Promise((resolve) => {
                        canvas.toBlob((blob) => {
                            if (blob) {
                                console.log('Waveform generated successfully:', blob.size, 'bytes');
                                resolve(blob);
                            } else {
                                console.warn('Failed to generate waveform blob');
                                resolve(null);
                            }
                        }, 'image/png', 0.95);
                    });
                    
                } catch (error) {
                    console.error('Waveform generation failed:', error);
                    return null;
                }
            }

            /**
             * Compute waveform peaks from audio buffer.
             */
            computePeaksFromBuffer(buffer, samples) {
                const channelData = buffer.getChannelData(0);
                const blockSize = Math.floor(channelData.length / samples);
                const peaks = [];
                
                for (let i = 0; i < samples; i++) {
                    const start = i * blockSize;
                    const end = Math.min(start + blockSize, channelData.length);
                    
                    let max = 0;
                    for (let j = start; j < end; j++) {
                        const abs = Math.abs(channelData[j]);
                        if (abs > max) {
                            max = abs;
                        }
                    }
                    peaks.push(max);
                }
                
                return peaks;
            }

            /**
             * Draw waveform on canvas context.
             */
            drawWaveform(ctx, peaks, area) {
                const { x, y, width, height } = area;
                const centerY = y + height / 2;
                const barWidth = width / peaks.length;
                const maxBarHeight = height * 0.8;
                
                // Create gradient
                const gradient = ctx.createLinearGradient(x, y, x, y + height);
                gradient.addColorStop(0, '#667eea');
                gradient.addColorStop(0.5, '#764ba2');
                gradient.addColorStop(1, '#f093fb');
                
                ctx.fillStyle = gradient;
                
                // Draw waveform bars
                for (let i = 0; i < peaks.length; i++) {
                    const barHeight = peaks[i] * maxBarHeight;
                    const barX = x + (i * barWidth);
                    
                    // Draw bar from center
                    ctx.fillRect(
                        barX,
                        centerY - barHeight / 2,
                        Math.max(1, barWidth - 1),
                        barHeight
                    );
                }
            }
        }

        // Initialize the voice recorder when the page loads
        document.addEventListener('DOMContentLoaded', () => {
            new VoiceRecorder();
        });
    </script>
</x-app-layout>
