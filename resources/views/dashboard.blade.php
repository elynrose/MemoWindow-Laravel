<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🎵 {{ __('MemoWindow Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-gradient-to-r from-purple-400 via-pink-500 to-red-500 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-white">
                    <h3 class="text-2xl font-bold mb-2">Welcome, {{ Auth::user()->display_name }}!</h3>
                    <p class="text-purple-100">Transform your precious voice recordings into beautiful waveform art.</p>
                </div>
            </div>

            <!-- User Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">👤 Account Information</h4>
                        <div class="space-y-2">
                            <p><strong>Name:</strong> {{ Auth::user()->name ?: 'Not set' }}</p>
                            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                            <p><strong>Auth Provider:</strong> {{ ucfirst(Auth::user()->auth_provider) }}</p>
                            <p><strong>Member since:</strong> {{ Auth::user()->created_at->format('M d, Y') }}</p>
                            @if(Auth::user()->last_login_at)
                                <p><strong>Last login:</strong> {{ Auth::user()->last_login_at->diffForHumans() }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">🎧 Subscription Plan</h4>
                        @if(Auth::user()->subscription)
                            <div class="space-y-2">
                                <p><strong>Plan:</strong> {{ Auth::user()->subscription->plan_name }}</p>
                                <p><strong>Status:</strong> 
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ Auth::user()->subscription->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst(Auth::user()->subscription->status) }}
                                    </span>
                                </p>
                                <p><strong>Max Audio Length:</strong> {{ Auth::user()->subscription->max_audio_length_seconds }}s</p>
                            </div>
                        @else
                            <p class="text-gray-600">No active subscription</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">🚀 Quick Actions</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <a href="{{ route('memories.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            🎵 Create Memory
                        </a>
                        <a href="{{ route('memories.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            📂 View Memories
                        </a>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            ⚙️ Profile Settings
                        </a>
                    </div>
                </div>
            </div>

            <!-- Firebase Auth Integration Info -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-lg font-semibold text-blue-800">🔧 Developer Info</h4>
                    @if(Auth::user()->auth_provider === 'firebase')
                        <button id="google-signout-btn" type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors" style="display: none;">
                            🔒 Sign out of Google
                        </button>
                    @endif
                </div>
                <p class="text-blue-700 text-sm mb-2">
                    <strong>Authentication Status:</strong> ✅ Successfully authenticated via {{ ucfirst(Auth::user()->auth_provider) }}
                </p>
                <p class="text-blue-700 text-sm mb-2">
                    <strong>Firebase Integration:</strong> Ready for frontend Firebase Auth
                </p>
                <p class="text-blue-700 text-sm mb-2">
                    <strong>API Endpoints:</strong> 
                    <code class="bg-blue-100 px-1 rounded">/api/auth/firebase/*</code> available for mobile/frontend integration
                </p>
                
                <!-- Firebase Auth Status -->
                <div id="auth-status" class="mt-2"></div>
                
                <!-- Loading Indicator -->
                <div id="loading-indicator" class="mt-2" style="display: none;"></div>
                
                <!-- Error Messages -->
                <div id="error-message" class="mt-2" style="display: none;"></div>
            </div>
        </div>
    </div>
</x-app-layout>
