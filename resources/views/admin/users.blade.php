<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            👥 User Management
        </h2>
    </x-slot>

    <!-- Admin Navigation -->
    <x-admin-nav />

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="card mb-6">
                <div class="card-body">
                    <form method="GET" class="flex flex-wrap items-end gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Name, email, or Firebase UID"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subscription</label>
                            <select name="subscription_status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">All</option>
                                <option value="active" {{ request('subscription_status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('subscription_status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Admin Status</label>
                            <select name="is_admin" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">All</option>
                                <option value="1" {{ request('is_admin') === '1' ? 'selected' : '' }}>Admins</option>
                                <option value="0" {{ request('is_admin') === '0' ? 'selected' : '' }}>Regular Users</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="btn btn-primary w-full">Filter</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Users Table -->
            <div class="card">
                <div class="card-body">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Auth</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscription</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stats</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($users as $user)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    @if($user->avatar_url)
                                                        <img class="h-10 w-10 rounded-full" src="{{ $user->avatar_url }}" alt="{{ $user->name }}">
                                                    @else
                                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                            <span class="text-gray-600 text-sm font-medium">{{ substr($user->name, 0, 1) }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                                    @if($user->is_admin)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                            Admin
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ ucfirst($user->auth_provider) }}</div>
                                            <div class="text-sm text-gray-500">{{ $user->created_at->format('M d, Y') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($user->subscription)
                                                <div class="text-sm font-medium text-gray-900">{{ $user->subscription->plan_name }}</div>
                                                <div class="text-sm text-gray-500">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                                        {{ $user->subscription->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                        {{ ucfirst($user->subscription->status) }}
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-500">No subscription</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <div>{{ $user->memories->count() }} memories</div>
                                            <div>{{ $user->orders->count() }} orders</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                @if($user->id !== Auth::id())
                                                    <button onclick="toggleAdmin({{ $user->id }})" 
                                                            class="text-blue-600 hover:text-blue-900">
                                                        {{ $user->is_admin ? 'Remove Admin' : 'Make Admin' }}
                                                    </button>
                                                    <button onclick="deleteUser({{ $user->id }})" 
                                                            class="text-red-600 hover:text-red-900">
                                                        Delete
                                                    </button>
                                                @else
                                                    <span class="text-gray-400">Current User</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Safe JSON parsing function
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

        function toggleAdmin(userId) {
            if (confirm('Are you sure you want to change this user\'s admin status?')) {
                // Get current admin status from the button text or data attribute
                const button = event.target;
                const isCurrentlyAdmin = button.textContent.includes('Remove Admin');
                const newAdminStatus = !isCurrentlyAdmin;
                
                fetch(`/admin/users/${userId}/toggle-admin`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        user_id: userId,
                        is_admin: newAdminStatus
                    })
                })
                .then(async response => {
                    // Check if response is HTML (redirect to login)
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('text/html')) {
                        console.log('Received HTML response - user not authenticated, redirecting to login');
                        window.location.href = '/login';
                        return;
                    }

                    // Check if response is a redirect (302)
                    if (response.status === 302 || response.redirected) {
                        console.log('Received redirect response - user not authenticated, redirecting to login');
                        window.location.href = '/login';
                        return;
                    }

                    if (response.ok) {
                        const data = await safeJsonParse(response);
                        if (data && data.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + (data ? data.message : 'Unknown error'));
                        }
                    } else {
                        const errorData = await safeJsonParse(response);
                        alert('Error: ' + (errorData ? errorData.message : 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred');
                });
            }
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user? This action cannot be undone and will delete all associated data.')) {
                fetch(`/admin/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        confirmation: 'DELETE'
                    })
                })
                .then(async response => {
                    // Check if response is HTML (redirect to login)
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('text/html')) {
                        console.log('Received HTML response - user not authenticated, redirecting to login');
                        window.location.href = '/login';
                        return;
                    }

                    // Check if response is a redirect (302)
                    if (response.status === 302 || response.redirected) {
                        console.log('Received redirect response - user not authenticated, redirecting to login');
                        window.location.href = '/login';
                        return;
                    }

                    if (response.ok) {
                        const data = await safeJsonParse(response);
                        if (data && data.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + (data ? data.message : 'Unknown error'));
                        }
                    } else {
                        const errorData = await safeJsonParse(response);
                        alert('Error: ' + (errorData ? errorData.message : 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred');
                });
            }
        }
    </script>
</x-app-layout>

