<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Memory;
use App\Services\PrintfulService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Exception;

/**
 * Order Controller
 * 
 * Handles the complete e-commerce workflow for MemoWindow print orders:
 * - Product catalog display
 * - Cart management 
 * - Stripe checkout
 * - Order processing and fulfillment
 */
class OrderController extends Controller
{
    private PrintfulService $printfulService;

    public function __construct(PrintfulService $printfulService)
    {
        $this->printfulService = $printfulService;
        
        // Set Stripe API key
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Display the product catalog for a specific memory.
     */
    public function catalog(Memory $memory)
    {
        // Ensure user owns this memory
        if ($memory->firebase_uid !== Auth::user()->firebase_uid) {
            abort(403, 'You can only order prints of your own memories.');
        }

        // Get available frame products from Printful
        $products = $this->printfulService->getFrameProducts();
        
        // Get variants for each product with pricing and proper image URLs
        $productData = [];
        foreach ($products as $product) {
            $variants = $this->printfulService->getProductVariants($product['id']);
            
            if (!empty($variants)) {
                // Process variants to ensure proper image URLs are available
                $processedVariants = [];
                foreach ($variants as $variant) {
                    $variantData = $variant;
                    
                    // Add image URLs for display
                    $variantData['image_url'] = null;
                    $variantData['thumbnail_url'] = null;
                    
                    // Get image from variant files (preview images)
                    if (!empty($variant['files'])) {
                        foreach ($variant['files'] as $file) {
                            if ($file['type'] === 'preview' && !empty($file['preview_url'])) {
                                $variantData['image_url'] = $file['preview_url'];
                                $variantData['thumbnail_url'] = $file['thumbnail_url'] ?? $file['preview_url'];
                                break;
                            }
                        }
                        
                        // Fallback to first file if no preview found
                        if (!$variantData['image_url'] && !empty($variant['files'][0]['preview_url'])) {
                            $variantData['image_url'] = $variant['files'][0]['preview_url'];
                            $variantData['thumbnail_url'] = $variant['files'][0]['thumbnail_url'] ?? $variant['files'][0]['preview_url'];
                        }
                    }
                    
                    // Fallback to product thumbnail if no variant images
                    if (!$variantData['image_url'] && !empty($product['thumbnail_url'])) {
                        $variantData['image_url'] = $product['thumbnail_url'];
                        $variantData['thumbnail_url'] = $product['thumbnail_url'];
                    }
                    
                    $processedVariants[] = $variantData;
                }
                
                $productData[] = [
                    'product' => array_merge($product, [
                        'image_url' => $product['thumbnail_url'] ?? null,
                        'thumbnail_url' => $product['thumbnail_url'] ?? null
                    ]),
                    'variants' => $processedVariants
                ];
            }
        }

        // Return JSON for AJAX requests
        if (request()->wantsJson() || request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'memory' => [
                    'id' => $memory->id,
                    'title' => $memory->title,
                    'image_url' => $memory->image_url
                ],
                'products' => $productData
            ]);
        }

