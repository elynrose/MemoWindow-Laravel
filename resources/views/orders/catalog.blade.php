<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Order Print - {{ $memory->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Memory Preview -->
                    <div class="mb-8 p-4 bg-blue-50 rounded-lg">
                        <div class="flex items-center">
                            <img src="{{ $memory->image_url }}" alt="Waveform Preview" class="w-24 h-24 rounded-lg object-cover mr-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $memory->title }}</h3>
                                <p class="text-gray-600">Your custom waveform will be printed on premium materials</p>
                            </div>
                        </div>
                    </div>

                    @if(count($products) > 0)
                        <!-- Products Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($products as $productData)
                                @php
                                    $product = $productData['product'];
                                    $variants = $productData['variants'];
                                    $cheapestVariant = collect($variants)->sortBy('retail_price')->first();
                                @endphp
                                
                                <div class="border rounded-lg p-4 hover:border-green-500 transition-colors">
                                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-48 object-cover rounded-lg mb-4">
                                    
                                    <h4 class="font-semibold text-gray-900 mb-2">{{ $product['name'] }}</h4>
                                    <p class="text-sm text-gray-600 mb-3">{{ $product['description'] ?? 'High-quality print material' }}</p>
                                    
                                    <div class="mb-3">
                                        <span class="text-lg font-bold text-gray-900">From ${{ $cheapestVariant['retail_price'] }}</span>
                                        <span class="text-sm text-gray-500 ml-2">{{ count($variants) }} size{{ count($variants) > 1 ? 's' : '' }} available</span>
                                    </div>
                                    
                                    <!-- Variants -->
                                    <div class="space-y-2">
                                        @foreach($variants as $variant)
                                            <form method="POST" action="{{ route('orders.checkout', $memory) }}" class="inline-block">
                                                @csrf
                                                <input type="hidden" name="product_variant_id" value="{{ $variant['id'] }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <input type="hidden" name="customer_name" value="{{ Auth::user()->name ?? '' }}">
                                                <input type="hidden" name="customer_email" value="{{ Auth::user()->email ?? '' }}">
                                                
                                                <button type="submit" 
                                                        onclick="return confirm('Order {{ $product['name'] }} - {{ $variant['name'] }} for ${{ $variant['retail_price'] }}?')"
                                                        class="w-full mb-2 px-3 py-2 text-sm border border-gray-300 rounded-md hover:border-green-500 hover:bg-green-50 transition-colors">
                                                    {{ $variant['name'] }} - ${{ $variant['retail_price'] }}
                                                </button>
                                            </form>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- No Products Available -->
                        <div class="text-center py-12">
                            <div class="text-gray-500 mb-4">
                                <svg class="w-16 h-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2M4 13h2m13-8V9a4 4 0 00-4-4H9a4 4 0 00-4 4v4h14z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">No Products Available</h3>
                            <p class="text-gray-600 mb-4">We're currently updating our product catalog. Please check back soon!</p>
                            <a href="{{ route('memories.show', $memory) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                                Back to Memory
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
