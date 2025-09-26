<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Memories') }}
        </h2>
    </x-slot>

    <!-- Admin Navigation -->
    <x-admin-nav />

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Search and Filter Form -->
                    <form method="GET" class="mb-6">
                        <div class="flex flex-wrap items-end gap-4">
                            <div>
                                <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="is_public" class="block text-sm font-medium text-gray-700">Visibility</label>
                                <select name="is_public" id="is_public" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">All</option>
                                    <option value="1" {{ request('is_public') === '1' ? 'selected' : '' }}>Public</option>
                                    <option value="0" {{ request('is_public') === '0' ? 'selected' : '' }}>Private</option>
                                </select>
                            </div>
                            <div>
                                <label for="date_from" class="block text-sm font-medium text-gray-700">From Date</label>
                                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="date_to" class="block text-sm font-medium text-gray-700">To Date</label>
                                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                            <a href="{{ route('admin.memories') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded ml-2">
                                Clear
                            </a>
                        </div>
                    </form>

                    <!-- Memories Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Memory</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visibility</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plays</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($memories as $memory)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $memory->title }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($memory->description, 50) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $memory->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $memory->user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $memory->is_public ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $memory->is_public ? 'Public' : 'Private' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ number_format($memory->play_count) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $memory->created_at->format('M j, Y g:i A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="togglePublic({{ $memory->id }}, {{ $memory->is_public ? 'false' : 'true' }})" 
                                                    class="text-indigo-600 hover:text-indigo-900 mr-3">
                                                {{ $memory->is_public ? 'Make Private' : 'Make Public' }}
                                            </button>
                                            <button onclick="deleteMemory({{ $memory->id }})" 
                                                    class="text-red-600 hover:text-red-900">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">No memories found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $memories->links() }}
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

        function togglePublic(memoryId, newStatus) {
            if (confirm('Are you sure you want to change the visibility of this memory?')) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    alert('CSRF token not found. Please refresh the page and try again.');
                    return;
                }
                
                fetch(`/admin/memories/${memoryId}/toggle-public`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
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
                    alert('An error occurred while updating the memory: ' + error.message);
                });
            }
        }

        function deleteMemory(memoryId) {
            if (confirm('Are you sure you want to delete this memory? This action cannot be undone.')) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    alert('CSRF token not found. Please refresh the page and try again.');
                    return;
                }
                
                fetch(`/admin/memories/${memoryId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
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
                    alert('An error occurred while deleting the memory: ' + error.message);
                });
            }
        }

    </script>
</x-app-layout>
