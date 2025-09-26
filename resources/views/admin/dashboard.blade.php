<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🛠️ Admin Dashboard
        </h2>
    </x-slot>

    <!-- Admin Navigation -->
    <x-admin-nav />

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Users Stats -->
                <div class="card hover-lift">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <span class="text-blue-600 text-xl">👥</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ number_format($stats['total_users']) }}</h3>
                                <p class="text-sm text-gray-600">Total Users</p>
                                <p class="text-xs text-green-600">+{{ $stats['new_users_this_month'] }} this month</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Memories Stats -->
                <div class="card hover-lift">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <span class="text-purple-600 text-xl">🎵</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ number_format($stats['total_memories']) }}</h3>
                                <p class="text-sm text-gray-600">Total Memories</p>
                                <p class="text-xs text-blue-600">{{ $stats['public_memories'] }} public</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Revenue Stats -->
                <div class="card hover-lift">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                    <span class="text-green-600 text-xl">💰</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">${{ number_format($stats['total_revenue'] / 100, 2) }}</h3>
                                <p class="text-sm text-gray-600">Total Revenue</p>
                                <p class="text-xs text-green-600">${{ number_format($stats['revenue_this_month'] / 100, 2) }} this month</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Stats -->
                <div class="card hover-lift">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <span class="text-orange-600 text-xl">🛒</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ number_format($stats['total_orders']) }}</h3>
                                <p class="text-sm text-gray-600">Total Orders</p>
                                <p class="text-xs text-orange-600">{{ $stats['orders_this_month'] }} this month</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Active Users -->
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['active_users']) }}</div>
                            <div class="text-sm text-gray-600">Active Users (Last Week)</div>
                        </div>
                    </div>
                </div>

                <!-- Total Plays -->
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['total_plays']) }}</div>
                            <div class="text-sm text-gray-600">Total Memory Plays</div>
                        </div>
                    </div>
                </div>

                <!-- Active Subscriptions -->
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['active_subscriptions']) }}</div>
                            <div class="text-sm text-gray-600">Active Subscriptions</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Activity -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">📊 Recent Activity</h3>
                    </div>
                    <div class="card-body">
                        <div class="space-y-4">
                            @forelse($recentActivity as $activity)
                                <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                                    <div class="flex-shrink-0">
                                        @if($activity['type'] === 'user_registered')
                                            <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                <span class="text-blue-600 text-sm">👤</span>
                                            </span>
                                        @elseif($activity['type'] === 'memory_created')
                                            <span class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                                <span class="text-purple-600 text-sm">🎵</span>
                                            </span>
                                        @elseif($activity['type'] === 'order_placed')
                                            <span class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                                <span class="text-green-600 text-sm">🛒</span>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900">{{ $activity['message'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $activity['timestamp']->diffForHumans() }}</p>
                                        @if(isset($activity['user']))
                                            <p class="text-xs text-gray-400">by {{ $activity['user']->name }}</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">No recent activity</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Top Memories -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">🔥 Top Memories</h3>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            @forelse($topMemories as $memory)
                                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg overflow-hidden">
                                    <div class="flex-shrink-0">
                                        @if($memory->image_url && $memory->image_url !== 'pending')
                                            <img src="{{ $memory->image_url }}" alt="{{ $memory->title }}" 
                                                 class="w-10 h-10 rounded-lg object-cover max-w-full max-h-full"
                                                 style="max-width: 40px; max-height: 40px; width: 40px; height: 40px;">
                                        @else
                                            <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center">
                                                <span class="text-gray-400 text-sm">🎵</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $memory->title }}</p>
                                        <p class="text-xs text-gray-500">by {{ $memory->user->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $memory->play_count }} plays</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ $memory->play_count }} plays
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">No public memories yet</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart -->
            <div class="card mt-8">
                <div class="card-header">
                    <h3 class="text-lg font-semibold text-gray-900">📈 Revenue Trend (Last 12 Months)</h3>
                </div>
                <div class="card-body">
                    <div class="h-64 flex items-end space-x-2">
                        @foreach($revenueData as $month)
                            <div class="flex-1 flex flex-col items-center">
                                @php
                                    $maxRevenue = max(array_column($revenueData->toArray(), 'revenue'));
                                    $height = $maxRevenue > 0 ? max(10, ($month['revenue'] / $maxRevenue) * 200) : 10;
                                @endphp
                                <div class="w-full bg-gradient-to-t from-blue-500 to-blue-300 rounded-t" 
                                     style="height: {{ $height }}px;">
                                </div>
                                <div class="text-xs text-gray-600 mt-2 transform -rotate-45 origin-left">
                                    {{ $month['month'] }}
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    ${{ number_format($month['revenue'], 0) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

