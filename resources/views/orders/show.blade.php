<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Order Information -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Order Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Order ID</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $order->id }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <span class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                       ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                        'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                                <p class="mt-1 text-sm text-gray-900">${{ number_format($order->total_amount, 2) }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Order Date</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $order->created_at->format('M j, Y g:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Memory Information -->
                    @if($order->memory)
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Memory Details</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Memory Information -->
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Memory Title</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->memory->title }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Memory ID</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->memory->id }}</p>
                                    </div>
                                    @if($order->memory->description)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Description</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->memory->description }}</p>
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- Memory Image -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Generated Memory Image</label>
                                    @if($order->memory->image_url)
                                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                                            <img src="{{ $order->memory->image_url }}" 
                                                 alt="Memory waveform for {{ $order->memory->title }}" 
                                                 class="w-full h-auto max-w-md mx-auto"
                                                 style="max-height: 300px; object-fit: contain;">
                                        </div>
                                        <p class="mt-2 text-xs text-gray-500 text-center">Custom waveform generated from your memory</p>
                                    @else
                                        <div class="border border-gray-200 rounded-lg p-8 text-center bg-gray-100">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <p class="mt-2 text-sm text-gray-500">No image available</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Product Information -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Ordered Product</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Product Details -->
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Product Name</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->product_name }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Size</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->product_size }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->quantity }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Unit Price</label>
                                        <p class="mt-1 text-sm text-gray-900">${{ number_format($order->unit_price / 100, 2) }}</p>
                                    </div>
                                </div>
                                
                                <!-- Product Image -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Product Preview</label>
                                    <div class="border border-gray-200 rounded-lg overflow-hidden bg-white">
                                        @php
                                            // Try to get the Printful variant image
                                            $variantImage = null;
                                            try {
                                                $printfulService = app(\App\Services\PrintfulService::class);
                                                $products = $printfulService->getFrameProducts();
                                                foreach ($products as $product) {
                                                    $variants = $printfulService->getProductVariants($product['id']);
                                                    foreach ($variants as $variant) {
                                                        if ($variant['id'] == $order->product_variant_id) {
                                                            $variantImage = $variant['image'] ?? null;
                                                            break 2;
                                                        }
                                                    }
                                                }
                                            } catch (\Exception $e) {
                                                // Silently fail if Printful service is not available
                                            }
                                        @endphp
                                        
                                        @if($variantImage)
                                            <img src="{{ $variantImage }}" 
                                                 alt="{{ $order->product_name }}" 
                                                 class="w-full h-auto max-w-md mx-auto"
                                                 style="max-height: 300px; object-fit: contain;">
                                        @else
                                            <div class="p-8 text-center">
                                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <p class="mt-2 text-sm text-gray-500">{{ $order->product_name }}</p>
                                                <p class="text-xs text-gray-400">Product image not available</p>
                                            </div>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-xs text-gray-500 text-center">Printful product variant</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Information -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Shipping Information</h3>
                        
                        @if($order->status === 'pending' && str_starts_with($order->stripe_payment_intent_id, 'pending_'))
                            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-yellow-800">Payment Pending</h3>
                                        <div class="mt-2 text-sm text-yellow-700">
                                            <p>Shipping information will be collected during checkout and displayed here once payment is completed.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif($order->shipping_address)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @if($order->recipient_name)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Recipient Name</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->recipient_name }}</p>
                                    </div>
                                @endif
                                @if($order->recipient_email)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Email</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->recipient_email }}</p>
                                    </div>
                                @endif
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Address</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $order->shipping_address['address1'] ?? '' }}</p>
                                    @if(isset($order->shipping_address['address2']) && $order->shipping_address['address2'])
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->shipping_address['address2'] }}</p>
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">City</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $order->shipping_address['city'] ?? '' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">State</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $order->shipping_address['state'] ?? '' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">ZIP Code</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $order->shipping_address['zip'] ?? '' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Country</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $order->shipping_address['country'] ?? '' }}</p>
                                </div>
                                @if(isset($order->shipping_address['phone']) && $order->shipping_address['phone'])
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $order->shipping_address['phone'] }}</p>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="bg-gray-50 border border-gray-200 rounded-md p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-gray-800">No Shipping Information</h3>
                                        <div class="mt-2 text-sm text-gray-700">
                                            <p>Shipping information is collected during the Stripe checkout process and will be displayed here once the order is completed.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Printful Information -->
                    @if($order->printful_order_id)
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Printful Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Printful Order ID</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $order->printful_order_id }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Printful Status</label>
                                <span class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($order->printful_status === 'fulfilled') bg-green-100 text-green-800
                                    @elseif($order->printful_status === 'failed') bg-red-100 text-red-800
                                    @elseif($order->printful_status === 'canceled') bg-gray-100 text-gray-800
                                    @elseif($order->printful_status === 'inprocess') bg-blue-100 text-blue-800
                                    @elseif($order->printful_status === 'onhold') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($order->printful_status ?? 'Unknown') }}
                                </span>
                            </div>
                            @if($order->tracking_number)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tracking Number</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $order->tracking_number }}</p>
                            </div>
                            @endif
                            @if($order->tracking_url)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tracking URL</label>
                                <a href="{{ $order->tracking_url }}" target="_blank" class="mt-1 text-sm text-blue-600 hover:text-blue-800">
                                    Track Package
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex justify-between items-center">
                        <a href="{{ route('orders.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Orders
                        </a>
                        
                        @if($order->status !== 'cancelled' && $order->printful_status !== 'fulfilled')
                        <button onclick="cancelOrder({{ $order->id }})" 
                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Cancel Order
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cancelOrder(orderId) {
            if (confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    alert('CSRF token not found. Please refresh the page and try again.');
                    return;
                }
                
                fetch(`/orders/${orderId}/cancel`, {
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
                        const data = await response.json();
                        if (data.success) {
                            alert('Order cancelled successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Unknown error'));
                        }
                    } else {
                        const errorData = await response.json();
                        alert('Error: ' + (errorData.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while cancelling the order: ' + error.message);
                });
            }
        }
    </script>
</x-app-layout>
