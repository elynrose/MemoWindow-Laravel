<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 Analytics Dashboard
        </h2>
    </x-slot>

    <!-- Admin Navigation -->
    <x-admin-nav />

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Real-time Analytics Update -->
    <script>
        // Auto-refresh analytics every 5 minutes
        setInterval(function() {
            fetch('/admin/analytics/data')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateAnalyticsCards(data.data);
                        updateCharts(data.data);
                    }
                })
                .catch(error => console.log('Analytics update failed:', error));
        }, 300000); // 5 minutes

        function updateAnalyticsCards(data) {
            // Update overview cards with new data
            document.querySelector('[data-metric="total_users"]').textContent = data.overview.total_users.toLocaleString();
            document.querySelector('[data-metric="total_memories"]').textContent = data.overview.total_memories.toLocaleString();
            document.querySelector('[data-metric="total_revenue"]').textContent = '$' + (data.overview.total_revenue / 100).toFixed(2);
            document.querySelector('[data-metric="total_orders"]').textContent = data.overview.total_orders.toLocaleString();
        }

        function updateCharts(data) {
            // Update charts with new data
            // This would require re-initializing the charts with new data
            console.log('Charts updated with new data');
        }
    </script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Overview Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Users</p>
                                <p class="text-2xl font-semibold text-gray-900" data-metric="total_users">{{ number_format($analytics['overview']['total_users']) }}</p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-green-600">{{ $analytics['growth']['users']['growth_rate'] }}%</span> vs last month
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Memories</p>
                                <p class="text-2xl font-semibold text-gray-900" data-metric="total_memories">{{ number_format($analytics['overview']['total_memories']) }}</p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-green-600">{{ $analytics['growth']['memories']['growth_rate'] }}%</span> vs last month
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Orders</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($analytics['overview']['total_orders']) }}</p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-green-600">{{ $analytics['growth']['orders']['growth_rate'] }}%</span> vs last month
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                                <p class="text-2xl font-semibold text-gray-900">${{ number_format($analytics['overview']['total_revenue'] / 100, 2) }}</p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-green-600">{{ $analytics['growth']['revenue']['growth_rate'] }}%</span> vs last month
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- User Registrations Chart -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">User Registrations</h3>
                        <canvas id="userRegistrationsChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Revenue Chart -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Revenue Trends</h3>
                        <canvas id="revenueChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Memory Creations Chart -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Memory Creations</h3>
                        <canvas id="memoryCreationsChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Order Trends Chart -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Order Trends</h3>
                        <canvas id="orderTrendsChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Content Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Top Memories -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Top Memories</h3>
                        <div class="space-y-4">
                            @forelse($analytics['top_content']['memories'] as $memory)
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $memory->title }}</p>
                                        <p class="text-sm text-gray-500">by {{ $memory->user->name }}</p>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $memory->play_count }} plays
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500">No memories found</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Top Users -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Top Users</h3>
                        <div class="space-y-4">
                            @forelse($analytics['top_content']['users'] as $user)
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $user->memories_count }} memories
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500">No users found</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conversion Funnel -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Conversion Funnel</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ number_format($analytics['conversion']['visitors']) }}</div>
                            <div class="text-sm text-gray-500">Visitors</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ number_format($analytics['conversion']['registered']) }}</div>
                            <div class="text-sm text-gray-500">Registered ({{ number_format($analytics['conversion']['conversion_rates']['registration'], 1) }}%)</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-yellow-600">{{ number_format($analytics['conversion']['created_memories']) }}</div>
                            <div class="text-sm text-gray-500">Created Memories ({{ number_format($analytics['conversion']['conversion_rates']['memory_creation'], 1) }}%)</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ number_format($analytics['conversion']['made_purchases']) }}</div>
                            <div class="text-sm text-gray-500">Made Purchases ({{ number_format($analytics['conversion']['conversion_rates']['purchase'], 1) }}%)</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Subscription Stats -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Subscriptions</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Total</span>
                                <span class="text-sm font-medium">{{ $analytics['subscriptions']['total'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Active</span>
                                <span class="text-sm font-medium text-green-600">{{ $analytics['subscriptions']['active'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Cancelled</span>
                                <span class="text-sm font-medium text-red-600">{{ $analytics['subscriptions']['cancelled'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Active Rate</span>
                                <span class="text-sm font-medium">{{ number_format($analytics['subscriptions']['active_rate'], 1) }}%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Voice Clone Stats -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Voice Clones</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Total</span>
                                <span class="text-sm font-medium">{{ $analytics['voice_clones']['total'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Completed</span>
                                <span class="text-sm font-medium text-green-600">{{ $analytics['voice_clones']['completed'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Processing</span>
                                <span class="text-sm font-medium text-yellow-600">{{ $analytics['voice_clones']['processing'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Success Rate</span>
                                <span class="text-sm font-medium">{{ number_format($analytics['voice_clones']['success_rate'], 1) }}%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Revenue Metrics -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Revenue Metrics</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Avg Order Value</span>
                                <span class="text-sm font-medium">${{ number_format($analytics['revenue']['average_order_value'] / 100, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Revenue per User</span>
                                <span class="text-sm font-medium">${{ number_format($analytics['revenue']['revenue_per_user'] / 100, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Total Orders</span>
                                <span class="text-sm font-medium">{{ $analytics['overview']['total_orders'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Chart data from Laravel
        const userRegistrationsData = @json($analytics['time_series']['user_registrations']);
        const memoryCreationsData = @json($analytics['time_series']['memory_creations']);
        const orderTrendsData = @json($analytics['time_series']['order_trends']);
        const revenueTrendsData = @json($analytics['time_series']['revenue_trends']);

        // User Registrations Chart
        const userRegistrationsCtx = document.getElementById('userRegistrationsChart').getContext('2d');
        new Chart(userRegistrationsCtx, {
            type: 'line',
            data: {
                labels: userRegistrationsData.map(item => item.month),
                datasets: [{
                    label: 'User Registrations',
                    data: userRegistrationsData.map(item => item.count),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: revenueTrendsData.map(item => item.month),
                datasets: [{
                    label: 'Revenue ($)',
                    data: revenueTrendsData.map(item => item.revenue),
                    backgroundColor: 'rgba(147, 51, 234, 0.8)',
                    borderColor: 'rgb(147, 51, 234)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Memory Creations Chart
        const memoryCreationsCtx = document.getElementById('memoryCreationsChart').getContext('2d');
        new Chart(memoryCreationsCtx, {
            type: 'line',
            data: {
                labels: memoryCreationsData.map(item => item.month),
                datasets: [{
                    label: 'Memory Creations',
                    data: memoryCreationsData.map(item => item.count),
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Order Trends Chart
        const orderTrendsCtx = document.getElementById('orderTrendsChart').getContext('2d');
        new Chart(orderTrendsCtx, {
            type: 'bar',
            data: {
                labels: orderTrendsData.map(item => item.month),
                datasets: [{
                    label: 'Orders',
                    data: orderTrendsData.map(item => item.count),
                    backgroundColor: 'rgba(245, 158, 11, 0.8)',
                    borderColor: 'rgb(245, 158, 11)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>
