<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Create Snap payment token
     */
    public function createSnapToken(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::with(['items.product', 'user'])->findOrFail($request->order_id);

        // Build item details
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'id' => $item->product_id,
                'price' => (int) $item->price,
                'quantity' => $item->quantity,
                'name' => substr($item->product->name, 0, 50), // Max 50 chars
            ];
        }

        // Add shipping if applicable
        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'shipping',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Shipping Cost',
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . $order->id . '-' . time(),
                'gross_amount' => (int) $order->total,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->phone ?? '',
                'billing_address' => [
                    'first_name' => $order->user->name,
                    'address' => $order->shipping_address,
                    'city' => $order->city ?? '',
                    'postal_code' => $order->postal_code ?? '',
                    'country_code' => 'IDN',
                ],
                'shipping_address' => [
                    'first_name' => $order->user->name,
                    'address' => $order->shipping_address,
                    'city' => $order->city ?? '',
                    'postal_code' => $order->postal_code ?? '',
                    'country_code' => 'IDN',
                ],
            ],
            'callbacks' => [
                'finish' => route('checkout.success', $order->id),
                'error' => route('checkout.failed', $order->id),
                'pending' => route('checkout.pending', $order->id),
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            // Store snap token in order
            $order->update(['snap_token' => $snapToken]);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'client_key' => config('services.midtrans.client_key'),
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Token Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create payment token',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle Midtrans payment notification webhook
     */
    public function handleNotification(Request $request)
    {
        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $orderId = $notification->order_id;
            $paymentType = $notification->payment_type;
            $fraudStatus = $notification->fraud_status;

            // Extract actual order ID from order_id (format: ORDER-{id}-{timestamp})
            $orderIdParts = explode('-', $orderId);
            $actualOrderId = $orderIdParts[1] ?? null;

            if (!$actualOrderId) {
                Log::error('Invalid order ID format in Midtrans notification: ' . $orderId);
                return response()->json(['message' => 'Invalid order ID'], 400);
            }

            $order = Order::find($actualOrderId);

            if (!$order) {
                Log::error('Order not found for Midtrans notification: ' . $actualOrderId);
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Handle transaction status
            if ($transactionStatus == 'capture') {
                if ($paymentType == 'credit_card') {
                    if ($fraudStatus == 'accept') {
                        $order->update([
                            'status' => 'paid',
                            'payment_status' => 'success',
                            'payment_method' => $paymentType,
                            'paid_at' => now(),
                        ]);
                    }
                }
            } elseif ($transactionStatus == 'settlement') {
                $order->update([
                    'status' => 'paid',
                    'payment_status' => 'success',
                    'payment_method' => $paymentType,
                    'paid_at' => now(),
                ]);
            } elseif ($transactionStatus == 'pending') {
                $order->update([
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'payment_method' => $paymentType,
                ]);
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $order->update([
                    'status' => 'cancelled',
                    'payment_status' => 'failed',
                ]);
            }

            Log::info('Midtrans notification processed successfully for order: ' . $actualOrderId);

            return response()->json(['message' => 'Notification processed successfully']);

        } catch (\Exception $e) {
            Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return response()->json(['message' => 'Error processing notification'], 500);
        }
    }

    /**
     * Get payment status
     */
    public function getStatus($orderId)
    {
        try {
            $status = \Midtrans\Transaction::status('ORDER-' . $orderId . '-*');
            return response()->json([
                'success' => true,
                'data' => $status,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
