<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - MemoWindow</title>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css'])
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎵</text></svg>">
</head>
<body class="bg-gradient-to-br from-green-50 via-blue-50 to-purple-50 min-h-screen">
    
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="text-2xl">🎵</div>
                    <div>
                        <h1 class="text-lg font-semibold text-gray-900">MemoWindow</h1>
                        <p class="text-sm text-gray-600">Voice memories as waveform art</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        ✅ Order Complete
                    </span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-8 sm:py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Success Message -->
            <div class="text-center mb-8">
                @if(isset($error))
                    <div class="text-6xl mb-4">⚠️</div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-red-600 mb-4">
                        Order Issue
                    </h2>
                    <p class="text-lg text-gray-600">
                        {{ $error }}
                    </p>
                @else
                    <div class="text-6xl mb-4">🎉</div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                        Order Successful!
                    </h2>
                    <p class="text-lg text-gray-600">
                        Thank you for your purchase! Your waveform art print is being processed.
                    </p>
                @endif
            </div>

            <!-- Order Details -->
            <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    📋 Order Details
                </h3>
                
                @if(isset($order))
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600">Order ID</span>
                            <span class="font-medium">#{{ $order->id }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600">Product</span>
                            <span class="font-medium text-right">{{ $order->product_name }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600">Memory Title</span>
                            <span class="font-medium">{{ $order->memory->title ?? 'N/A' }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600">Quantity</span>
                            <span class="font-medium">{{ $order->quantity }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600">Total Amount</span>
                            <span class="font-bold text-green-600">${{ number_format($order->total_amount / 100, 2) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600">Status</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                @else
                    <div class="text-center text-gray-600">
                        <p>Order details are being processed...</p>
                    </div>
                @endif
            </div>

            <!-- What's Next -->
            <div class="bg-blue-50 rounded-xl p-6 mb-8">
                <h3 class="text-lg font-semibold text-blue-900 mb-4 flex items-center">
                    ⏭️ What's Next?
                </h3>
                <div class="space-y-3 text-blue-800">
                    <div class="flex items-start">
                        <div class="text-sm mr-3 mt-0.5">1️⃣</div>
                        <div>
                            <p class="font-medium">Order Processing</p>
                            <p class="text-sm">Your order has been sent to our printing partner (Printful) for production.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-sm mr-3 mt-0.5">2️⃣</div>
                        <div>
                            <p class="font-medium">Production & Shipping</p>
                            <p class="text-sm">Your custom waveform print will be created and shipped to your address.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-sm mr-3 mt-0.5">3️⃣</div>
                        <div>
                            <p class="font-medium">Tracking Information</p>
                            <p class="text-sm">You'll receive tracking details via email once your order ships.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @auth
                    <a href="{{ route('orders.index') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 transition-colors">
                        📋 View All Orders
                    </a>
                @endauth
                
                <a href="{{ route('welcome') }}" 
                   class="inline-flex items-center justify-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 transition-colors">
                    🎵 Create Another Memory
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center text-sm text-gray-600">
                <p>Made with ❤️ by <strong>MemoWindow</strong> • Preserving precious voice memories as art</p>
                <p class="mt-2">
                    Questions about your order? <a href="mailto:support@memowindow.com" class="text-blue-600 hover:text-blue-800 transition-colors">Contact Support</a>
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
