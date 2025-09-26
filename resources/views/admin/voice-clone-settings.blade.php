<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Voice Clone Settings - Admin | MemoWindow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Admin Navigation -->
    <x-admin-nav />

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Page Header -->
                    <div class="mb-6">
                        <h1 class="text-2xl font-semibold text-gray-900 mb-2">🎤 Voice Clone Settings</h1>
                        <p class="text-gray-600">Configure voice cloning features and limits for your application.</p>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.voice-clone-settings.update') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Voice Clone Enabled -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">Enable Voice Cloning</h3>
                                    <p class="text-sm text-gray-600">Allow users to create AI voice clones from their memories</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="voice_clone_enabled" value="1" 
                                           {{ $settings->voice_clone_enabled ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <!-- Monthly Limit -->
                        <div>
                            <label for="voice_clone_monthly_limit" class="block text-sm font-medium text-gray-700">
                                Monthly Limit per User
                            </label>
                            <input type="number" name="voice_clone_monthly_limit" id="voice_clone_monthly_limit" 
                                   value="{{ old('voice_clone_monthly_limit', $settings->voice_clone_monthly_limit) }}"
                                   min="1" max="100" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-sm text-gray-600">Maximum number of voice clones a user can create per month</p>
                            @error('voice_clone_monthly_limit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Subscription Requirement -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">Require Active Subscription</h3>
                                    <p class="text-sm text-gray-600">Only users with active subscriptions can create voice clones</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="voice_clone_requires_subscription" value="1" 
                                           {{ $settings->voice_clone_requires_subscription ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <!-- Price -->
                        <div>
                            <label for="voice_clone_price" class="block text-sm font-medium text-gray-700">
                                Price per Voice Clone (USD)
                            </label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="voice_clone_price" id="voice_clone_price" 
                                       value="{{ old('voice_clone_price', $settings->voice_clone_price) }}"
                                       step="0.01" min="0" max="999.99"
                                       class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="0.00">
                            </div>
                            <p class="mt-1 text-sm text-gray-600">Leave empty for free voice cloning</p>
                            @error('voice_clone_price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="voice_clone_description" class="block text-sm font-medium text-gray-700">
                                Description
                            </label>
                            <textarea name="voice_clone_description" id="voice_clone_description" rows="4"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Describe the voice cloning feature to users...">{{ old('voice_clone_description', $settings->voice_clone_description) }}</textarea>
                            <p class="mt-1 text-sm text-gray-600">This description will be shown to users on the voice clone page</p>
                            @error('voice_clone_description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Current Statistics -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-blue-900 mb-3">Current Statistics</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\VoiceClone::count() }}</div>
                                    <div class="text-sm text-blue-800">Total Voice Clones</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\VoiceClone::where('status', 'completed')->count() }}</div>
                                    <div class="text-sm text-green-800">Completed</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-yellow-600">{{ \App\Models\VoiceClone::where('status', 'processing')->count() }}</div>
                                    <div class="text-sm text-yellow-800">Processing</div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
