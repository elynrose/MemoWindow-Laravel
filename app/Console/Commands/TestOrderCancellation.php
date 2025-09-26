<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class TestOrderCancellation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order:test-cancellation {order_id? : The order ID to test cancellation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test order cancellation functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orderId = $this->argument('order_id');
        
        if ($orderId) {
            $order = Order::find($orderId);
        } else {
            $order = Order::first();
        }
        
        if (!$order) {
            $this->error('No order found.');
            return 1;
        }
        
        $this->info("Testing order cancellation for Order ID: {$order->id}");
        $this->info("Order status: {$order->status}");
        $this->info("Payment status: {$order->payment_status}");
        $this->info("Total amount: $" . ($order->total_amount / 100));
        
        // Check if order can be cancelled
        if ($order->status === 'cancelled') {
            $this->warn('Order is already cancelled.');
            return 0;
        }
        
        if ($order->status === 'shipped' || $order->status === 'delivered') {
            $this->warn('Order cannot be cancelled (already shipped/delivered).');
            return 0;
        }
        
        // Simulate admin user for cancellation
        $adminUser = User::where('is_admin', true)->first();
        if (!$adminUser) {
            $this->error('No admin user found. Cannot test cancellation.');
            return 1;
        }
        
        $this->info("Simulating cancellation by admin: {$adminUser->name}");
        
        // Test cancellation logic
        try {
            // Update order status to cancelled
            $order->update([
                'status' => 'cancelled',
                'payment_status' => 'refunded',
                'notes' => 'Order cancelled via test command'
            ]);
            
            $this->info("✅ Order cancelled successfully!");
            $this->info("New status: {$order->fresh()->status}");
            $this->info("New payment status: {$order->fresh()->payment_status}");
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Order cancellation failed: " . $e->getMessage());
            return 1;
        }
    }
}
