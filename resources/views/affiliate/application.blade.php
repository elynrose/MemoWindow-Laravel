<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🤝 Become an Affiliate
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Affiliate Program Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                <h3 class="text-lg font-medium text-blue-900 mb-4">Affiliate Program Benefits</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">10%</div>
                        <div class="text-sm text-blue-700">Commission Rate</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">30 Days</div>
                        <div class="text-sm text-blue-700">Cookie Duration</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">Monthly</div>
                        <div class="text-sm text-blue-700">Payouts</div>
                    </div>
                </div>
            </div>

            <!-- Application Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">Affiliate Application</h3>
                    
                    <form id="affiliate-application-form">
                        @csrf
                        
                        <!-- Business Information -->
                        <div class="mb-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">Business Information</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="business_name" class="block text-sm font-medium text-gray-700">Business Name (Optional)</label>
                                    <input type="text" name="business_name" id="business_name"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="website_url" class="block text-sm font-medium text-gray-700">Website URL (Optional)</label>
                                    <input type="url" name="website_url" id="website_url" placeholder="https://example.com"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <label for="social_media_handle" class="block text-sm font-medium text-gray-700">Social Media Handle (Optional)</label>
                                <input type="text" name="social_media_handle" id="social_media_handle" placeholder="@username"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>

                        <!-- Marketing Plan -->
                        <div class="mb-6">
                            <label for="marketing_plan" class="block text-sm font-medium text-gray-700">
                                Marketing Plan <span class="text-red-500">*</span>
                            </label>
                            <p class="text-sm text-gray-500 mb-2">Describe how you plan to promote MemoWindow (minimum 50 characters)</p>
                            <textarea name="marketing_plan" id="marketing_plan" rows="4" required
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="I plan to promote MemoWindow through..."></textarea>
                            <div class="mt-1 text-sm text-gray-500">
                                <span id="marketing_plan_count">0</span> / 2000 characters
                            </div>
                        </div>

                        <!-- Target Audience -->
                        <div class="mb-6">
                            <label for="target_audience" class="block text-sm font-medium text-gray-700">
                                Target Audience <span class="text-red-500">*</span>
                            </label>
                            <p class="text-sm text-gray-500 mb-2">Describe your target audience (minimum 20 characters)</p>
                            <textarea name="target_audience" id="target_audience" rows="3" required
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="My target audience includes..."></textarea>
                            <div class="mt-1 text-sm text-gray-500">
                                <span id="target_audience_count">0</span> / 1000 characters
                            </div>
                        </div>

                        <!-- Previous Experience -->
                        <div class="mb-6">
                            <label for="previous_experience" class="block text-sm font-medium text-gray-700">Previous Affiliate Experience (Optional)</label>
                            <textarea name="previous_experience" id="previous_experience" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="I have experience with..."></textarea>
                            <div class="mt-1 text-sm text-gray-500">
                                <span id="previous_experience_count">0</span> / 1000 characters
                            </div>
                        </div>

                        <!-- Expected Referrals -->
                        <div class="mb-6">
                            <label for="expected_monthly_referrals" class="block text-sm font-medium text-gray-700">Expected Monthly Referrals (Optional)</label>
                            <input type="number" name="expected_monthly_referrals" id="expected_monthly_referrals" min="1" max="10000"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mb-6">
                            <label class="flex items-start">
                                <input type="checkbox" name="terms_accepted" id="terms_accepted" required
                                       class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-600">
                                    I agree to the <a href="#" class="text-indigo-600 hover:text-indigo-500">Affiliate Terms and Conditions</a>
                                    and understand that my application will be reviewed within 2-3 business days.
                                </span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" id="submit-application-btn"
                                    class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Submit Application
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Character counters
        document.getElementById('marketing_plan').addEventListener('input', function() {
            document.getElementById('marketing_plan_count').textContent = this.value.length;
        });

        document.getElementById('target_audience').addEventListener('input', function() {
            document.getElementById('target_audience_count').textContent = this.value.length;
        });

        document.getElementById('previous_experience').addEventListener('input', function() {
            document.getElementById('previous_experience_count').textContent = this.value.length;
        });

        // Form submission
        document.getElementById('affiliate-application-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const button = document.getElementById('submit-application-btn');
            button.disabled = true;
            button.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Submitting...';
            
            fetch('/affiliate/application', {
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
                    window.location.href = '/affiliate/application/status';
                } else {
                    alert('Error: ' + (data.message || 'Failed to submit application'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error submitting application');
            })
            .finally(() => {
                button.disabled = false;
                button.innerHTML = '<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>Submit Application';
            });
        });
    </script>
</x-app-layout>


