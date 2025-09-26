<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Webhook Controller
 * 
 * Handles incoming webhooks from external services like Printful
 */
class WebhookController extends Controller
{
    /**
     * Handle Printful webhook events
     */
    public function printful(Request $request)
    {
        Log::info('Printful webhook received', [
            'headers' => $request->headers->all(),
            'body' => $request->all()
        ]);

        // Validate the webhook signature (optional but recommended)
        if (!$this->validatePrintfulSignature($request)) {
            Log::warning('Invalid Printful webhook signature');
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $type = $request->input('type');
        $data = $request->input('data');

        Log::info('Printful webhook type: ' . $type, ['data' => $data]);

        switch ($type) {
            case 'order_updated':
                return $this->handleOrderUpdated($data);
            case 'order_failed':
                return $this->handleOrderFailed($data);
            case 'order_cancelled':
                return $this->handleOrderCancelled($data);
            case 'order_returned':
                return $this->handleOrderReturned($data);
            default:
                Log::info('Unhandled Printful webhook type: ' . $type);
                return response()->json(['status' => 'ignored'], 200);
        }
    }

    /**
     * Handle order updated webhook
     */
    private function handleOrderUpdated($data)
    {
        $printfulOrderId = $data['id'] ?? null;
        $status = $data['status'] ?? null;

        if (!$printfulOrderId || !$status) {
            Log::error('Missing required data in order_updated webhook', ['data' => $data]);
            return response()->json(['error' => 'Missing required data'], 400);
        }

        $order = Order::where('printful_order_id', $printfulOrderId)->first();

        if (!$order) {
            Log::warning('Order not found for Printful order ID: ' . $printfulOrderId);
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Map Printful status to our order status
        $newStatus = $this->mapPrintfulStatus($status);
        
        if ($newStatus && $newStatus !== $order->status) {
            $oldStatus = $order->status;
            
            $order->update([
                'status' => $newStatus,
                'printful_status' => $status,
                'updated_at' => now()
            ]);

            // Log the status change
            Log::info('Order status updated via Printful webhook', [
                'order_id' => $order->id,
                'printful_order_id' => $printfulOrderId,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'printful_status' => $status
            ]);

            // Create audit log entry
            AdminAuditLog::create([
                'user_id' => null, // System action
                'action' => 'order_status_updated',
                'description' => "Order status updated from '{$oldStatus}' to '{$newStatus}' via Printful webhook",
                'metadata' => [
                    'order_id' => $order->id,
                    'printful_order_id' => $printfulOrderId,
                    'printful_status' => $status,
                    'webhook_source' => 'printful'
                ]
            ]);
        }

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Handle order failed webhook
     */
    private function handleOrderFailed($data)
    {
        $printfulOrderId = $data['id'] ?? null;

        if (!$printfulOrderId) {
            Log::error('Missing Printful order ID in order_failed webhook', ['data' => $data]);
            return response()->json(['error' => 'Missing Printful order ID'], 400);
        }

        $order = Order::where('printful_order_id', $printfulOrderId)->first();

        if (!$order) {
            Log::warning('Order not found for failed Printful order ID: ' . $printfulOrderId);
            return response()->json(['error' => 'Order not found'], 404);
        }

        $order->update([
            'status' => 'failed',
            'printful_status' => 'failed',
            'updated_at' => now()
        ]);

        Log::info('Order marked as failed via Printful webhook', [
            'order_id' => $order->id,
            'printful_order_id' => $printfulOrderId
        ]);

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Handle order cancelled webhook
     */
    private function handleOrderCancelled($data)
    {
        $printfulOrderId = $data['id'] ?? null;

        if (!$printfulOrderId) {
            Log::error('Missing Printful order ID in order_cancelled webhook', ['data' => $data]);
            return response()->json(['error' => 'Missing Printful order ID'], 400);
        }

        $order = Order::where('printful_order_id', $printfulOrderId)->first();

        if (!$order) {
            Log::warning('Order not found for cancelled Printful order ID: ' . $printfulOrderId);
            return response()->json(['error' => 'Order not found'], 404);
        }

        $order->update([
            'status' => 'cancelled',
            'printful_status' => 'cancelled',
            'updated_at' => now()
        ]);

        Log::info('Order marked as cancelled via Printful webhook', [
            'order_id' => $order->id,
            'printful_order_id' => $printfulOrderId
        ]);

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Handle order returned webhook
     */
    private function handleOrderReturned($data)
    {
        $printfulOrderId = $data['id'] ?? null;

        if (!$printfulOrderId) {
            Log::error('Missing Printful order ID in order_returned webhook', ['data' => $data]);
            return response()->json(['error' => 'Missing Printful order ID'], 400);
        }

        $order = Order::where('printful_order_id', $printfulOrderId)->first();

        if (!$order) {
            Log::warning('Order not found for returned Printful order ID: ' . $printfulOrderId);
            return response()->json(['error' => 'Order not found'], 404);
        }

        $order->update([
            'status' => 'returned',
            'printful_status' => 'returned',
            'updated_at' => now()
        ]);

        Log::info('Order marked as returned via Printful webhook', [
            'order_id' => $order->id,
            'printful_order_id' => $printfulOrderId
        ]);

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Map Printful status to our order status
     */
    private function mapPrintfulStatus($printfulStatus)
    {
        $statusMap = [
            'draft' => 'pending',
            'pending' => 'pending',
            'failed' => 'failed',
            'canceled' => 'cancelled',
            'onhold' => 'on_hold',
            'inprocess' => 'processing',
            'fulfilled' => 'shipped',
            'returned' => 'returned'
        ];

        return $statusMap[$printfulStatus] ?? null;
    }

    /**
     * Validate Printful webhook signature (optional but recommended)
     */
    private function validatePrintfulSignature(Request $request)
    {
        // For now, we'll skip signature validation
        // In production, you should implement proper signature validation
        // using the webhook secret from Printful
        return true;
    }
}


