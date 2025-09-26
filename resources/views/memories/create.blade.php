<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🎵 {{ __('Create New Memory') }}
            </h2>
            <a href="{{ route('memories.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                ← Back to Memories
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Upload Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('memories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" onsubmit="return validateForm(event)" id="memory-form">
                        @csrf

                        <!-- Title Field -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Memory Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title') }}"
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                   placeholder="e.g., Mom's Laughter, Dad's Bedtime Story"
                                   required>
                            <p class="mt-1 text-sm text-gray-500">Give your memory a meaningful name that captures the moment.</p>
                        </div>

                        <!-- Options Toggle -->
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <button type="button" 
                                    id="options-toggle" 
                                    class="flex items-center justify-between w-full text-left focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 rounded-md"
                                    onclick="toggleOptions()">
                                <div class="flex items-center">
                                    <span class="text-lg mr-2">⚙️</span>
                                    <span class="text-lg font-medium text-gray-900">Options</span>
                                    <span class="ml-2 text-sm text-gray-500">Customize waveform appearance</span>
                                </div>
                                <svg id="options-arrow" class="w-5 h-5 text-gray-500 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <!-- Collapsible Options Content -->
                            <div id="options-content" class="hidden mt-4 space-y-6">
                                <!-- Color Pickers Row -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <!-- Waveform Color Picker -->
                                    <div>
                                        <label for="waveform_color" class="block text-sm font-medium text-gray-700 mb-2">
                                            🎨 Waveform Color
                                        </label>
                                        <div class="flex items-center space-x-3">
                                            <input type="color" 
                                                   name="waveform_color" 
                                                   id="waveform_color" 
                                                   value="#3B82F6"
                                                   class="w-12 h-10 border border-gray-300 rounded-md cursor-pointer"
                                                   onchange="updateWaveformColorPreview()">
                                            <div class="flex-1">
                                                <input type="text" 
                                                       id="waveform_color_hex" 
                                                       value="#3B82F6"
                                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                       placeholder="#3B82F6"
                                                       onchange="updateWaveformColorFromHex()">
                                            </div>
                                            <div id="waveform_color_preview" class="w-8 h-8 rounded border border-gray-300" style="background-color: #3B82F6;"></div>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">Color for the waveform bars</p>
                                    </div>

                                    <!-- Background Color Picker -->
                                    <div>
                                        <label for="background_color" class="block text-sm font-medium text-gray-700 mb-2">
                                            🖼️ Background Color
                                        </label>
                                        <div class="flex items-center space-x-3">
                                            <input type="color" 
                                                   name="background_color" 
                                                   id="background_color" 
                                                   value="#FFFFFF"
                                                   class="w-12 h-10 border border-gray-300 rounded-md cursor-pointer"
                                                   onchange="updateBackgroundColorPreview()">
                                            <div class="flex-1">
                                                <input type="text" 
                                                       id="background_color_hex" 
                                                       value="#FFFFFF"
                                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                       placeholder="#FFFFFF"
                                                       onchange="updateBackgroundColorFromHex()">
                                            </div>
                                            <div id="background_color_preview" class="w-8 h-8 rounded border border-gray-300" style="background-color: #FFFFFF;"></div>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">Background color for the waveform</p>
                                    </div>

                                    <!-- Text Color Picker -->
                                    <div>
                                        <label for="text_color" class="block text-sm font-medium text-gray-700 mb-2">
                                            📝 Text Color
                                        </label>
                                        <div class="flex items-center space-x-3">
                                            <input type="color" 
                                                   name="text_color" 
                                                   id="text_color" 
                                                   value="#1A1A1A"
                                                   class="w-12 h-10 border border-gray-300 rounded-md cursor-pointer"
                                                   onchange="updateTextColorPreview()">
                                            <div class="flex-1">
                                                <input type="text" 
                                                       id="text_color_hex" 
                                                       value="#1A1A1A"
                                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                       placeholder="#1A1A1A"
                                                       onchange="updateTextColorFromHex()">
                                            </div>
                                            <div id="text_color_preview" class="w-8 h-8 rounded border border-gray-300" style="background-color: #1A1A1A;"></div>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">Color for the title text</p>
                                    </div>
                                </div>

                                <!-- Font Selection Row -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Font Family Selection -->
                                    <div>
                                        <label for="font_family" class="block text-sm font-medium text-gray-700 mb-2">
                                            🔤 Font Family
                                        </label>
                                        <select name="font_family" id="font_family" 
                                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="system-ui">System UI (Default)</option>
                                            <option value="Arial">Arial</option>
                                            <option value="Helvetica">Helvetica</option>
                                            <option value="Georgia">Georgia</option>
                                            <option value="Times New Roman">Times New Roman</option>
                                            <option value="Courier New">Courier New</option>
                                            <option value="Verdana">Verdana</option>
                                            <option value="Trebuchet MS">Trebuchet MS</option>
                                            <option value="Impact">Impact</option>
                                            <option value="Comic Sans MS">Comic Sans MS</option>
                                        </select>
                                        <p class="mt-1 text-sm text-gray-500">Font family for the title text</p>
                                    </div>

                                    <!-- Font Weight Selection -->
                                    <div>
                                        <label for="font_weight" class="block text-sm font-medium text-gray-700 mb-2">
                                            💪 Font Weight
                                        </label>
                                        <select name="font_weight" id="font_weight" 
                                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="normal">Normal</option>
                                            <option value="bold" selected>Bold</option>
                                            <option value="lighter">Light</option>
                                            <option value="bolder">Extra Bold</option>
                                        </select>
                                        <p class="mt-1 text-sm text-gray-500">Font weight for the title text</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Audio Source Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-4">
                                Audio Source <span class="text-red-500">*</span>
                            </label>
                            
                            <!-- Source Selection Tabs -->
                            <div class="flex border-b border-gray-200 mb-6">
                                <button type="button" 
                                        class="px-4 py-2 text-sm font-medium border-b-2 border-indigo-500 text-indigo-600" 
                                        id="record-tab"
                                        onclick="switchTab('record')">
                                    🎤 Record Audio
                                </button>
                                <button type="button" 
                                        class="px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700" 
                                        id="upload-tab"
                                        onclick="switchTab('upload')">
                                    📁 Upload File
                                </button>
                            </div>
                            
                            <!-- Record Audio Section -->
                            <div id="record-section" class="space-y-4">
                                <div class="bg-gradient-to-r from-red-50 to-pink-50 border-2 border-dashed border-red-300 rounded-lg p-8 text-center">
                                    <div class="space-y-4">
                                        <div class="text-4xl" id="record-icon">🎤</div>
                                        <div>
                                            <p class="text-lg font-medium text-gray-900" id="record-status">Ready to record</p>
                                            <p class="text-sm text-gray-600" id="record-timer">Maximum {{ $maxAudioLength }} seconds</p>
                                        </div>
                                        
                                        <!-- Recording Controls -->
                                        <div class="space-y-3">
                                            <button type="button" 
                                                    id="start-record-btn"
                                                    onclick="startRecording()"
                                                    class="inline-flex items-center px-6 py-3 bg-red-600 border border-transparent rounded-full font-semibold text-sm text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                🎙️ Start Recording
                                            </button>
                                            
                                            <button type="button" 
                                                    id="stop-record-btn"
                                                    onclick="stopRecording()"
                                                    style="display: none;"
                                                    class="inline-flex items-center px-6 py-3 bg-gray-600 border border-transparent rounded-full font-semibold text-sm text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                ⏹️ Stop Recording
                                            </button>
                                        </div>
                                        
                                        <!-- Audio Playback -->
                                        <div id="recorded-audio" style="display: none;" class="mt-4">
                                            <audio controls class="w-full max-w-md mx-auto mb-3" id="audio-preview"></audio>
                                            <div class="flex justify-center space-x-2">
                                                <button type="button" 
                                                        onclick="reRecord()"
                                                        class="inline-flex items-center px-3 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 focus:bg-yellow-700 active:bg-yellow-900 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                    🔄 Record Again
                                                </button>
                                            </div>
                                            
                                            <!-- Recording Status Indicator -->
                                            <div id="recording-ready" style="display: none;" class="mt-4 p-3 bg-green-100 border-2 border-green-400 rounded-lg text-center">
                                                <div class="text-green-700 font-semibold">✅ Recording Ready!</div>
                                                <div class="text-green-600 text-sm">Your audio is automatically prepared. You can now create your memory below.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Upload File Section -->
                            <div id="upload-section" style="display: none;">
                                <!-- Drag & Drop Area -->
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-indigo-400 transition-colors" 
                                     id="drop-zone">
                                    <div class="space-y-4">
                                        <div class="text-4xl">📁</div>
                                        <div>
                                            <p class="text-lg font-medium text-gray-900">Upload your audio file</p>
                                            <p class="text-sm text-gray-600">Drag and drop or click to browse</p>
                                        </div>
                                        <button type="button" 
                                                onclick="document.getElementById('audio_file').click()"
                                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            📁 Choose File
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hidden file input -->
                            <input type="file" 
                                   name="audio_file" 
                                   id="audio_file" 
                                   accept=".mp3,.wav,.m4a,.aac"
                                   class="hidden">
                            
                            <!-- File Info -->
                            <div id="file-info" class="mt-3 hidden">
                                <div class="bg-gray-50 rounded-lg p-3 border">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <div class="text-2xl">🎵</div>
                                            <div>
                                                <p class="font-medium text-gray-900" id="file-name"></p>
                                                <p class="text-sm text-gray-600" id="file-size"></p>
                                            </div>
                                        </div>
                                        <button type="button" 
                                                onclick="clearFileSelection()"
                                                class="text-red-600 hover:text-red-800 transition-colors">
                                            ❌
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 text-sm text-gray-600 space-y-1">
                                <p>• Supported formats: MP3, WAV, M4A, AAC</p>
                                <p>• Maximum file size: 10MB</p>
                                <p>• Maximum duration: {{ $maxAudioLength }} seconds (based on your subscription)</p>
                            </div>
                        </div>

                        <!-- Privacy Settings -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center space-x-3">
                                <input type="checkbox" 
                                       name="is_public" 
                                       id="is_public" 
                                       value="1"
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                       {{ old('is_public') ? 'checked' : '' }}>
                                <div>
                                    <label for="is_public" class="font-medium text-gray-900">
                                        🌍 Make this memory public
                                    </label>
                                    <p class="text-sm text-gray-600">
                                        Public memories can be accessed by anyone with the link and will generate a QR code for sharing.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Subscription Info -->
                        @if(Auth::user()->subscription)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="text-2xl">📋</div>
                                    <div>
                                        <h4 class="font-medium text-blue-900">Current Plan: {{ Auth::user()->subscription->plan_name }}</h4>
                                        <p class="text-sm text-blue-700">Maximum audio length: {{ $maxAudioLength }} seconds</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Voice Clone Section -->
                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 border border-purple-200 rounded-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-purple-600 text-lg">🎤</span>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-lg font-medium text-gray-900">Create with Voice Clone</h3>
                                    <p class="text-sm text-gray-600">Generate a new memory using one of your cloned voices</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <!-- Voice Clone Selection -->
                                <div>
                                    <label for="voice_clone_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Select Voice Clone
                                    </label>
                                    <select name="voice_clone_id" id="voice_clone_id" 
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                            onchange="loadVoiceClones()">
                                        <option value="">Choose a voice clone...</option>
                                    </select>
                                    <p class="mt-1 text-sm text-gray-500">Select a voice clone to generate new audio with that voice</p>
                                </div>

                                <!-- Text Input for Voice Clone -->
                                <div id="voice_clone_text_section" class="hidden">
                                    <label for="voice_clone_text" class="block text-sm font-medium text-gray-700 mb-2">
                                        Text to Generate <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="voice_clone_text" id="voice_clone_text" rows="4"
                                              class="block w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                              placeholder="Enter the text you want to generate with the selected voice..."></textarea>
                                    <p class="mt-1 text-sm text-gray-500">This text will be converted to speech using your selected voice clone</p>
                                </div>

                                <!-- Voice Clone Settings -->
                                <div id="voice_clone_settings" class="hidden space-y-3">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="voice_stability" class="block text-sm font-medium text-gray-700 mb-1">
                                                Voice Stability
                                            </label>
                                            <input type="range" name="voice_stability" id="voice_stability" 
                                                   min="0" max="1" step="0.1" value="0.5"
                                                   class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                                <span>Variable</span>
                                                <span>Stable</span>
                                            </div>
                                        </div>
                                        <div>
                                            <label for="voice_similarity" class="block text-sm font-medium text-gray-700 mb-1">
                                                Voice Similarity
                                            </label>
                                            <input type="range" name="voice_similarity" id="voice_similarity" 
                                                   min="0" max="1" step="0.1" value="0.75"
                                                   class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                                <span>Different</span>
                                                <span>Similar</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voice Clone Action Buttons -->
                                <div id="voice_clone_actions" class="hidden flex space-x-3">
                                    <button type="button" id="generate_audio_btn" 
                                            class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        🎵 Generate Audio
                                    </button>
                                    <button type="button" id="preview_voice_btn" 
                                            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        🔊 Preview Voice
                                    </button>
                                </div>

                                <!-- Generated Audio Preview -->
                                <div id="generated_audio_preview" class="hidden">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Generated Audio Preview</label>
                                    <audio controls class="w-full" id="generated_audio_player">
                                        Your browser does not support the audio element.
                                    </audio>
                                    <p class="mt-1 text-sm text-gray-500">Preview the generated audio before creating the memory</p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                            <a href="{{ route('memories.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Cancel
                            </a>
                            
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                🎨 Create Memory
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- How It Works -->
            <div class="mt-8 bg-gradient-to-r from-purple-50 to-pink-50 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">🪄 How It Works</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-3xl mb-2">📤</div>
                            <h4 class="font-medium text-gray-900 mb-1">1. Upload</h4>
                            <p class="text-sm text-gray-600">Choose your precious audio recording</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl mb-2">🎨</div>
                            <h4 class="font-medium text-gray-900 mb-1">2. Transform</h4>
                            <p class="text-sm text-gray-600">We'll create beautiful waveform art</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl mb-2">📱</div>
                            <h4 class="font-medium text-gray-900 mb-1">3. Share</h4>
                            <p class="text-sm text-gray-600">Get QR codes and links to share your memory</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for file handling -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('audio_file');
            const dropZone = document.getElementById('drop-zone');
            const fileInfo = document.getElementById('file-info');
            const fileName = document.getElementById('file-name');
            const fileSize = document.getElementById('file-size');

            // File input change handler
            fileInput.addEventListener('change', function(e) {
                handleFiles(e.target.files);
            });

            // Drag and drop handlers
            dropZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                dropZone.classList.add('border-indigo-400');
            });

            dropZone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                dropZone.classList.remove('border-indigo-400');
            });

            dropZone.addEventListener('drop', function(e) {
                e.preventDefault();
                dropZone.classList.remove('border-indigo-400');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    handleFiles(files);
                }
            });

            function handleFiles(files) {
                if (files.length === 0) return;
                
                const file = files[0];
                
                // Check file type
                const allowedTypes = ['audio/mpeg', 'audio/wav', 'audio/mp4', 'audio/aac'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please select a valid audio file (MP3, WAV, M4A, AAC)');
                    return;
                }

                // Display file info
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileInfo.classList.remove('hidden');
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            window.clearFileSelection = function() {
                fileInput.value = '';
                fileInfo.classList.add('hidden');
            };
        });
        
        // Voice Recording Functionality
        let mediaRecorder;
        let recordedChunks = [];
        let recordingTimer;
        let recordingStartTime;
        const maxRecordingTime = {{ $maxAudioLength }} * 1000; // Convert to milliseconds
        
        // Tab switching
        function switchTab(tab) {
            const recordTab = document.getElementById('record-tab');
            const uploadTab = document.getElementById('upload-tab');
            const recordSection = document.getElementById('record-section');
            const uploadSection = document.getElementById('upload-section');
            
            if (tab === 'record') {
                recordTab.classList.add('border-indigo-500', 'text-indigo-600');
                recordTab.classList.remove('border-transparent', 'text-gray-500');
                uploadTab.classList.remove('border-indigo-500', 'text-indigo-600');
                uploadTab.classList.add('border-transparent', 'text-gray-500');
                
                recordSection.style.display = 'block';
                uploadSection.style.display = 'none';
                
                // Remove required from file input when using recorder
                document.getElementById('audio_file').removeAttribute('required');
            } else {
                uploadTab.classList.add('border-indigo-500', 'text-indigo-600');
                uploadTab.classList.remove('border-transparent', 'text-gray-500');
                recordTab.classList.remove('border-indigo-500', 'text-indigo-600');
                recordTab.classList.add('border-transparent', 'text-gray-500');
                
                recordSection.style.display = 'none';
                uploadSection.style.display = 'block';
                
                // Add required back to file input
                document.getElementById('audio_file').setAttribute('required', 'required');
            }
        }
        
        // Start recording
        async function startRecording() {
            console.log('startRecording() called');
            try {
                console.log('Requesting microphone access...');
                const stream = await navigator.mediaDevices.getUserMedia({
                    audio: {
                        echoCancellation: true,
                        noiseSuppression: true,
                        autoGainControl: true
                    }
                });
                
                console.log('Microphone access granted');
                recordedChunks = [];
                
                // Choose the best supported MIME type for recording
                let options = {};
                if (MediaRecorder.isTypeSupported('audio/webm;codecs=opus')) {
                    options = { mimeType: 'audio/webm;codecs=opus' };
                    console.log('Using audio/webm;codecs=opus');
                } else if (MediaRecorder.isTypeSupported('audio/ogg;codecs=opus')) {
                    options = { mimeType: 'audio/ogg;codecs=opus' };
                    console.log('Using audio/ogg;codecs=opus');
                } else if (MediaRecorder.isTypeSupported('audio/mp4')) {
                    options = { mimeType: 'audio/mp4' };
                    console.log('Using audio/mp4');
                } else {
                    console.log('Using default MediaRecorder options');
                }
                
                mediaRecorder = new MediaRecorder(stream, options);
                console.log('MediaRecorder created with options:', options);
                
                mediaRecorder.ondataavailable = function(event) {
                    console.log('MediaRecorder ondataavailable:', event.data.size, 'bytes');
                    if (event.data.size > 0) {
                        recordedChunks.push(event.data);
                        console.log('Added chunk to recordedChunks, total chunks:', recordedChunks.length);
                    }
                };
                
                mediaRecorder.onstop = function() {
                    console.log('MediaRecorder onstop, recordedChunks.length:', recordedChunks.length);
                    
                    // Determine the proper MIME type based on what was actually recorded
                    let mimeType = 'audio/webm';
                    let extension = 'webm';
                    
                    if (MediaRecorder.isTypeSupported('audio/webm;codecs=opus')) {
                        mimeType = 'audio/webm';
                        extension = 'webm';
                    } else if (MediaRecorder.isTypeSupported('audio/ogg;codecs=opus')) {
                        mimeType = 'audio/ogg';
                        extension = 'ogg';
                    } else if (MediaRecorder.isTypeSupported('audio/mp4')) {
                        mimeType = 'audio/mp4';
                        extension = 'm4a';
                    }
                    
                    console.log('Creating blob with mimeType:', mimeType);
                    const blob = new Blob(recordedChunks, { type: mimeType });
                    console.log('Created blob, size:', blob.size, 'bytes');
                    const url = URL.createObjectURL(blob);
                    
                    const audioPreview = document.getElementById('audio-preview');
                    audioPreview.src = url;
                    
                    // Automatically prepare the recording for submission
                    const file = new File([blob], `recorded-audio.${extension}`, { type: mimeType });
                    
                    // Store recorded audio globally for form submission
                    window.recordedAudioBlob = blob;
                    window.recordedAudioFile = file;
                    
                    console.log('Auto-prepared recorded audio:', {
                        fileName: file.name,
                        fileSize: file.size,
                        fileType: file.type,
                        blobSize: blob.size
                    });
                    
                    // Try to attach to file input (for better compatibility)
                    const fileInput = document.getElementById('audio_file');
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        fileInput.files = dt.files;
                        console.log('Successfully attached recorded file to input');
                    } catch (error) {
                        console.warn('DataTransfer not supported, using fallback method:', error);
                        fileInput.recordedFile = file;
                    }
                    
                    // Update UI to show recording is ready
                    document.getElementById('recorded-audio').style.display = 'block';
                    document.getElementById('recording-ready').style.display = 'block';
                    document.getElementById('file-name').textContent = `recorded-audio.${extension}`;
                    document.getElementById('file-size').textContent = formatFileSize(file.size);
                    document.getElementById('file-info').classList.remove('hidden');
                    
                    // Update status
                    document.getElementById('record-status').textContent = 'Recording ready to upload!';
                    
                    // Stop all tracks to release the microphone
                    stream.getTracks().forEach(track => track.stop());
                };
                
                mediaRecorder.start();
                recordingStartTime = Date.now();
                
                // Update UI
                document.getElementById('start-record-btn').style.display = 'none';
                document.getElementById('stop-record-btn').style.display = 'inline-flex';
                document.getElementById('record-icon').textContent = '🔴';
                document.getElementById('record-status').textContent = 'Recording...';
                
                // Start timer
                recordingTimer = setInterval(updateRecordingTimer, 100);
                
                // Auto-stop after max time
                setTimeout(() => {
                    if (mediaRecorder && mediaRecorder.state === 'recording') {
                        stopRecording();
                    }
                }, maxRecordingTime);
                
            } catch (error) {
                console.error('Error accessing microphone:', error);
                alert('Unable to access microphone. Please check your browser permissions and try again.');
            }
        }
        
        // Stop recording
        function stopRecording() {
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                mediaRecorder.stop();
            }
            
            clearInterval(recordingTimer);
            
            // Update UI
            document.getElementById('start-record-btn').style.display = 'inline-flex';
            document.getElementById('stop-record-btn').style.display = 'none';
            document.getElementById('record-icon').textContent = '🎤';
            document.getElementById('record-status').textContent = 'Recording complete';
            
            const duration = (Date.now() - recordingStartTime) / 1000;
            document.getElementById('record-timer').textContent = `Recorded ${duration.toFixed(1)} seconds`;
        }
        
        // Update recording timer
        function updateRecordingTimer() {
            const elapsed = (Date.now() - recordingStartTime) / 1000;
            const remaining = (maxRecordingTime / 1000) - elapsed;
            
            if (remaining > 0) {
                document.getElementById('record-timer').textContent = `Recording... ${elapsed.toFixed(1)}s / {{ $maxAudioLength }}s`;
            } else {
                document.getElementById('record-timer').textContent = 'Maximum time reached';
            }
        }
        
        // Re-record
        function reRecord() {
            document.getElementById('recorded-audio').style.display = 'none';
            document.getElementById('recording-ready').style.display = 'none';
            document.getElementById('record-status').textContent = 'Ready to record';
            document.getElementById('record-timer').textContent = 'Maximum {{ $maxAudioLength }} seconds';
            document.getElementById('record-icon').textContent = '🎤';
            document.getElementById('file-info').classList.add('hidden');
            
            // Clear any existing recording and prepared files
            recordedChunks = [];
            window.recordedAudioBlob = null;
            window.recordedAudioFile = null;
            
            // Clear file input
            const fileInput = document.getElementById('audio_file');
            fileInput.value = '';
            if (fileInput.recordedFile) {
                fileInput.recordedFile = null;
            }
            
            console.log('Recording state cleared for re-recording');
        }
        
        // Note: useRecording function removed - recording is now automatically prepared when recording stops
        
        // Helper function for file size formatting (if not already defined)
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Form validation and submission handling
        function validateForm(event) {
            const fileInput = document.getElementById('audio_file');
            const titleInput = document.getElementById('title');
            
            // Check title
            if (!titleInput.value.trim()) {
                alert('Please enter a title for your memory.');
                titleInput.focus();
                return false;
            }
            
            // Check if file is attached or recorded
            const hasFileInput = fileInput && fileInput.files && fileInput.files.length > 0;
            const hasRecordedFile = window.recordedAudioFile;
            const hasRecordedFileInInput = fileInput && fileInput.recordedFile;
            
            if (!hasFileInput && !hasRecordedFile && !hasRecordedFileInInput) {
                alert('Please either record audio or upload an audio file before creating your memory.');
                return false;
            }
            
            // If we have a recorded file but it's not in the file input, handle it specially
            if ((hasRecordedFile || hasRecordedFileInInput) && !hasFileInput) {
                event.preventDefault();
                submitFormWithRecordedAudio();
                return false;
            }
            
            // Log the file being submitted for debugging
            const file = hasFileInput ? fileInput.files[0] : (hasRecordedFile || hasRecordedFileInInput);
            if (file) {
                console.log('Form validation passed. Submitting file:', {
                    name: file.name,
                    size: file.size,
                    type: file.type,
                    source: hasFileInput ? 'file input' : 'recorded',
                    inputFiles: fileInput ? fileInput.files.length : 0
                });
            }
            
            return true;
        }
        
        // Handle form submission with recorded audio
        async function submitFormWithRecordedAudio() {
            const form = document.getElementById('memory-form');
            const formData = new FormData();
            
            // Get form fields
            const titleInput = document.getElementById('title');
            const isPublicInput = document.getElementById('is_public');
            const csrfToken = document.querySelector('input[name="_token"]');
            
            // Add form data
            formData.append('_token', csrfToken.value);
            formData.append('title', titleInput.value);
            if (isPublicInput && isPublicInput.checked) {
                formData.append('is_public', '1');
            }
            
            // Add recorded audio file
            const audioFile = window.recordedAudioFile || document.getElementById('audio_file').recordedFile;
            if (audioFile) {
                console.log('Submitting recorded audio file:', {
                    name: audioFile.name,
                    type: audioFile.type,
                    size: audioFile.size
                });
                
                formData.append('audio_file', audioFile, audioFile.name || 'recorded-audio.webm');
                
                // Generate and add waveform image
                try {
                    const waveformColor = document.getElementById('waveform_color').value;
                    const backgroundColor = document.getElementById('background_color').value;
                    const textColor = document.getElementById('text_color').value;
                    const fontFamily = document.getElementById('font_family').value;
                    const fontWeight = document.getElementById('font_weight').value;
                    const waveformBlob = await generateWaveformFromAudio(audioFile, titleInput.value, waveformColor, backgroundColor, textColor, fontFamily, fontWeight);
                    if (waveformBlob) {
                        formData.append('waveform_image', waveformBlob, 'waveform.png');
                    }
                } catch (error) {
                    console.warn('Waveform generation failed:', error);
                    // Continue without waveform - will use placeholder
                }
            }
            
            // Add colors and font settings to form data
            const waveformColor = document.getElementById('waveform_color').value;
            const backgroundColor = document.getElementById('background_color').value;
            const textColor = document.getElementById('text_color').value;
            const fontFamily = document.getElementById('font_family').value;
            const fontWeight = document.getElementById('font_weight').value;
            formData.append('waveform_color', waveformColor);
            formData.append('background_color', backgroundColor);
            formData.append('text_color', textColor);
            formData.append('font_family', fontFamily);
            formData.append('font_weight', fontWeight);
            
            // Disable submit button and show loading state
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.disabled = true;
            submitButton.textContent = '🎨 Creating Memory...';
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData
                });
                
                if (response.ok) {
                    // If successful, redirect to memories index
                    window.location.href = '{{ route("memories.index") }}';
                } else {
                    // Handle error response
                    const errorText = await response.text();
                    console.error('Form submission failed:', errorText);
                    alert('Failed to create memory. Please try again.');
                }
            } catch (error) {
                console.error('Form submission error:', error);
                alert('An error occurred while creating your memory. Please try again.');
            } finally {
                // Re-enable submit button
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            }
        }
        
        // Client-side waveform generation functions (based on original MemoWindow implementation)
        
        /**
         * Generate waveform image from audio file with embedded QR code
         */
        async function generateWaveformFromAudio(audioFile, title = 'Untitled Memory', waveformColor = '#3B82F6', backgroundColor = '#FFFFFF', textColor = '#1A1A1A', fontFamily = 'system-ui', fontWeight = 'bold') {
            try {
                console.log('Starting waveform generation for:', audioFile.name);
                
                // Create audio context and decode audio data
                const arrayBuffer = await audioFile.arrayBuffer();
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const audioBuffer = await audioContext.decodeAudioData(arrayBuffer);
                
                // Generate waveform peaks
                const peaks = computePeaksFromBuffer(audioBuffer, 800); // 800 points for good resolution
                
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
                
                // Background with selected color
                ctx.fillStyle = backgroundColor;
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
                ctx.fillStyle = textColor;
                const fontSize = Math.floor(W * 0.04);
                ctx.font = `${fontWeight} ${fontSize}px ${fontFamily}, -apple-system, sans-serif`;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                
                // Word wrap title
                const maxTitleWidth = W - (padding * 2);
                const lines = wrapText(ctx, title, maxTitleWidth);
                const lineHeight = fontSize * 1.2;
                const titleStartY = titleHeight / 2 - ((lines.length - 1) * lineHeight / 2);
                
                lines.forEach((line, index) => {
                    ctx.fillText(line, W / 2, titleStartY + (index * lineHeight));
                });
                
                // Draw waveform
                ctx.fillStyle = waveformColor; // Use selected waveform color
                const waveformPad = waveformArea.height * 0.1;
                
                function yMap(v) {
                    return waveformArea.y + waveformArea.height - waveformPad - (v + 1) / 2 * (waveformArea.height - 2 * waveformPad);
                }
                
                const barWidth = Math.max(1, Math.floor(waveformArea.width / peaks.min.length * 0.8));
                
                for (let x = 0; x < waveformArea.width; x += barWidth + 1) {
                    const peakIndex = Math.floor(x * peaks.min.length / waveformArea.width);
                    const y1 = yMap(peaks.max[peakIndex] || 0);
                    const y2 = yMap(peaks.min[peakIndex] || 0);
                    const height = Math.max(2, y2 - y1);
                    
                    ctx.fillRect(waveformArea.x + x, y1, barWidth, height);
                }
                
                // Add QR code placeholder (will be replaced server-side with actual QR)
                const qrX = padding;
                const qrY = H - qrSize - padding;
                
                ctx.fillStyle = '#f3f4f6';
                ctx.fillRect(qrX, qrY, qrSize, qrSize);
                ctx.strokeStyle = '#d1d5db';
                ctx.lineWidth = 2;
                ctx.strokeRect(qrX, qrY, qrSize, qrSize);
                
                // QR placeholder text
                ctx.fillStyle = '#6b7280';
                ctx.font = '14px system-ui';
                ctx.textAlign = 'center';
                ctx.fillText('QR Code', qrX + qrSize/2, qrY + qrSize/2 - 8);
                ctx.fillText('(Will be embedded)', qrX + qrSize/2, qrY + qrSize/2 + 8);
                
                // Add MemoWindow branding
                ctx.fillStyle = '#9ca3af';
                ctx.font = '16px system-ui';
                ctx.textAlign = 'right';
                ctx.textBaseline = 'bottom';
                ctx.fillText('MemoWindow', W - padding, H - padding/2);
                
                // Convert canvas to blob
                return new Promise((resolve) => {
                    canvas.toBlob(resolve, 'image/png', 1.0);
                });
                
            } catch (error) {
                console.error('Waveform generation error:', error);
                throw error;
            }
        }
        
        /**
         * Compute audio peaks from buffer (based on original implementation)
         */
        function computePeaksFromBuffer(audioBuffer, width) {
            const channels = audioBuffer.numberOfChannels;
            let audioData;
            
            if (channels === 1) {
                audioData = audioBuffer.getChannelData(0);
            } else {
                // Mix multiple channels to mono
                const length = audioBuffer.length;
                audioData = new Float32Array(length);
                for (let i = 0; i < length; i++) {
                    let sum = 0;
                    for (let ch = 0; ch < channels; ch++) {
                        sum += audioBuffer.getChannelData(ch)[i];
                    }
                    audioData[i] = sum / channels;
                }
            }
            
            const hop = Math.max(1, Math.floor(audioBuffer.length / width));
            const min = new Float32Array(width);
            const max = new Float32Array(width);
            
            for (let x = 0; x < width; x++) {
                const start = x * hop;
                const end = Math.min((x + 1) * hop, audioBuffer.length);
                let minVal = 1.0;
                let maxVal = -1.0;
                
                for (let i = start; i < end; i++) {
                    const val = audioData[i];
                    if (val < minVal) minVal = val;
                    if (val > maxVal) maxVal = val;
                }
                
                min[x] = minVal;
                max[x] = maxVal;
            }
            
            return { min, max };
        }
        
        /**
         * Word wrap text helper function
         */
        function wrapText(ctx, text, maxWidth) {
            const words = text.split(' ');
            const lines = [];
            let currentLine = words[0];
            
            for (let i = 1; i < words.length; i++) {
                const word = words[i];
                const width = ctx.measureText(currentLine + ' ' + word).width;
                if (width < maxWidth) {
                    currentLine += ' ' + word;
                } else {
                    lines.push(currentLine);
                    currentLine = word;
                }
            }
            lines.push(currentLine);
            
            return lines;
        }
        
        
        // Note: Waveform generation now happens at form submission time to ensure we have the final title
        
        // Updated form validation to always generate waveform before submission
        function validateForm(event) {
            console.log('validateForm called');
            
            const fileInput = document.getElementById('audio_file');
            const titleInput = document.getElementById('title');
            
            // Check title
            if (!titleInput.value.trim()) {
                alert('Please enter a title for your memory.');
                titleInput.focus();
                return false;
            }
            
            // Check if file is attached or recorded
            const hasFileInput = fileInput && fileInput.files && fileInput.files.length > 0;
            const hasRecordedFile = window.recordedAudioFile;
            const hasRecordedFileInInput = fileInput && fileInput.recordedFile;
            
            console.log('Form validation checks:', {
                hasFileInput: hasFileInput,
                fileInputFilesLength: fileInput ? fileInput.files.length : 'no fileInput',
                hasRecordedFile: !!hasRecordedFile,
                recordedFileType: hasRecordedFile ? hasRecordedFile.type : 'none',
                hasRecordedFileInInput: !!hasRecordedFileInInput,
                windowRecordedAudioFile: !!window.recordedAudioFile,
                windowRecordedAudioBlob: !!window.recordedAudioBlob
            });
            
            if (!hasFileInput && !hasRecordedFile && !hasRecordedFileInInput) {
                console.error('No audio found in any location');
                alert('Please either record audio or upload an audio file before creating your memory.');
                return false;
            }
            
            // Always prevent default and handle submission with waveform generation
            event.preventDefault();
            
            if ((hasRecordedFile || hasRecordedFileInInput) && !hasFileInput) {
                submitFormWithRecordedAudio();
            } else if (hasFileInput) {
                submitFormWithUploadedFile();
            }
            
            return false; // Always prevent default form submission
        }
        
        // Handle form submission with uploaded file and waveform
        async function submitFormWithUploadedFile() {
            const form = document.getElementById('memory-form');
            const formData = new FormData(form);
            
            // Generate waveform from uploaded file
            const fileInput = document.getElementById('audio_file');
            const titleInput = document.getElementById('title');
            
            if (fileInput.files.length > 0) {
                try {
                    console.log('Generating waveform for uploaded file:', fileInput.files[0].name);
                    const waveformColor = document.getElementById('waveform_color').value;
                    const backgroundColor = document.getElementById('background_color').value;
                    const textColor = document.getElementById('text_color').value;
                    const fontFamily = document.getElementById('font_family').value;
                    const fontWeight = document.getElementById('font_weight').value;
                    const waveformBlob = await generateWaveformFromAudio(fileInput.files[0], titleInput.value, waveformColor, backgroundColor, textColor, fontFamily, fontWeight);
                    if (waveformBlob) {
                        formData.append('waveform_image', waveformBlob, 'waveform.png');
                        console.log('Waveform generated and added to form data');
                    }
                } catch (error) {
                    console.warn('Waveform generation failed for uploaded file:', error);
                    // Continue without waveform - will use placeholder
                }
            }
            
            // Add colors and font settings to form data
            const waveformColor = document.getElementById('waveform_color').value;
            const backgroundColor = document.getElementById('background_color').value;
            const textColor = document.getElementById('text_color').value;
            const fontFamily = document.getElementById('font_family').value;
            const fontWeight = document.getElementById('font_weight').value;
            formData.append('waveform_color', waveformColor);
            formData.append('background_color', backgroundColor);
            formData.append('text_color', textColor);
            formData.append('font_family', fontFamily);
            formData.append('font_weight', fontWeight);
            
            // Disable submit button and show loading state
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.disabled = true;
            submitButton.textContent = '🎨 Creating Memory...';
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData
                });
                
                if (response.ok) {
                    // If successful, redirect to memories index
                    window.location.href = '{{ route("memories.index") }}';
                } else {
                    // Handle error response
                    const errorText = await response.text();
                    console.error('Form submission failed:', errorText);
                    alert('Failed to create memory. Please try again.');
                }
            } catch (error) {
                console.error('Form submission error:', error);
                alert('An error occurred while creating your memory. Please try again.');
            } finally {
                // Re-enable submit button
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            }
        }

        // Options Toggle Functionality
        function toggleOptions() {
            const content = document.getElementById('options-content');
            const arrow = document.getElementById('options-arrow');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
            }
        }

        // Color Picker Functionality
        function updateWaveformColorPreview() {
            const colorInput = document.getElementById('waveform_color');
            const hexInput = document.getElementById('waveform_color_hex');
            const preview = document.getElementById('waveform_color_preview');
            
            const selectedColor = colorInput.value;
            hexInput.value = selectedColor;
            preview.style.backgroundColor = selectedColor;
        }

        function updateWaveformColorFromHex() {
            const hexInput = document.getElementById('waveform_color_hex');
            const colorInput = document.getElementById('waveform_color');
            const preview = document.getElementById('waveform_color_preview');
            
            let hexValue = hexInput.value;
            
            // Ensure hex value starts with #
            if (!hexValue.startsWith('#')) {
                hexValue = '#' + hexValue;
            }
            
            // Validate hex color
            if (/^#[0-9A-F]{6}$/i.test(hexValue)) {
                colorInput.value = hexValue;
                preview.style.backgroundColor = hexValue;
            } else {
                // Reset to default if invalid
                hexInput.value = '#3B82F6';
                colorInput.value = '#3B82F6';
                preview.style.backgroundColor = '#3B82F6';
            }
        }

        function updateBackgroundColorPreview() {
            const colorInput = document.getElementById('background_color');
            const hexInput = document.getElementById('background_color_hex');
            const preview = document.getElementById('background_color_preview');
            
            const selectedColor = colorInput.value;
            hexInput.value = selectedColor;
            preview.style.backgroundColor = selectedColor;
        }

        function updateBackgroundColorFromHex() {
            const hexInput = document.getElementById('background_color_hex');
            const colorInput = document.getElementById('background_color');
            const preview = document.getElementById('background_color_preview');
            
            let hexValue = hexInput.value;
            
            // Ensure hex value starts with #
            if (!hexValue.startsWith('#')) {
                hexValue = '#' + hexValue;
            }
            
            // Validate hex color
            if (/^#[0-9A-F]{6}$/i.test(hexValue)) {
                colorInput.value = hexValue;
                preview.style.backgroundColor = hexValue;
            } else {
                // Reset to default if invalid
                hexInput.value = '#FFFFFF';
                colorInput.value = '#FFFFFF';
                preview.style.backgroundColor = '#FFFFFF';
            }
        }

        function updateTextColorPreview() {
            const colorInput = document.getElementById('text_color');
            const hexInput = document.getElementById('text_color_hex');
            const preview = document.getElementById('text_color_preview');
            
            const selectedColor = colorInput.value;
            hexInput.value = selectedColor;
            preview.style.backgroundColor = selectedColor;
        }

        function updateTextColorFromHex() {
            const hexInput = document.getElementById('text_color_hex');
            const colorInput = document.getElementById('text_color');
            const preview = document.getElementById('text_color_preview');
            
            let hexValue = hexInput.value;
            
            // Ensure hex value starts with #
            if (!hexValue.startsWith('#')) {
                hexValue = '#' + hexValue;
            }
            
            // Validate hex color
            if (/^#[0-9A-F]{6}$/i.test(hexValue)) {
                colorInput.value = hexValue;
                preview.style.backgroundColor = hexValue;
            } else {
                // Reset to default if invalid
                hexInput.value = '#1A1A1A';
                colorInput.value = '#1A1A1A';
                preview.style.backgroundColor = '#1A1A1A';
            }
        }

        // Voice Clone Functionality
        let userVoiceClones = [];
        let generatedAudioBlob = null;

        // Helper function to safely parse JSON responses
        async function safeJsonParse(response) {
            try {
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    const text = await response.text();
                    if (text.trim().startsWith('<!DOCTYPE') || text.trim().startsWith('<html')) {
                        console.log('Received HTML response instead of JSON');
                        return null;
                    }
                    return JSON.parse(text);
                } else {
                    console.log('Response is not JSON content type');
                    return null;
                }
            } catch (error) {
                console.log('Failed to parse JSON:', error);
                return null;
            }
        }

        // Load user's voice clones when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Try to load voice clones - the function will handle authentication errors gracefully
            loadUserVoiceClones();
        });

        // Load user's voice clones
        async function loadUserVoiceClones() {
            try {
                const response = await fetch('/api/voice-clones', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                // Check if response is HTML (redirect to login)
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('text/html')) {
                    console.log('Received HTML response - user not authenticated, skipping voice clone loading');
                    return;
                }

                // Check if response is a redirect (302)
                if (response.status === 302 || response.redirected) {
                    console.log('Received redirect response - user not authenticated, skipping voice clone loading');
                    return;
                }

                if (response.ok) {
                    const data = await safeJsonParse(response);
                    if (data) {
                        userVoiceClones = data.data || [];
                        populateVoiceCloneSelect();
                    } else {
                        console.log('Could not parse response - user may not be authenticated');
                    }
                } else if (response.status === 401) {
                    console.log('User not authenticated, skipping voice clone loading');
                    // User is not authenticated, this is normal for non-logged-in users
                } else {
                    console.warn('Failed to load voice clones:', response.status);
                }
            } catch (error) {
                console.error('Error loading voice clones:', error);
                // Check if it's a JSON parse error (HTML response)
                if (error.message.includes('Unexpected token')) {
                    console.log('Received HTML response instead of JSON - user may not be authenticated');
                }
            }
        }

        // Populate voice clone select dropdown
        function populateVoiceCloneSelect() {
            const select = document.getElementById('voice_clone_id');
            select.innerHTML = '<option value="">Choose a voice clone...</option>';
            
            if (userVoiceClones.length === 0) {
                select.innerHTML = '<option value="">No voice clones available</option>';
                return;
            }

            userVoiceClones.forEach(clone => {
                const option = document.createElement('option');
                option.value = clone.id;
                option.textContent = clone.voice_name + (clone.status === 'completed' ? ' ✅' : ' ⏳');
                option.disabled = clone.status !== 'completed';
                select.appendChild(option);
            });
        }

        // Handle voice clone selection
        function loadVoiceClones() {
            const select = document.getElementById('voice_clone_id');
            const textSection = document.getElementById('voice_clone_text_section');
            const settingsSection = document.getElementById('voice_clone_settings');
            const actionsSection = document.getElementById('voice_clone_actions');

            if (select.value) {
                textSection.classList.remove('hidden');
                settingsSection.classList.remove('hidden');
                actionsSection.classList.remove('hidden');
            } else {
                textSection.classList.add('hidden');
                settingsSection.classList.add('hidden');
                actionsSection.classList.add('hidden');
            }
        }

        // Generate audio with voice clone
        document.getElementById('generate_audio_btn').addEventListener('click', async function() {
            const voiceCloneId = document.getElementById('voice_clone_id').value;
            const text = document.getElementById('voice_clone_text').value.trim();
            const stability = document.getElementById('voice_stability').value;
            const similarity = document.getElementById('voice_similarity').value;

            if (!voiceCloneId || !text) {
                alert('Please select a voice clone and enter text to generate.');
                return;
            }

            const button = this;
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = '🎵 Generating...';

            try {
                const response = await fetch('/api/voice-clones/generate-speech', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        voice_clone_id: voiceCloneId,
                        text: text,
                        voice_settings: {
                            stability: parseFloat(stability),
                            similarity_boost: parseFloat(similarity)
                        }
                    })
                });

                if (response.ok) {
                    const result = await safeJsonParse(response);
                    if (result && result.success) {
                        // Convert base64 audio to blob
                        const audioData = atob(result.audio_data);
                        const audioArray = new Uint8Array(audioData.length);
                        for (let i = 0; i < audioData.length; i++) {
                            audioArray[i] = audioData.charCodeAt(i);
                        }
                        
                        generatedAudioBlob = new Blob([audioArray], { type: result.content_type || 'audio/mpeg' });
                        
                        // Show audio preview
                        const previewSection = document.getElementById('generated_audio_preview');
                        const audioPlayer = document.getElementById('generated_audio_player');
                        
                        const audioUrl = URL.createObjectURL(generatedAudioBlob);
                        audioPlayer.src = audioUrl;
                        previewSection.classList.remove('hidden');
                        
                        // Update form to use generated audio
                        updateFormWithGeneratedAudio();
                        
                    } else {
                        alert('Failed to generate audio: ' + (result.message || 'Unknown error'));
                    }
                } else {
                    const errorData = await safeJsonParse(response);
                    alert('Error generating audio: ' + (errorData ? errorData.message : 'Unknown error'));
                }
            } catch (error) {
                console.error('Error generating audio:', error);
                alert('An error occurred while generating audio. Please try again.');
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });

        // Preview voice clone
        document.getElementById('preview_voice_btn').addEventListener('click', async function() {
            const voiceCloneId = document.getElementById('voice_clone_id').value;
            const text = document.getElementById('voice_clone_text').value.trim() || 'Hello, this is a preview of my voice clone.';

            if (!voiceCloneId) {
                alert('Please select a voice clone first.');
                return;
            }

            const button = this;
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = '🔊 Previewing...';

            try {
                const response = await fetch('/api/voice-clones/generate-speech', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        voice_clone_id: voiceCloneId,
                        text: text,
                        voice_settings: {
                            stability: 0.5,
                            similarity_boost: 0.75
                        }
                    })
                });

                if (response.ok) {
                    const result = await safeJsonParse(response);
                    if (result && result.success) {
                        // Convert base64 audio to blob and play
                        const audioData = atob(result.audio_data);
                        const audioArray = new Uint8Array(audioData.length);
                        for (let i = 0; i < audioData.length; i++) {
                            audioArray[i] = audioData.charCodeAt(i);
                        }
                        
                        const audioBlob = new Blob([audioArray], { type: result.content_type || 'audio/mpeg' });
                        const audioUrl = URL.createObjectURL(audioBlob);
                        
                        const audio = new Audio(audioUrl);
                        audio.play();
                        
                    } else {
                        alert('Failed to generate preview: ' + (result.message || 'Unknown error'));
                    }
                } else {
                    const errorData = await safeJsonParse(response);
                    alert('Error generating preview: ' + (errorData.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error generating preview:', error);
                alert('An error occurred while generating preview. Please try again.');
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });

        // Update form with generated audio
        function updateFormWithGeneratedAudio() {
            if (generatedAudioBlob) {
                // Create a file input and add the generated audio
                const fileInput = document.getElementById('audio_file');
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(new File([generatedAudioBlob], 'generated_audio.mp3', { type: 'audio/mpeg' }));
                fileInput.files = dataTransfer.files;
                
                // Update the file input display
                const fileInfo = document.getElementById('file_info');
                if (fileInfo) {
                    fileInfo.textContent = 'Generated audio ready for upload';
                    fileInfo.className = 'text-green-600 text-sm mt-1';
                }
                
                console.log('Form updated with generated audio');
            }
        }
        
    </script>
</x-app-layout>
