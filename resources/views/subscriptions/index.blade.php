<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Subscription Plans') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-8 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl shadow-sm animate-slide-up">
                    <div class="flex items-center">
                        <span class="text-green-500 mr-3">✅</span>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl shadow-sm animate-slide-up">
                    <div class="flex items-center">
                        <span class="text-red-500 mr-3">❌</span>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Current Subscription Status -->
            @if($currentSubscription)
                <div class="card gradient-success mb-8 animate-slide-up">
                    <div class="p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-2xl font-bold mb-2">Current Plan: {{ $currentSubscription->plan_name }}</h3>
                                <p class="text-lg text-white/90 mb-2">
                                    @if($currentSubscription->unlimited_memories)
                                        Unlimited memories
                                    @else
                                        {{ $currentSubscription->remaining_memories }} memories remaining this month
                                    @endif
                                </p>
                                <p class="text-sm text-white/80">
                                    Next billing: {{ $currentSubscription->current_period_end->format('M j, Y') }}
                                </p>
                            </div>
                            <div>
                                <button id="cancelSubscriptionBtn" 
                                        data-subscription-id="{{ $currentSubscription->id }}"
                                        class="btn btn-danger">
                                    Cancel Subscription
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Subscription Plans -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($plans as $planKey => $plan)
                    <div class="card hover-lift animate-slide-up {{ $planKey === 'premium' ? 'ring-2 ring-blue-500 transform scale-105' : '' }}">
                        @if($planKey === 'premium')
                            <div class="bg-blue-500 text-white text-center py-2 font-semibold">
                                Most Popular
                            </div>
                        @endif
                        
                        <div class="card-header">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan['name'] }}</h3>
                            
                            <div class="mb-4">
                                @if($plan['price_monthly'] == 0)
                                    <span class="text-4xl font-bold text-gray-900">Free</span>
                                @else
                                    <span class="text-4xl font-bold text-gray-900">
                                        ${{ number_format($plan['price_monthly'] / 100, 2) }}
                                    </span>
                                    <span class="text-gray-600">/month</span>
                                @endif
                            </div>

                            <div class="mb-6">
                                <p class="text-gray-600 mb-2">
                                    @if(isset($plan['unlimited_memories']) && $plan['unlimited_memories'])
                                        Unlimited memories
                                    @else
                                        Up to {{ $plan['max_memories_per_month'] }} memories per month
                                    @endif
                                </p>
                                <p class="text-gray-600">
                                    {{ $plan['max_audio_length_seconds'] }} second audio limit
                                </p>
                            </div>
                        </div>

                        <div class="card-body">
                            <ul class="space-y-3 mb-6">
                                @foreach($plan['features'] as $feature)
                                    <li class="flex items-center">
                                        <span class="text-green-500 mr-3 text-lg">✓</span>
                                        <span class="text-gray-700">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="card-footer">
                            @if($planKey === 'basic')
                                <div class="text-center">
                                    <span class="text-gray-500">Current Plan</span>
                                </div>
                            @else
                                <div class="space-y-2">
                                    <button onclick="subscribe('{{ $planKey }}', 'monthly')" 
                                            class="btn btn-primary w-full">
                                        Monthly
                                    </button>
                                    @if($plan['price_yearly'])
                                        <button onclick="subscribe('{{ $planKey }}', 'yearly')" 
                                                class="btn btn-success w-full">
                                            Yearly (Save 20%)
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Features Comparison -->
            <div class="card mt-12 animate-slide-up">
                <div class="card-header">
                    <h3 class="text-2xl font-bold text-gray-900 text-center">Feature Comparison</h3>
                </div>
                <div class="card-body">
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-3 px-4 font-semibold">Features</th>
                                <th class="text-center py-3 px-4 font-semibold">Basic</th>
                                <th class="text-center py-3 px-4 font-semibold">Premium</th>
                                <th class="text-center py-3 px-4 font-semibold">Pro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="py-3 px-4">Memories per month</td>
                                <td class="text-center py-3 px-4">5</td>
                                <td class="text-center py-3 px-4">50</td>
                                <td class="text-center py-3 px-4">Unlimited</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 px-4">Audio length limit</td>
                                <td class="text-center py-3 px-4">60 seconds</td>
                                <td class="text-center py-3 px-4">5 minutes</td>
                                <td class="text-center py-3 px-4">10 minutes</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 px-4">Waveform quality</td>
                                <td class="text-center py-3 px-4">Basic</td>
                                <td class="text-center py-3 px-4">High</td>
                                <td class="text-center py-3 px-4">Premium</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 px-4">Custom URLs</td>
                                <td class="text-center py-3 px-4">❌</td>
                                <td class="text-center py-3 px-4">✅</td>
                                <td class="text-center py-3 px-4">✅</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 px-4">Voice cloning</td>
                                <td class="text-center py-3 px-4">❌</td>
                                <td class="text-center py-3 px-4">❌</td>
                                <td class="text-center py-3 px-4">✅</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 px-4">API access</td>
                                <td class="text-center py-3 px-4">❌</td>
                                <td class="text-center py-3 px-4">❌</td>
                                <td class="text-center py-3 px-4">✅</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4">Support</td>
                                <td class="text-center py-3 px-4">Community</td>
                                <td class="text-center py-3 px-4">Priority</td>
                                <td class="text-center py-3 px-4">Priority</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function subscribe(plan, billingCycle) {
            // Show loading state
            const button = event.target;
            const originalText = button.textContent;
            button.textContent = 'Processing...';
            button.disabled = true;

            fetch('{{ route("subscriptions.checkout") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    plan: plan,
                    billing_cycle: billingCycle
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.checkout_url) {
                        // Real Stripe checkout
                        window.location.href = data.checkout_url;
                    } else if (data.redirect_url) {
                        // Demo subscription
                        alert(data.message);
                        window.location.href = data.redirect_url;
                    }
                } else {
                    alert(data.message || 'Failed to create checkout session');
                    button.textContent = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                button.textContent = originalText;
                button.disabled = false;
            });
        }

        // Cancel subscription
        document.getElementById('cancelSubscriptionBtn')?.addEventListener('click', function() {
            if (!confirm('Are you sure you want to cancel your subscription? You will lose access to premium features at the end of your billing period.')) {
                return;
            }

            const subscriptionId = this.dataset.subscriptionId;
            const button = this;
            const originalText = button.textContent;
            
            button.textContent = 'Cancelling...';
            button.disabled = true;

            fetch('{{ route("subscriptions.cancel") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    subscription_id: subscriptionId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to cancel subscription');
                    button.textContent = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                button.textContent = originalText;
                button.disabled = false;
            });
        });
    </script>
</x-app-layout>
