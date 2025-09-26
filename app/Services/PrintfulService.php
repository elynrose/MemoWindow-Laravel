<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Exception;

/**
 * Printful API Service
 * 
 * Handles all interactions with the Printful API for product catalog,
 * order creation, status tracking, and fulfillment management.
 */
class PrintfulService
{
    private string $apiKey;
    private string $baseUrl;
    private string $storeId;

    public function __construct()
    {
        $this->apiKey = config('services.printful.api_key');
        $this->baseUrl = 'https://api.printful.com';
        $this->storeId = config('services.printful.store_id');
    }

    /**
     * Get all available products from your Printful store.
     * Uses file-based caching to avoid database packet size issues.
     * 
     * @return array
     */
    public function getProducts(): array
    {
        return cache()->store('file')->remember('printful_store_products', 3600, function () {
            try {
                $response = $this->makeRequest('GET', '/sync/products?store_id=' . $this->storeId);
                
                if ($response->successful()) {
                    $data = $response->json();
                    Log::info('Printful store products fetched successfully', [
                        'store_id' => $this->storeId,
                        'count' => count($data['result'] ?? [])
                    ]);
                    return $data['result'] ?? [];
                }
                
                Log::error('Printful API error getting store products', [
                    'store_id' => $this->storeId,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                
                return [];
            } catch (Exception $e) {
                Log::error('Printful service error getting store products', [
                    'store_id' => $this->storeId,
                    'error' => $e->getMessage()
                ]);
                return [];
            }
        });
    }

    /**
     * Get product variants for a specific sync product from your store.
     * 
     * @param int $syncProductId
     * @return array
     */
    public function getProductVariants(int $syncProductId): array
    {
        return Cache::remember("printful_sync_variants_{$syncProductId}", 3600, function () use ($syncProductId) {
            try {
                $response = $this->makeRequest('GET', "/sync/products/{$syncProductId}?store_id=" . $this->storeId);
                
                if ($response->successful()) {
                    $data = $response->json();
                    return $data['result']['sync_variants'] ?? [];
                }
                
                return [];
            } catch (Exception $e) {
                Log::error('Printful service error getting sync product variants', [
                    'sync_product_id' => $syncProductId,
                    'store_id' => $this->storeId,
                    'error' => $e->getMessage()
                ]);
                return [];
            }
        });
    }

    /**
     * Get specific product variant details.
     * 
     * @param int $variantId
     * @return array|null
     */
    public function getProductVariant(int $variantId): ?array
    {
        try {
            $response = $this->makeRequest('GET', "/products/variant/{$variantId}");
            
            if ($response->successful()) {
                $data = $response->json();
                return $data['result'] ?? null;
            }
            
            return null;
        } catch (Exception $e) {
            Log::error('Printful service error getting product variant', [
                'variant_id' => $variantId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Create a new order in Printful.
     * 
     * @param array $orderData
     * @return array|null
     */
    public function createOrder(array $orderData): ?array
    {
        try {
            $response = $this->makeRequest('POST', '/orders?store_id=' . $this->storeId, $orderData);
            
            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('Printful order created successfully', [
                    'printful_order_id' => $data['result']['id'] ?? null,
                    'status' => $data['result']['status'] ?? null
                ]);
                
                return $data['result'] ?? null;
            }
            
            Log::error('Printful order creation failed', [
                'status' => $response->status(),
                'response' => $response->body(),
                'order_data' => $orderData
            ]);
            
            return null;
        } catch (Exception $e) {
            Log::error('Printful service error creating order', [
                'error' => $e->getMessage(),
                'order_data' => $orderData
            ]);
            return null;
        }
    }

    /**
     * Get order status from Printful.
     * 
     * @param string $printfulOrderId
     * @return array|null
     */
    public function getOrderStatus(string $printfulOrderId): ?array
    {
        try {
            $response = $this->makeRequest('GET', "/orders/{$printfulOrderId}?store_id=" . $this->storeId);
            
            if ($response->successful()) {
                $data = $response->json();
                return $data['result'] ?? null;
            }
            
            return null;
        } catch (Exception $e) {
            Log::error('Printful service error getting order status', [
                'printful_order_id' => $printfulOrderId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Cancel an order in Printful.
     * 
     * @param string $printfulOrderId
     * @return bool
     */
    public function cancelOrder(string $printfulOrderId): bool
    {
        try {
            $response = $this->makeRequest('DELETE', "/orders/{$printfulOrderId}?store_id=" . $this->storeId);
            
            if ($response->successful()) {
                Log::info('Printful order cancelled', [
                    'printful_order_id' => $printfulOrderId
                ]);
                return true;
            }
            
            return false;
        } catch (Exception $e) {
            Log::error('Printful service error cancelling order', [
                'printful_order_id' => $printfulOrderId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Upload file to Printful for print jobs.
     * 
     * @param string $fileUrl
     * @param string $fileName
     * @return array|null
     */
    public function uploadFile(string $fileUrl, string $fileName): ?array
    {
        try {
            $response = $this->makeRequest('POST', '/files', [
                'type' => 'default',
                'url' => $fileUrl,
                'filename' => $fileName
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                return $data['result'] ?? null;
            }
            
            return null;
        } catch (Exception $e) {
            Log::error('Printful service error uploading file', [
                'file_url' => $fileUrl,
                'file_name' => $fileName,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get shipping rates for an order.
     * 
     * @param array $orderData
     * @return array
     */
    public function getShippingRates(array $orderData): array
    {
        try {
            $response = $this->makeRequest('POST', '/shipping/rates', $orderData);
            
            if ($response->successful()) {
                $data = $response->json();
                return $data['result'] ?? [];
            }
            
            return [];
        } catch (Exception $e) {
            Log::error('Printful service error getting shipping rates', [
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Format order data for Printful API.
     * 
     * @param array $orderDetails
     * @return array
     */
    public function formatOrderData(array $orderDetails): array
    {
        return [
            'recipient' => [
                'name' => $orderDetails['customer_name'],
                'email' => $orderDetails['customer_email'],
                'address1' => $orderDetails['shipping_address']['address1'],
                'address2' => $orderDetails['shipping_address']['address2'] ?? '',
                'city' => $orderDetails['shipping_address']['city'],
                'state_code' => $orderDetails['shipping_address']['state'],
                'country_code' => $orderDetails['shipping_address']['country'],
                'zip' => $orderDetails['shipping_address']['zip'],
                'phone' => $orderDetails['shipping_address']['phone'] ?? ''
            ],
            'items' => [
                [
                    'variant_id' => (int) $orderDetails['product_variant_id'],
                    'quantity' => $orderDetails['quantity'],
                    'files' => [
                        [
                            'url' => $orderDetails['waveform_url']
                        ]
                    ]
                ]
            ],
            'retail_costs' => [
                'currency' => strtoupper($orderDetails['currency']),
                'subtotal' => $orderDetails['unit_price'] / 100, // Convert cents to dollars
                'discount' => 0,
                'shipping' => 0, // Will be calculated
                'tax' => 0
            ]
        ];
    }

    /**
     * Make HTTP request to Printful API.
     * 
     * @param string $method
     * @param string $endpoint
     * @param array|null $data
     * @return \Illuminate\Http\Client\Response
     */
    private function makeRequest(string $method, string $endpoint, ?array $data = null)
    {
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $request = Http::withHeaders($headers)
            ->timeout(30)
            ->retry(3, 1000);

        $url = $this->baseUrl . $endpoint;

        return match (strtoupper($method)) {
            'GET' => $request->get($url),
            'POST' => $request->post($url, $data),
            'PUT' => $request->put($url, $data),
            'DELETE' => $request->delete($url),
            default => throw new Exception("Unsupported HTTP method: {$method}")
        };
    }

    /**
     * Get frame products specifically for waveform printing from your store.
     * 
     * @return array
     */
    public function getFrameProducts(): array
    {
        return cache()->store('file')->remember('printful_frame_products', 3600, function () {
            $allProducts = $this->getProducts();
            
            // If no products available, return empty array
            if (empty($allProducts)) {
                Log::warning('No products found in Printful store');
                return [];
            }
            
            // Since sync products are already in your store and suitable for printing,
            // return all of them. You can add filtering logic here if needed.
            // For now, assuming all products in your store are suitable for waveform printing.
            
            Log::info('Store products retrieved for waveform printing', [
                'store_id' => $this->storeId,
                'total_products' => count($allProducts)
            ]);
            
            return array_values($allProducts); // Reset array keys
        });
    }
}