        return view('orders.catalog', [
            'memory' => $memory,
            'products' => $productData
        ]);
    }

    /**
     * Create Stripe checkout session for an order.
     */
    public function checkout(Request $request, Memory $memory)
    {
        // Ensure user owns this memory
        if ($memory->firebase_uid !== Auth::user()->firebase_uid) {
            abort(403, 'You can only order prints of your own memories.');
        }

        $validated = $request->validate([
            'product_variant_id' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:10',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
        ]);

        try {
            // Get product variant details from sync products
            $variant = $this->getSyncProductVariant($validated['product_variant_id']);
            
            if (!$variant) {
                return back()->withErrors(['product_variant_id' => 'Invalid product variant selected.']);
            }

            // Calculate pricing
            $unitPrice = (int) ($variant['retail_price'] * 100); // Convert to cents
            $totalAmount = $unitPrice * $validated['quantity'];

            // Create Stripe checkout session
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $variant['product']['name'] . ' - ' . $variant['name'],
                            'description' => "Custom waveform art print of \"{$memory->title}\"",
                            // Note: Local images can't be displayed in Stripe checkout
                            // 'images' => [$memory->image_url], 
                        ],
                        'unit_amount' => $unitPrice,
                    ],
                    'quantity' => $validated['quantity'],
                ]],
                'mode' => 'payment',
                'success_url' => route('orders.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('orders.catalog', $memory),
                'metadata' => [
                    'memory_id' => $memory->id,
                    'firebase_uid' => Auth::user()->firebase_uid,
                    'product_variant_id' => $validated['product_variant_id'],
                    'quantity' => $validated['quantity'],
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                ],
                'shipping_address_collection' => [
                    'allowed_countries' => ['US', 'CA', 'GB', 'AU', 'DE', 'FR', 'ES', 'IT'], // Add more as needed
                ],
                'customer_email' => $validated['customer_email'],
            ]);

            // Store pending order in database
            $order = Order::create([
                'firebase_uid' => Auth::user()->firebase_uid,
                'memory_id' => $memory->id,
                'stripe_payment_intent_id' => 'pending_' . $session->id,
                'stripe_session_id' => $session->id,
                'product_variant_id' => $validated['product_variant_id'],
                'product_name' => $variant['product']['name'] . ' - ' . $variant['name'],
                'product_size' => $variant['name'],
                'quantity' => $validated['quantity'],
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'currency' => 'usd',
                'status' => 'pending',
                'payment_status' => 'pending',
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
            ]);

            Log::info('Order created and Stripe session initiated', [
                'order_id' => $order->id,
                'stripe_session_id' => $session->id,
                'memory_id' => $memory->id
            ]);

            // Redirect to Stripe checkout
            return redirect($session->url);

        } catch (Exception $e) {
            Log::error('Checkout creation failed', [
                'memory_id' => $memory->id,
                'user_id' => Auth::user()->firebase_uid,
                'error' => $e->getMessage()
            ]);

            return back()->withErrors(['checkout' => 'Failed to create checkout session. Please try again.']);
        }
    }

    /**
     * Handle successful payment and process order.
     */
    public function success(Request $request)
    {
        // Log immediately when method is called
        Log::info('SUCCESS METHOD CALLED', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'all_params' => $request->all()
        ]);
        
        $sessionId = $request->get('session_id');
        
        // Debug logging
        Log::info('Orders success route accessed', [
            'session_id' => $sessionId,
            'all_params' => $request->all(),
            'url' => $request->fullUrl()
        ]);
        
        if (!$sessionId) {
            Log::error('No session_id provided in success route');
            abort(400, 'Invalid checkout session.');
        }

        try {
            // Retrieve Stripe session
            $session = Session::retrieve($sessionId);
            
            if ($session->payment_status !== 'paid') {
                Log::warning('Payment not completed', [
                    'session_id' => $sessionId,
                    'payment_status' => $session->payment_status
                ]);
                return view('orders.success', ['order' => null, 'error' => 'Payment was not completed successfully.']);
            }

            // Find and update order
            $order = Order::where('stripe_session_id', $sessionId)->first();
            
            if (!$order) {
                Log::error('Order not found for successful payment', [
                    'stripe_session_id' => $sessionId
                ]);
                
                return view('orders.success', ['order' => null, 'error' => 'Order not found.']);
            }

            // Update order with payment details
            $order->update([
                'stripe_payment_intent_id' => $session->payment_intent,
                'payment_status' => 'paid',
                'status' => 'paid',
                'shipping_address' => $session->shipping_details ? [
                    'name' => $session->shipping_details['name'],
                    'address1' => $session->shipping_details['address']['line1'],
                    'address2' => $session->shipping_details['address']['line2'],
                    'city' => $session->shipping_details['address']['city'],
                    'state' => $session->shipping_details['address']['state'],
                    'zip' => $session->shipping_details['address']['postal_code'],
                    'country' => $session->shipping_details['address']['country'],
                ] : null,
                'stripe_metadata' => $session->metadata,
            ]);

            // Process the order with Printful (queue job in production)
            $this->processPrintfulOrder($order);

            Log::info('Order payment completed successfully', [
                'order_id' => $order->id,
                'stripe_payment_intent' => $session->payment_intent
            ]);

            return view('orders.success', ['order' => $order]);

        } catch (Exception $e) {
            Log::error('Order success handling failed', [
                'stripe_session_id' => $sessionId,
                'error' => $e->getMessage()
            ]);

            return view('orders.success', ['order' => null, 'error' => 'There was an issue processing your order. Please contact support.']);
        }
    }

    /**
     * Show user's order history.
     */
    public function index()
    {
        $orders = Order::where('firebase_uid', Auth::user()->firebase_uid)
            ->with('memory')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', ['orders' => $orders]);
    }

    /**
     * Show specific order details.
     */
    public function show(Order $order)
    {
        // Ensure user owns this order
        if ($order->firebase_uid !== Auth::user()->firebase_uid) {
            abort(403);
        }

        // Get latest status from Printful if available
        if ($order->printful_order_id) {
            $printfulStatus = $this->printfulService->getOrderStatus($order->printful_order_id);
            
            if ($printfulStatus) {
                $this->updateOrderFromPrintful($order, $printfulStatus);
            }
        }

        return view('orders.show', ['order' => $order->load('memory')]);
    }

    /**
     * Process order with Printful after payment confirmation.
     */
    private function processPrintfulOrder(Order $order): void
    {
        try {
            $order->update(['status' => 'processing']);

            // Prepare order data for Printful
            $orderData = $this->printfulService->formatOrderData([
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'shipping_address' => $order->shipping_address,
                'product_variant_id' => $order->product_variant_id,
                'quantity' => $order->quantity,
                'unit_price' => $order->unit_price,
                'currency' => $order->currency,
                'waveform_url' => $order->memory->image_url, // Waveform image URL
            ]);

            // Create order in Printful
            $printfulOrder = $this->printfulService->createOrder($orderData);

            if ($printfulOrder) {
                $order->update([
                    'printful_order_id' => $printfulOrder['id'],
                    'printful_response' => $printfulOrder,
                ]);

                Log::info('Printful order created successfully', [
                    'order_id' => $order->id,
                    'printful_order_id' => $printfulOrder['id']
                ]);
            } else {
                Log::error('Failed to create Printful order', [
                    'order_id' => $order->id
                ]);
                
                $order->update(['status' => 'failed']);
            }

        } catch (Exception $e) {
            Log::error('Printful order processing failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            
            $order->update(['status' => 'failed']);
        }
    }

    /**
     * Update order status based on Printful data.
     */
    private function updateOrderFromPrintful(Order $order, array $printfulData): void
    {
        $printfulStatus = $printfulData['status'] ?? '';
        
        $statusMapping = [
            'draft' => 'processing',
            'pending' => 'processing', 
            'failed' => 'failed',
            'canceled' => 'cancelled',
            'onhold' => 'processing',
            'inprocess' => 'processing',
            'fulfilled' => 'shipped',
        ];

        if (isset($statusMapping[$printfulStatus])) {
            $newStatus = $statusMapping[$printfulStatus];
            
            $updateData = [
                'status' => $newStatus,
                'printful_response' => $printfulData,
            ];

            // Add tracking information if available
            if ($newStatus === 'shipped' && isset($printfulData['shipments'][0])) {
                $shipment = $printfulData['shipments'][0];
                $updateData['tracking_number'] = $shipment['tracking_number'] ?? null;
                $updateData['tracking_url'] = $shipment['tracking_url'] ?? null;
                $updateData['shipped_at'] = now();
            }

            $order->update($updateData);
        }
    }
    
    /**
     * Get sync product variant details for checkout.
     */
    private function getSyncProductVariant($variantId): ?array
    {
        try {
            // Get all store products
            $products = $this->printfulService->getFrameProducts();
            
            // Search through all products and their variants
            foreach ($products as $product) {
                $variants = $this->printfulService->getProductVariants($product['id']);
                
                foreach ($variants as $variant) {
                    if ($variant['id'] == $variantId) {
                        // Return variant data in the expected format
                        return [
                            'id' => $variant['id'],
                            'name' => $variant['name'],
                            'retail_price' => $variant['retail_price'],
                            'product' => [
                                'name' => $product['name'],
                                'id' => $product['id']
                            ]
                        ];
                    }
                }
            }
            
            return null;
        } catch (Exception $e) {
            Log::error('Error getting sync product variant', [
                'variant_id' => $variantId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Cancel an order (user-facing).
     */
    public function cancelOrder(Request $request, Order $order)
    {
        // Ensure user owns this order
        if ($order->firebase_uid !== Auth::user()->firebase_uid) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 403);
        }

        // Check if order can be cancelled
        if ($order->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Order is already cancelled',
            ], 400);
        }

        if ($order->status === 'shipped' || $order->status === 'delivered') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel order that has been shipped',
            ], 400);
        }

        try {
            // Update order status
            $order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $request->reason ?? 'Cancelled by customer',
            ]);

            // Process refund if payment was made
            if ($order->stripe_payment_intent_id) {
                $this->processRefund($order);
            }

            // Cancel Printful order if it exists
            if ($order->printful_order_id) {
                $this->cancelPrintfulOrder($order);
            }

            Log::info('Order cancelled by customer', [
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'reason' => $request->reason,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Order cancellation failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel order. Please contact support.',
            ], 500);
        }
    }

    /**
     * Cancel an order (admin only).
     */
    public function cancel(Request $request, Order $order)
    {
        // Check if user is admin
        if (!Auth::user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 403);
        }

        // Check if order can be cancelled
        if ($order->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Order is already cancelled',
            ], 400);
        }

        if ($order->status === 'shipped' || $order->status === 'delivered') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel order that has been shipped',
            ], 400);
        }

        try {
            // Update order status
            $order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $request->reason ?? 'Cancelled by admin',
            ]);

            // Process refund if payment was made
            if ($order->stripe_payment_intent_id) {
                $this->processRefund($order);
            }

            // Cancel Printful order if it exists
            if ($order->printful_order_id) {
                $this->cancelPrintfulOrder($order);
            }

            Log::info('Order cancelled by admin', [
                'order_id' => $order->id,
                'admin_id' => Auth::id(),
                'reason' => $request->reason,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully',
                'data' => $order->fresh(),
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to cancel order', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'admin_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel order: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process refund for cancelled order.
     */
    private function processRefund(Order $order)
    {
        try {
            $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
            
            // Create refund
            $refund = $stripe->refunds->create([
                'payment_intent' => $order->stripe_payment_intent_id,
                'amount' => $order->total_amount,
                'reason' => 'requested_by_customer',
            ]);

            // Update order with refund information
            $order->update([
                'refund_id' => $refund->id,
                'refund_amount' => $refund->amount,
                'refund_status' => $refund->status,
            ]);

            Log::info('Refund processed for cancelled order', [
                'order_id' => $order->id,
                'refund_id' => $refund->id,
                'amount' => $refund->amount,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to process refund', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
            
            // Don't throw exception - order cancellation should still succeed
        }
    }

    /**
     * Cancel Printful order.
     */
    private function cancelPrintfulOrder(Order $order)
    {
        try {
            $this->printfulService->cancelOrder($order->printful_order_id);
            
            Log::info('Printful order cancelled', [
                'order_id' => $order->id,
                'printful_order_id' => $order->printful_order_id,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to cancel Printful order', [
                'order_id' => $order->id,
                'printful_order_id' => $order->printful_order_id,
                'error' => $e->getMessage(),
            ]);
            
            // Don't throw exception - order cancellation should still succeed
        }
    }
}
