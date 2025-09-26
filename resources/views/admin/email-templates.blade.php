<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📧 Email Templates
        </h2>
    </x-slot>

    <!-- Admin Navigation -->
    <x-admin-nav />

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Create New Template Button -->
            <div class="mb-6">
                <button onclick="openCreateModal()" 
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Create New Template
                </button>
            </div>

            <!-- Templates Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($templates as $template)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $template->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $template->subject }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                {{ $categories[$template->category] ?? $template->category }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $template->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ $template->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $template->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <button onclick="previewTemplate({{ $template->id }})" 
                                                        class="text-indigo-600 hover:text-indigo-900">Preview</button>
                                                <button onclick="editTemplate({{ $template->id }})" 
                                                        class="text-blue-600 hover:text-blue-900">Edit</button>
                                                <button onclick="duplicateTemplate({{ $template->id }})" 
                                                        class="text-green-600 hover:text-green-900">Duplicate</button>
                                                <button onclick="toggleTemplateStatus({{ $template->id }}, {{ $template->is_active ? 'false' : 'true' }})" 
                                                        class="text-yellow-600 hover:text-yellow-900">
                                                    {{ $template->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                                <button onclick="deleteTemplate({{ $template->id }})" 
                                                        class="text-red-600 hover:text-red-900">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            No email templates found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create/Edit Template Modal -->
    <div id="template-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900" id="modal-title">Create Email Template</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="template-form">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Template Name</label>
                            <input type="text" name="name" id="name" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category" id="category" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                        <input type="text" name="subject" id="subject" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    
                    <div class="mt-4">
                        <label for="body_html" class="block text-sm font-medium text-gray-700">HTML Body</label>
                        <textarea name="body_html" id="body_html" rows="10" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    
                    <div class="mt-4">
                        <label for="body_text" class="block text-sm font-medium text-gray-700">Text Body (Optional)</label>
                        <textarea name="body_text" id="body_text" rows="5"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    
                    <div class="mt-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-600">Active</span>
                        </label>
                    </div>
                    
                    <div class="mt-6 flex justify-end space-x-2">
                        <button type="button" onclick="closeModal()" 
                                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" id="save-template-btn"
                                class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-indigo-700">
                            Save Template
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div id="preview-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Email Preview</h3>
                    <button onclick="closePreviewModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="preview-content">
                    <!-- Preview content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentTemplateId = null;
        let isEditMode = false;

        function openCreateModal() {
            isEditMode = false;
            currentTemplateId = null;
            document.getElementById('modal-title').textContent = 'Create Email Template';
            document.getElementById('template-form').reset();
            document.getElementById('template-modal').classList.remove('hidden');
        }

        function editTemplate(templateId) {
            isEditMode = true;
            currentTemplateId = templateId;
            document.getElementById('modal-title').textContent = 'Edit Email Template';
            
            // Load template data
            fetch(`/admin/email-templates/${templateId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const template = data.data;
                        document.getElementById('name').value = template.name;
                        document.getElementById('subject').value = template.subject;
                        document.getElementById('body_html').value = template.body_html;
                        document.getElementById('body_text').value = template.body_text || '';
                        document.getElementById('category').value = template.category;
                        document.getElementById('is_active').checked = template.is_active;
                        document.getElementById('template-modal').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error loading template:', error);
                    alert('Error loading template');
                });
        }

        function previewTemplate(templateId) {
            fetch(`/admin/email-templates/${templateId}/preview`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('preview-content').innerHTML = `
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-2">Subject: ${data.data.subject}</h4>
                                <div class="border-t border-gray-200 pt-4">
                                    <div class="prose max-w-none">
                                        ${data.data.body_html}
                                    </div>
                                </div>
                            </div>
                        `;
                        document.getElementById('preview-modal').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error loading preview:', error);
                    alert('Error loading preview');
                });
        }

        function duplicateTemplate(templateId) {
            if (confirm('Are you sure you want to duplicate this template?')) {
                fetch(`/admin/email-templates/${templateId}/duplicate`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Template duplicated successfully');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to duplicate template'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error duplicating template');
                });
            }
        }

        function toggleTemplateStatus(templateId, newStatus) {
            fetch(`/admin/email-templates/${templateId}/toggle-active`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Template status updated successfully');
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to update template status'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating template status');
            });
        }

        function deleteTemplate(templateId) {
            if (confirm('Are you sure you want to delete this template? This action cannot be undone.')) {
                fetch(`/admin/email-templates/${templateId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Template deleted successfully');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to delete template'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting template');
                });
            }
        }

        function closeModal() {
            document.getElementById('template-modal').classList.add('hidden');
        }

        function closePreviewModal() {
            document.getElementById('preview-modal').classList.add('hidden');
        }

        // Handle form submission
        document.getElementById('template-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const button = document.getElementById('save-template-btn');
            button.disabled = true;
            button.textContent = 'Saving...';
            
            const url = isEditMode ? `/admin/email-templates/${currentTemplateId}` : '/admin/email-templates';
            const method = isEditMode ? 'PUT' : 'POST';
            
            fetch(url, {
                method: method,
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Template saved successfully');
                    closeModal();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to save template'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error saving template');
            })
            .finally(() => {
                button.disabled = false;
                button.textContent = 'Save Template';
            });
        });

        // Close modals when clicking outside
        document.getElementById('template-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        document.getElementById('preview-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePreviewModal();
            }
        });
    </script>
</x-app-layout>


