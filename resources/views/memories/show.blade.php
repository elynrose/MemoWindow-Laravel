<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🎵 {{ $memory->title }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('memories.edit', $memory->unique_id) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    ✏️ Edit
                </a>
                <a href="{{ route('memories.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    ← Back to Memories
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Waveform Display -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">🌊 Waveform Art</h3>
                            <div class="aspect-w-16 aspect-h-9 bg-gradient-to-r from-purple-100 to-pink-100 rounded-lg overflow-hidden">
                                <img src="{{ $memory->image_url }}" 
                                     alt="Waveform for {{ $memory->title }}"
                                     class="w-full h-full object-cover">
                            </div>
                            
                            <!-- Waveform Actions -->
                            <div class="mt-4 flex flex-wrap gap-2">
                                <button onclick="downloadImage('{{ $memory->image_url }}', '{{ Str::slug($memory->title) }}_waveform.png')"
                                        class="inline-flex items-center px-3 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    📥 Download Waveform
                                </button>
                                
                                @if($memory->is_public)
                                    <button onclick="copyToClipboard('{{ route('memories.play', $memory->unique_id) }}')"
                                            class="inline-flex items-center px-3 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        🔗 Copy Share Link
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Audio Player -->
                    @if($memory->audio_url)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">🎧 Audio Playback</h3>
                                
                                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg p-6">
                                    <audio controls class="w-full mb-4" preload="metadata">
                                        <source src="{{ $memory->audio_url }}" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                    
                                    <div class="flex justify-between items-center text-sm text-gray-600">
                                        <span>Original: {{ $memory->original_name ?: 'Unknown' }}</span>
                                        <span>Duration: {{ $memory->formatted_duration ?: 'Unknown' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Memory Details -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">📋 Memory Details</h3>
                            
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Title</dt>
                                    <dd class="text-sm text-gray-900">{{ $memory->title }}</dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                                    <dd class="text-sm text-gray-900">{{ $memory->created_at->format('M j, Y \a\t g:i A') }}</dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                                    <dd class="text-sm text-gray-900">{{ $memory->formatted_duration ?: 'Unknown' }}</dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Play Count</dt>
                                    <dd class="text-sm text-gray-900">{{ $memory->play_count }} {{ Str::plural('time', $memory->play_count) }}</dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Privacy</dt>
                                    <dd class="text-sm">
                                        @if($memory->is_public)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                🌍 Public
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                🔒 Private
                                            </span>
                                        @endif
                                    </dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Unique ID</dt>
                                    <dd class="text-sm text-gray-900 font-mono">{{ $memory->unique_id }}</dd>
                                </div>
                                
                                @if($memory->metadata && $memory->metadata->count() > 0)
                                    <div class="md:col-span-2">
                                        <dt class="text-sm font-medium text-gray-500 mb-2">File Information</dt>
                                        <dd class="text-sm text-gray-900">
                                            <div class="bg-gray-50 rounded-lg p-3 space-y-1">
                                                @if($memory->metadata['file_size'] ?? null)
                                                    <div>Size: {{ number_format($memory->metadata['file_size'] / 1024, 1) }} KB</div>
                                                @endif
                                                @if($memory->metadata['format'] ?? null)
                                                    <div>Format: {{ strtoupper($memory->metadata['format']) }}</div>
                                                @endif
                                                @if($memory->metadata['mime_type'] ?? null)
                                                    <div>Type: {{ $memory->metadata['mime_type'] }}</div>
                                                @endif
                                            </div>
                                        </dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    
                    <!-- QR Code -->
                    @if($memory->is_public && $memory->qr_url)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-center">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">📱 QR Code</h3>
                                
                                <div class="inline-block bg-white p-4 rounded-lg border-2 border-gray-200">
                                    <img src="{{ $memory->qr_url }}" 
                                         alt="QR Code for {{ $memory->title }}"
                                         class="w-32 h-32 mx-auto">
                                </div>
                                
                                <p class="text-sm text-gray-600 mt-3 mb-4">
                                    Scan to share this memory
                                </p>
                                
                                <button onclick="downloadImage('{{ $memory->qr_url }}', '{{ Str::slug($memory->title) }}_qr.png')"
                                        class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    📥 Download QR
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Sharing -->
                    @if($memory->is_public)
                        <div class="bg-gradient-to-br from-green-50 to-blue-50 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">🔗 Share This Memory</h3>
                                
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Public Link</label>
                                        <div class="flex">
                                            <input type="text" 
                                                   value="{{ route('memories.play', $memory->unique_id) }}" 
                                                   class="flex-1 border-gray-300 rounded-l-md text-sm"
                                                   readonly
                                                   id="share-link">
                                            <button onclick="copyToClipboard('{{ route('memories.play', $memory->unique_id) }}')"
                                                    class="px-3 py-2 bg-gray-600 border border-l-0 border-gray-600 rounded-r-md text-white hover:bg-gray-700 focus:bg-gray-700 transition-colors">
                                                📋
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <a href="{{ route('memories.play', $memory->unique_id) }}" 
                                       target="_blank"
                                       class="block w-full text-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        🚀 Open Public Page
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-center">
                                <div class="text-4xl mb-3">🔒</div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Private Memory</h3>
                                <p class="text-sm text-gray-600 mb-4">
                                    This memory is private and can only be accessed by you.
                                </p>
                                <a href="{{ route('memories.edit', $memory->unique_id) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Make Public
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">⚙️ Actions</h3>
                            
                            <div class="space-y-3">
                                <a href="{{ route('memories.edit', $memory->unique_id) }}" 
                                   class="block w-full text-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    ✏️ Edit Memory
                                </a>
                                
                                <form action="{{ route('memories.destroy', $memory->unique_id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this memory? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="block w-full px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        🗑️ Delete Memory
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg transform translate-y-full transition-transform duration-300">
        <span id="toast-message"></span>
    </div>

    <!-- JavaScript -->
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                showToast('Link copied to clipboard!');
            }, function(err) {
                showToast('Failed to copy link');
                console.error('Could not copy text: ', err);
            });
        }

        function downloadImage(url, filename) {
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            showToast('Download started!');
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            toastMessage.textContent = message;
            toast.classList.remove('translate-y-full');
            
            setTimeout(() => {
                toast.classList.add('translate-y-full');
            }, 3000);
        }
    </script>
</x-app-layout>
