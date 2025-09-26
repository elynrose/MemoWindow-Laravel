<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ✏️ {{ __('Edit Memory') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('memories.show', $memory->unique_id) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    ← Back to Memory
                </a>
                <a href="{{ route('memories.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    📂 All Memories
                </a>
            </div>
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Edit Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6">Memory Details</h3>
                            
                            <form action="{{ route('memories.update', $memory->unique_id) }}" method="POST" class="space-y-6">
                                @csrf
                                @method('PATCH')

                                <!-- Title Field -->
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                        Memory Title <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           name="title" 
                                           id="title" 
                                           value="{{ old('title', $memory->title) }}"
                                           class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                           placeholder="e.g., Mom's Laughter, Dad's Bedtime Story"
                                           required>
                                    <p class="mt-1 text-sm text-gray-500">Give your memory a meaningful name that captures the moment.</p>
                                </div>

                                <!-- Privacy Settings -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="flex items-start space-x-3">
                                        <input type="checkbox" 
                                               name="is_public" 
                                               id="is_public" 
                                               value="1"
                                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mt-1"
                                               {{ old('is_public', $memory->is_public) ? 'checked' : '' }}>
                                        <div class="flex-1">
                                            <label for="is_public" class="font-medium text-gray-900 block">
                                                🌍 Make this memory public
                                            </label>
                                            <p class="text-sm text-gray-600 mt-1">
                                                Public memories can be accessed by anyone with the link and will generate a QR code for sharing.
                                            </p>
                                            
                                            @if($memory->is_public)
                                                <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-md">
                                                    <p class="text-sm text-green-700">
                                                        <strong>✅ Currently Public:</strong> This memory is accessible via QR code and public link.
                                                    </p>
                                                    <p class="text-sm text-green-600 mt-1">
                                                        Public link: <a href="{{ route('memories.play', $memory->unique_id) }}" target="_blank" class="underline">{{ route('memories.play', $memory->unique_id) }}</a>
                                                    </p>
                                                </div>
                                            @else
                                                <div class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded-md">
                                                    <p class="text-sm text-gray-700">
                                                        <strong>🔒 Currently Private:</strong> Only you can access this memory.
                                                    </p>
                                                    <p class="text-sm text-gray-600 mt-1">
                                                        Check the box above to make it public and enable sharing.
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Current File Info -->
                                <div class="bg-blue-50 rounded-lg p-4">
                                    <h4 class="font-medium text-blue-900 mb-3">📋 Current File Information</h4>
                                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                                        <div>
                                            <dt class="font-medium text-blue-700">Original Name</dt>
                                            <dd class="text-blue-600">{{ $memory->original_name ?: 'Unknown' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="font-medium text-blue-700">Duration</dt>
                                            <dd class="text-blue-600">{{ $memory->formatted_duration ?: 'Unknown' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="font-medium text-blue-700">Created</dt>
                                            <dd class="text-blue-600">{{ $memory->created_at->format('M j, Y \a\t g:i A') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="font-medium text-blue-700">Play Count</dt>
                                            <dd class="text-blue-600">{{ $memory->play_count }} {{ Str::plural('time', $memory->play_count) }}</dd>
                                        </div>
                                    </dl>
                                </div>

                                <!-- Note about file replacement -->
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <div class="flex items-start space-x-3">
                                        <div class="text-yellow-400 text-xl">ℹ️</div>
                                        <div>
                                            <h4 class="font-medium text-yellow-800">File Replacement Not Available</h4>
                                            <p class="text-sm text-yellow-700 mt-1">
                                                Audio file replacement is not currently supported. To use a different audio file, please create a new memory.
                                                You can only edit the title and privacy settings here.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Buttons -->
                                <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                                    <a href="{{ route('memories.show', $memory->unique_id) }}" 
                                       class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Cancel
                                    </a>
                                    
                                    <button type="submit" 
                                            class="inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        💾 Update Memory
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Preview Sidebar -->
                <div class="space-y-6">
                    
                    <!-- Current Waveform -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">🌊 Current Waveform</h3>
                            <div class="aspect-w-16 aspect-h-9 bg-gray-100 rounded-lg overflow-hidden mb-3">
                                <img src="{{ $memory->image_url }}" 
                                     alt="Waveform for {{ $memory->title }}"
                                     class="w-full h-full object-cover">
                            </div>
                            <p class="text-sm text-gray-600 text-center">This waveform art will remain the same</p>
                        </div>
                    </div>

                    <!-- QR Code Preview -->
                    @if($memory->is_public && $memory->qr_url)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-center">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">📱 QR Code</h3>
                                <div class="inline-block bg-white p-3 rounded-lg border-2 border-gray-200 mb-3">
                                    <img src="{{ $memory->qr_url }}" 
                                         alt="QR Code for {{ $memory->title }}"
                                         class="w-24 h-24 mx-auto">
                                </div>
                                <p class="text-sm text-gray-600">Available because memory is public</p>
                            </div>
                        </div>
                    @endif

                    <!-- Privacy Status -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">🔐 Privacy Status</h3>
                            
                            <div class="space-y-3">
                                @if($memory->is_public)
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            🌍 Public
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600">
                                        Anyone with the link can access this memory
                                    </p>
                                    <div class="text-sm">
                                        <p class="text-gray-500">Played {{ $memory->play_count }} times</p>
                                    </div>
                                @else
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            🔒 Private
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600">
                                        Only you can access this memory
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="bg-red-50 border border-red-200 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-red-900 mb-4">⚠️ Danger Zone</h3>
                            
                            <p class="text-sm text-red-700 mb-4">
                                Once you delete a memory, there is no going back. Please be certain.
                            </p>
                            
                            <form action="{{ route('memories.destroy', $memory->unique_id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this memory? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    🗑️ Delete Memory
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for dynamic privacy preview -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const publicCheckbox = document.getElementById('is_public');
            
            // You could add real-time preview updates here if needed
            publicCheckbox.addEventListener('change', function() {
                // Could show/hide QR code preview dynamically
                console.log('Privacy setting changed:', this.checked);
            });
        });
    </script>
</x-app-layout>
