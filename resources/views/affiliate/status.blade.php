<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🤝 Affiliate Application Status
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Application Status Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Application Status</h3>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $application->getStatusColor() }}">
                            {{ $application->getStatusText() }}
                        </span>
                    </div>

                    @if($application->status === 'pending')
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">Application Under Review</h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>Your application has been submitted and is currently under review. We typically review applications within 2-3 business days.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($application->status === 'approved')
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800">Application Approved!</h3>
                                    <div class="mt-2 text-sm text-green-700">
                                        <p>Congratulations! Your affiliate application has been approved. You can now start promoting MemoWindow and earning commissions.</p>
                                        <div class="mt-2">
                                            <a href="{{ route('affiliate.dashboard') }}" class="font-medium text-green-800 hover:text-green-900">
                                                Go to Affiliate Dashboard →
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($application->status === 'rejected')
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Application Not Approved</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <p>Unfortunately, your affiliate application was not approved at this time. You can reapply in the future.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Application Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Application Details</h4>
                            <dl class="space-y-2">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Submitted</dt>
                                    <dd class="text-sm text-gray-900">{{ $application->created_at->format('M d, Y \a\t g:i A') }}</dd>
                                </div>
                                @if($application->business_name)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Business Name</dt>
                                        <dd class="text-sm text-gray-900">{{ $application->business_name }}</dd>
                                    </div>
                                @endif
                                @if($application->website_url)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Website</dt>
                                        <dd class="text-sm text-gray-900">
                                            <a href="{{ $application->website_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-500">
                                                {{ $application->website_url }}
                                            </a>
                                        </dd>
                                    </div>
                                @endif
                                @if($application->social_media_handle)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Social Media</dt>
                                        <dd class="text-sm text-gray-900">{{ $application->social_media_handle }}</dd>
                                    </div>
                                @endif
                                @if($application->expected_monthly_referrals)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Expected Monthly Referrals</dt>
                                        <dd class="text-sm text-gray-900">{{ number_format($application->expected_monthly_referrals) }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Application Content</h4>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Marketing Plan</dt>
                                    <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md">{{ $application->marketing_plan }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Target Audience</dt>
                                    <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md">{{ $application->target_audience }}</dd>
                                </div>
                                @if($application->previous_experience)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Previous Experience</dt>
                                        <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md">{{ $application->previous_experience }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    @if($application->admin_notes)
                        <div class="mt-6">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Admin Notes</h4>
                            <div class="bg-gray-50 p-4 rounded-md">
                                <p class="text-sm text-gray-900">{{ $application->admin_notes }}</p>
                            </div>
                        </div>
                    @endif

                    @if($application->status === 'rejected')
                        <div class="mt-6 flex justify-end">
                            <a href="{{ route('affiliate.application.create') }}" 
                               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Reapply
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


