<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\ActivityLogger;
use App\Support\AdminNotificationService;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    // Display all orders belonging to the logged-in customer
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // Display details of one customer's order
    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with(['items', 'trackingEvents'])
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    // Cancel a customer's order
    public function cancel($id)
    {
        $order = DB::transaction(function () use ($id) {

            // Lock the order and verify ownership
            $order = Order::where('user_id', auth()->id())
                ->lockForUpdate()
                ->findOrFail($id);

            // Only pending and processing orders can be cancelled
            if (!in_array($order->status, ['pending', 'processing'])) {
                return null;
            }

            // Restore product stock
            $items = $order->items;

            foreach ($items as $item) {

                if (!$item->product_id) {
                    continue;
                }

                $product = Product::where('id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            // Update order status
            $order->update([
                'status' => 'cancelled',
            ]);

            // Add cancellation tracking event
            $order->trackingEvents()->create([
                'status' => 'cancelled',
                'description' => 'Your order was cancelled by you.',
                'location' => null,
            ]);

            // Record activity
            ActivityLogger::log(
                'Order Cancelled',
                "Customer cancelled order {$order->order_number}. Product stock was restored where products were available.",
                $order
            );

            return $order;
        });

        if (!$order) {
            return redirect()
                ->route('customer.orders.show', $id)
                ->with('error', 'This order cannot be cancelled because it is already shipped, delivered, or cancelled.');
        }

        // Notify Super Admin
        AdminNotificationService::send(
            'Customer Cancelled Order',
            'Customer ' . $order->customer_name .
                ' cancelled order ' . $order->order_number . '.',
            'order',
            route('admin.orders.show', $order->id)
        );

        return redirect()
            ->route('customer.orders.show', $order->id)
            ->with('success', 'Your order has been cancelled successfully. Product stock has been restored.');
    }
}
