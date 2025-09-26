<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Memory;
use App\Models\User;
use App\Services\PrintfulService;
use Illuminate\Support\Facades\Log;

class TestPrintfulOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:printful-order {--order-id=} {--create-test=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Printful order creation and management';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🧪 Testing Printful Integration...');
        $this->newLine();

        // Check if we should create a test order
        if ($this->option('create-test')) {
            $this->createTestOrder();
            return;
        }

        // Get order ID from option or find an existing order
        $orderId = $this->option('order-id');
        
        if (!$orderId) {
            $order = Order::with('memory')->first();
            if (!$order) {
                $this->error('❌ No orders found in database. Use --create-test to create a test order.');
                return;
            }
            $orderId = $order->id;
        }

        $order = Order::with('memory')->find($orderId);
        if (!$order) {
            $this->error("❌ Order with ID {$orderId} not found.");
            return;
        }

        $this->info("📦 Testing with Order #{$order->id}");
        $this->displayOrderDetails($order);

        // Test Printful service
        $printfulService = new PrintfulService();
        
        $this->newLine();
        $this->info('🔍 Testing Printful API Connection...');
        
        try {
            // Test API connection
            $this->testApiConnection($printfulService);
            
            // Test product catalog
            $this->testProductCatalog($printfulService);
            
            // Test order creation
            $this->testOrderCreation($printfulService, $order);
            
        } catch (\Exception $e) {
            $this->error("❌ Printful test failed: " . $e->getMessage());
            Log::error('Printful test failed', [
                'error' => $e->getMessage(),
                'order_id' => $order->id
            ]);
        }
    }

    private function createTestOrder()
    {
        $this->info('📝 Creating test order...');
        
        // Get or create a test user
        $user = User::first();
        if (!$user) {
            $this->error('❌ No users found. Please create a user first.');
            return;
        }

        // Get or create a test memory
        $memory = Memory::first();
        if (!$memory) {
            $this->error('❌ No memories found. Please create a memory first.');
            return;
        }

        // Create test order with complete fake address
        $order = Order::create([
            'firebase_uid' => $user->firebase_uid,
            'memory_id' => $memory->id,
            'customer_name' => 'Test Customer',
            'customer_email' => 'test@example.com',
            'recipient_name' => 'John Doe',
            'recipient_email' => 'john.doe@example.com',
            'shipping_address' => '123 Main Street',
            'shipping_city' => 'New York',
            'shipping_state' => 'NY',
            'shipping_zip' => '10001',
            'shipping_country' => 'US',
            'product_variant_id' => '4960692760', // Real Memorywaves 8"×10" variant
            'quantity' => 1,
            'unit_price' => 25.00,
            'total_amount' => 25.00,
            'currency' => 'USD',
            'status' => 'pending',
            'stripe_payment_intent_id' => 'test_pi_' . uniqid(),
        ]);

        $this->info("✅ Test order created: #{$order->id}");
        $this->info("   Memory: {$memory->title}");
        $this->info("   Total: $" . number_format($order->total_amount, 2));
        
        return $order;
    }

    private function displayOrderDetails(Order $order)
    {
        $this->table(
            ['Field', 'Value'],
            [
                ['Order ID', $order->id],
                ['Status', $order->status],
                ['Customer', $order->customer_name],
                ['Email', $order->customer_email],
                ['Total', '$' . number_format($order->total_amount, 2)],
                ['Memory', $order->memory ? $order->memory->title : 'N/A'],
                ['Printful Order ID', $order->printful_order_id ?: 'Not created'],
                ['Created', $order->created_at->format('Y-m-d H:i:s')],
            ]
        );
    }

    private function testApiConnection(PrintfulService $printfulService)
    {
        try {
            // Test API connection by getting products
            $products = $printfulService->getProducts();
            if ($products !== null) {
                $this->info('✅ Printful API connection successful');
                $this->line("   Found " . count($products) . " products");
            } else {
                $this->error('❌ Failed to connect to Printful API');
            }
        } catch (\Exception $e) {
            $this->error('❌ Printful API connection failed: ' . $e->getMessage());
        }
    }

    private function testProductCatalog(PrintfulService $printfulService)
    {
        try {
            $products = $printfulService->getProducts();
            if ($products && count($products) > 0) {
                $this->info('✅ Product catalog retrieved successfully');
                $this->line("   Found " . count($products) . " products");
                
                // Show first few products
                $this->line('   Sample products:');
                foreach (array_slice($products, 0, 3) as $product) {
                    $this->line("   - {$product['name']} (ID: {$product['id']})");
                }
            } else {
                $this->warn('⚠️  No products found in catalog');
            }
        } catch (\Exception $e) {
            $this->error('❌ Failed to retrieve product catalog: ' . $e->getMessage());
        }
    }

    private function testOrderCreation(PrintfulService $printfulService, Order $order)
    {
        $this->info('📤 Testing order creation in Printful...');
        
        try {
            // Format order data - convert collection to array if needed
            $shippingAddress = $order->shipping_address;
            if (is_object($shippingAddress) && method_exists($shippingAddress, 'toArray')) {
                $shippingAddress = $shippingAddress->toArray();
            }
            
            $orderData = $printfulService->formatOrderData([
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'shipping_address' => $shippingAddress,
                'product_variant_id' => $order->product_variant_id ?: '4960692760', // Real Memorywaves 8"×10" variant
                'quantity' => $order->quantity,
                'unit_price' => $order->unit_price,
                'currency' => $order->currency,
                'waveform_url' => $order->memory ? $order->memory->image_url : 'https://example.com/test-waveform.jpg',
            ]);

            $this->line('   Order data formatted successfully');
            $this->line('   Customer: ' . $orderData['recipient']['name']);
            $this->line('   Address: ' . $orderData['recipient']['address1']);
            $this->line('   Items: ' . count($orderData['items']));

            // Ask for confirmation before creating real order
            if ($this->confirm('Do you want to create a real order in Printful? (This will use your Printful credits)')) {
                $printfulOrder = $printfulService->createOrder($orderData);
                
                if ($printfulOrder) {
                    $this->info('✅ Printful order created successfully!');
                    $this->line("   Printful Order ID: {$printfulOrder['id']}");
                    $this->line("   Status: {$printfulOrder['status']}");
                    $this->line("   Total: {$printfulOrder['total']} {$printfulOrder['currency']}");
                    
                    // Update our order with Printful data
                    $order->update([
                        'printful_order_id' => $printfulOrder['id'],
                        'printful_response' => $printfulOrder,
                        'printful_status' => $printfulOrder['status'],
                    ]);
                    
                    $this->info('✅ Order updated with Printful data');
                } else {
                    $this->error('❌ Failed to create Printful order');
                    $this->line('   Check the logs for detailed error information.');
                    $this->line('   Common issues:');
                    $this->line('   - Invalid product variant ID');
                    $this->line('   - Missing required fields');
                    $this->line('   - Invalid shipping address');
                    $this->line('   - API rate limits');
                }
            } else {
                $this->info('ℹ️  Skipping actual order creation (dry run)');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Order creation failed: ' . $e->getMessage());
        }
    }
}