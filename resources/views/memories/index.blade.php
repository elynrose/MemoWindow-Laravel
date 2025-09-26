<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🎵 {{ __('My Memories') }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('memories.record') }}" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    🎤 Record Memory
                </a>
                <a href="{{ route('memories.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    ➕ Create Memory
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Memory Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-2xl">🎵</div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Memories</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $memories->total() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-2xl">👁️</div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Plays</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $memories->sum('play_count') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-2xl">🌍</div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Public Memories</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $memories->where('is_public', true)->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($memories->count() > 0)
                <!-- Memory Grid -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($memories as $memory)
                                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                    
                                    <!-- Waveform Image -->
                                    <div class="aspect-w-16 aspect-h-9 bg-gray-100">
                                        <img src="{{ $memory->image_url }}" 
                                             alt="Waveform for {{ $memory->title }}"
                                             class="w-full h-48 object-cover">
                                    </div>

                                    <!-- Memory Info -->
                                    <div class="p-4">
                                        <h3 class="font-semibold text-lg text-gray-900 mb-2 truncate" title="{{ $memory->title }}">
                                            {{ $memory->title }}
                                        </h3>

                                        <div class="text-sm text-gray-600 space-y-1 mb-4">
                                            <p>⏱️ Duration: {{ $memory->formatted_duration ?: 'Unknown' }}</p>
                                            <p>👁️ Plays: {{ $memory->play_count }}</p>
                                            <p>📅 Created: {{ $memory->created_at->format('M j, Y') }}</p>
                                            <p>
                                                🌍 
                                                @if($memory->is_public)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Public
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        Private
                                                    </span>
                                                @endif
                                            </p>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('memories.show', $memory->unique_id) }}" 
                                               class="inline-flex items-center px-3 py-1.5 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                👁️ View
                                            </a>
                                            
                                            <a href="{{ route('memories.edit', $memory->unique_id) }}" 
                                               class="inline-flex items-center px-3 py-1.5 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                ✏️ Edit
                                            </a>

                                            @if($memory->is_public)
                                                <a href="{{ route('memories.play', $memory->unique_id) }}" 
                                                   target="_blank"
                                                   class="inline-flex items-center px-3 py-1.5 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                    🔗 Share
                                                </a>
                                            @endif
                                            
                                            <form action="{{ route('memories.destroy', $memory->unique_id) }}" 
                                                  method="POST" 
                                                  class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete this memory? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center px-3 py-1.5 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($memories->hasPages())
                            <div class="mt-8">
                                {{ $memories->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <div class="text-6xl mb-4">🎵</div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No memories yet</h3>
                        <p class="text-gray-600 mb-6">
                            Start creating your first voice memory! Upload an audio recording and we'll transform it into beautiful waveform art.
                        </p>
                        <a href="{{ route('memories.create') }}" 
                           class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            🎵 Create Your First Memory
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
