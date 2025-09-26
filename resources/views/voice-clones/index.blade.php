<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🎤 Voice Clones
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Voice Clone Settings Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">
                            Voice Cloning Information
                        </h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <p>Create AI voice clones from your audio recordings. Upload a clear audio sample and we'll create a voice clone that can generate speech from text.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create New Voice Clone -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Create New Voice Clone</h3>
                    
                    <form id="voice-clone-form">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="voice_name" class="block text-sm font-medium text-gray-700">Voice Name</label>
                                <input type="text" name="voice_name" id="voice_name" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="Enter a name for your voice clone">
                            </div>
                            
                            <div>
                                <label for="memory_id" class="block text-sm font-medium text-gray-700">Select Memory</label>
                                <select name="memory_id" id="memory_id" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Choose a memory to use for voice cloning...</option>
                                    <!-- Memory options will be loaded here -->
                                </select>
                                <p class="mt-1 text-xs text-gray-500">Select one of your existing memories to create a voice clone</p>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description (Optional)</label>
                            <textarea name="description" id="description" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Describe this voice clone..."></textarea>
                        </div>
                        
                        <div class="mt-6">
                            <button type="submit" id="create-voice-clone-btn"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Create Voice Clone
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Voice Clones List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Your Voice Clones</h3>
                    
                    <div id="voice-clones-list" class="space-y-4">
                        <!-- Voice clones will be loaded here via JavaScript -->
                        <div class="text-center text-gray-500 py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
                            </svg>
                            <p class="mt-2">No voice clones yet. Create your first one above!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Voice Clone Modal -->
    <div id="voice-clone-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900" id="modal-title">Generate Speech</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="modal-content">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Voice Clone Management JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            loadVoiceClones();
            loadMemories();
            setupVoiceCloneForm();
            setupModal();
        });

        function loadVoiceClones() {
            fetch('/voice-clones')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayVoiceClones(data.data);
                    }
                })
                .catch(error => {
                    console.error('Error loading voice clones:', error);
                });
        }

        function loadMemories() {
            fetch('/memories', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        populateMemorySelect(data.data);
                    }
                })
                .catch(error => {
                    console.error('Error loading memories:', error);
                });
        }

        function populateMemorySelect(memories) {
            const select = document.getElementById('memory_id');
            select.innerHTML = '<option value="">Choose a memory to use for voice cloning...</option>';
            
            memories.forEach(memory => {
                const option = document.createElement('option');
                option.value = memory.id;
                option.textContent = `${memory.title} (${new Date(memory.created_at).toLocaleDateString()})`;
                select.appendChild(option);
            });
        }

        function displayVoiceClones(voiceClones) {
            const container = document.getElementById('voice-clones-list');
            
            if (voiceClones.length === 0) {
                container.innerHTML = `
                    <div class="text-center text-gray-500 py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
                        </svg>
                        <p class="mt-2">No voice clones yet. Create your first one above!</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = voiceClones.map(clone => `
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h4 class="text-lg font-medium text-gray-900">${clone.voice_name}</h4>
                            <p class="text-sm text-gray-500">${clone.description || 'No description'}</p>
                            <div class="mt-2 flex items-center space-x-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(clone.status)}">
                                    ${getStatusText(clone.status)}
                                </span>
                                <span class="text-sm text-gray-500">Usage: ${clone.usage_count} times</span>
                                ${clone.last_used_at ? `<span class="text-sm text-gray-500">Last used: ${new Date(clone.last_used_at).toLocaleDateString()}</span>` : ''}
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            ${clone.status === 'completed' ? `
                                <button onclick="openGenerateModal(${clone.id}, '${clone.voice_name}')" 
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Generate Speech
                                </button>
                            ` : ''}
                            <button onclick="deleteVoiceClone(${clone.id})" 
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function getStatusColor(status) {
            switch(status) {
                case 'completed': return 'bg-green-100 text-green-800';
                case 'processing': return 'bg-yellow-100 text-yellow-800';
                case 'failed': return 'bg-red-100 text-red-800';
                default: return 'bg-gray-100 text-gray-800';
            }
        }

        function getStatusText(status) {
            switch(status) {
                case 'completed': return 'Ready';
                case 'processing': return 'Processing';
                case 'failed': return 'Failed';
                default: return 'Pending';
            }
        }

        function setupVoiceCloneForm() {
            document.getElementById('voice-clone-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    voice_name: document.getElementById('voice_name').value,
                    memory_id: document.getElementById('memory_id').value,
                    description: document.getElementById('description').value
                };
                
                const button = document.getElementById('create-voice-clone-btn');
                button.disabled = true;
                button.textContent = 'Creating...';
                
                fetch('/voice-clones', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(formData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Voice clone creation started! Check back in a few minutes.');
                        this.reset();
                        loadVoiceClones();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to create voice clone'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error creating voice clone');
                })
                .finally(() => {
                    button.disabled = false;
                    button.textContent = 'Create Voice Clone';
                });
            });
        }

        function openGenerateModal(voiceCloneId, voiceName) {
            document.getElementById('modal-title').textContent = `Generate Speech - ${voiceName}`;
            document.getElementById('modal-content').innerHTML = `
                <div>
                    <label for="speech-text" class="block text-sm font-medium text-gray-700 mb-2">Text to Convert to Speech</label>
                    <textarea id="speech-text" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Enter the text you want to convert to speech..."></textarea>
                    <div class="mt-4 flex justify-end space-x-2">
                        <button onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                        <button onclick="generateSpeech(${voiceCloneId})" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-indigo-700">Generate</button>
                    </div>
                </div>
            `;
            document.getElementById('voice-clone-modal').classList.remove('hidden');
        }

        function generateSpeech(voiceCloneId) {
            const text = document.getElementById('speech-text').value;
            if (!text.trim()) {
                alert('Please enter some text to convert to speech');
                return;
            }

            fetch(`/voice-clones/${voiceCloneId}/generate-speech`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ text: text })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Create audio element and play
                    const audio = new Audio('data:audio/mpeg;base64,' + data.audio_data);
                    audio.play();
                    closeModal();
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate speech'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error generating speech');
            });
        }

        function deleteVoiceClone(voiceCloneId) {
            if (!confirm('Are you sure you want to delete this voice clone?')) {
                return;
            }

            fetch(`/voice-clones/${voiceCloneId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadVoiceClones();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete voice clone'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting voice clone');
            });
        }

        function setupModal() {
            document.getElementById('close-modal').addEventListener('click', closeModal);
            document.getElementById('voice-clone-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        }

        function closeModal() {
            document.getElementById('voice-clone-modal').classList.add('hidden');
        }
    </script>
</x-app-layout>
