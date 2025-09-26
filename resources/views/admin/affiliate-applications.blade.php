<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🤝 Affiliate Applications
        </h2>
    </x-slot>

    <!-- Admin Navigation -->
    <x-admin-nav />

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <form method="GET" class="flex flex-wrap items-end gap-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                   placeholder="Name, email, business name..."
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        
                        <div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Business</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marketing Plan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expected Referrals</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($applications as $application)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $application->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $application->user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $application->business_name ?: 'N/A' }}</div>
                                            @if($application->website_url)
                                                <div class="text-sm text-gray-500">
                                                    <a href="{{ $application->website_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-500">
                                                        {{ $application->website_url }}
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $application->marketing_plan }}">
                                                {{ Str::limit($application->marketing_plan, 100) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $application->expected_monthly_referrals ? number_format($application->expected_monthly_referrals) : 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $application->getStatusColor() }}">
                                                {{ $application->getStatusText() }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $application->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <button onclick="viewApplication({{ $application->id }})" 
                                                        class="text-indigo-600 hover:text-indigo-900">View</button>
                                                @if($application->status === 'pending')
                                                    <button onclick="approveApplication({{ $application->id }})" 
                                                            class="text-green-600 hover:text-green-900">Approve</button>
                                                    <button onclick="rejectApplication({{ $application->id }})" 
                                                            class="text-red-600 hover:text-red-900">Reject</button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                            No affiliate applications found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $applications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Application Details Modal -->
    <div id="application-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Application Details</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="application-content">
                    <!-- Application content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Approve/Reject Modal -->
    <div id="action-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900" id="action-modal-title">Action</h3>
                    <button onclick="closeActionModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="action-form">
                    <div class="mb-4">
                        <label for="admin_notes" class="block text-sm font-medium text-gray-700">Admin Notes (Optional)</label>
                        <textarea name="admin_notes" id="admin_notes" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="Add any notes about this decision..."></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="closeActionModal()" 
                                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" id="action-submit-btn"
                                class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-indigo-700">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentApplicationId = null;
        let currentAction = null;

        function viewApplication(applicationId) {
            fetch(`/admin/affiliate-applications/${applicationId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const app = data.data;
                        document.getElementById('application-content').innerHTML = `
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h4 class="text-md font-medium text-gray-900 mb-3">Applicant Information</h4>
                                    <dl class="space-y-2">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Name</dt>
                                            <dd class="text-sm text-gray-900">${app.user.name}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                                            <dd class="text-sm text-gray-900">${app.user.email}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Business Name</dt>
                                            <dd class="text-sm text-gray-900">${app.business_name || 'N/A'}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Website</dt>
                                            <dd class="text-sm text-gray-900">${app.website_url || 'N/A'}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Social Media</dt>
                                            <dd class="text-sm text-gray-900">${app.social_media_handle || 'N/A'}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Expected Referrals</dt>
                                            <dd class="text-sm text-gray-900">${app.expected_monthly_referrals ? app.expected_monthly_referrals.toLocaleString() : 'N/A'}</dd>
                                        </div>
                                    </dl>
                                </div>
                                
                                <div>
                                    <h4 class="text-md font-medium text-gray-900 mb-3">Application Content</h4>
                                    <div class="space-y-4">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Marketing Plan</dt>
                                            <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md mt-1">${app.marketing_plan}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Target Audience</dt>
                                            <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md mt-1">${app.target_audience}</dd>
                                        </div>
                                        ${app.previous_experience ? `
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Previous Experience</dt>
                                                <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md mt-1">${app.previous_experience}</dd>
                                            </div>
                                        ` : ''}
                                    </div>
                                </div>
                            </div>
                            
                            ${app.admin_notes ? `
                                <div class="mt-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-3">Admin Notes</h4>
                                    <div class="bg-gray-50 p-4 rounded-md">
                                        <p class="text-sm text-gray-900">${app.admin_notes}</p>
                                    </div>
                                </div>
                            ` : ''}
                        `;
                        document.getElementById('application-modal').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error loading application:', error);
                    alert('Error loading application details');
                });
        }

        function approveApplication(applicationId) {
            currentApplicationId = applicationId;
            currentAction = 'approve';
            document.getElementById('action-modal-title').textContent = 'Approve Application';
            document.getElementById('action-submit-btn').textContent = 'Approve';
            document.getElementById('action-submit-btn').className = 'px-4 py-2 bg-green-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-green-700';
            document.getElementById('action-modal').classList.remove('hidden');
        }

        function rejectApplication(applicationId) {
            currentApplicationId = applicationId;
            currentAction = 'reject';
            document.getElementById('action-modal-title').textContent = 'Reject Application';
            document.getElementById('action-submit-btn').textContent = 'Reject';
            document.getElementById('action-submit-btn').className = 'px-4 py-2 bg-red-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-red-700';
            document.getElementById('action-modal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('application-modal').classList.add('hidden');
        }

        function closeActionModal() {
            document.getElementById('action-modal').classList.add('hidden');
            document.getElementById('action-form').reset();
        }

        // Handle action form submission
        document.getElementById('action-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const button = document.getElementById('action-submit-btn');
            button.disabled = true;
            button.textContent = 'Processing...';
            
            const url = `/admin/affiliate-applications/${currentApplicationId}/${currentAction}`;
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    closeActionModal();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to process application'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error processing application');
            })
            .finally(() => {
                button.disabled = false;
                button.textContent = currentAction === 'approve' ? 'Approve' : 'Reject';
            });
        });

        // Close modals when clicking outside
        document.getElementById('application-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        document.getElementById('action-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeActionModal();
            }
        });
    </script>
</x-app-layout>


