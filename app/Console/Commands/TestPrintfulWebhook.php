<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Order;

class TestPrintfulWebhook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:printful-webhook {order_id} {status=inprocess}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Printful webhook by simulating a status update';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orderId = $this->argument('order_id');
        $status = $this->argument('status');

        $order = Order::find($orderId);
        
        if (!$order) {
            $this->error("Order with ID {$orderId} not found.");
            return 1;
        }

        if (!$order->printful_order_id) {
            $this->error("Order {$orderId} does not have a Printful order ID.");
            return 1;
        }

        $this->info("Testing webhook for Order #{$order->id} with Printful ID: {$order->printful_order_id}");
        $this->info("Simulating status change to: {$status}");

        // Simulate webhook payload
        $webhookData = [
            'type' => 'order_updated',
            'data' => [
                'id' => $order->printful_order_id,
                'status' => $status,
                'external_id' => $order->id,
                'created' => now()->timestamp,
                'updated' => now()->timestamp
            ]
        ];

        try {
            // Make internal webhook call
            $response = Http::post('http://127.0.0.1:8000/api/webhooks/printful', $webhookData);
            
            if ($response->successful()) {
                $this->info("✅ Webhook processed successfully!");
                
                // Refresh order to show updated status
                $order->refresh();
                $this->info("Order status: {$order->status}");
                $this->info("Printful status: {$order->printful_status}");
            } else {
                $this->error("❌ Webhook failed: " . $response->body());
            }
        } catch (\Exception $e) {
            $this->error("❌ Error calling webhook: " . $e->getMessage());
        }

        return 0;
    }
}