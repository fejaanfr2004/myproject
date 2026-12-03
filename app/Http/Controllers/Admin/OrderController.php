<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Support\ActivityLogger;
use App\Notifications\AdminAlertNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Display all orders
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    // Display one order
    public function show(Order $order)
    {
        $order->load('items', 'user', 'trackingEvents');

        return view('admin.orders.show', compact('order'));
    }

    // Update order status and tracking
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,processing,shipped,delivered,cancelled',
            ],

            'estimated_delivery_at' => [
                'sometimes',
                'nullable',
                'date',
                'after_or_equal:today',
            ],
        ]);

        $newStatus = $validated['status'];

        // Update order safely inside a database transaction
        $result = DB::transaction(function () use ($order, $newStatus, $validated) {

            $lockedOrder = Order::where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedOrder->status;

            // Prevent reopening a cancelled order
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                return [
                    'blocked' => true,
                    'order' => $lockedOrder,
                ];
            }

            // Restore product stock when admin cancels an order
            // This runs only when changing into cancelled status
            if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {

                $lockedOrder->load('items');

                foreach ($lockedOrder->items as $item) {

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
            }

            // Update order information
            $updates = [
                'status' => $newStatus,
            ];

            if (array_key_exists('estimated_delivery_at', $validated)) {
                $updates['estimated_delivery_at'] =
                    $validated['estimated_delivery_at'];
            }

            $lockedOrder->update($updates);

            // Record tracking only when status actually changes
            if ($oldStatus !== $newStatus) {

                $description = match ($newStatus) {
                    'pending' => 'Your order is awaiting processing.',
                    'processing' => 'Your order is being prepared.',
                    'shipped' => 'Your order has been shipped.',
                    'delivered' => 'Your order has been delivered successfully.',
                    'cancelled' => 'Your order has been cancelled by the admin. Product stock was restored where available.',
                    default => 'Your order status has been updated.',
                };

                // Save tracking history
                $lockedOrder->trackingEvents()->create([
                    'status' => $newStatus,
                    'description' => $description,
                    'location' => null,
                ]);

                // Record admin activity
                ActivityLogger::log(
                    'Order Status Updated',
                    "Order {$lockedOrder->order_number} status changed from {$oldStatus} to {$newStatus}",
                    $lockedOrder
                );
            }

            return [
                'blocked' => false,
                'order' => $lockedOrder,
                'changed' => $oldStatus !== $newStatus,
                'old_status' => $oldStatus,
            ];
        });

        // Do not allow cancelled orders to be reopened
        if ($result['blocked']) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('error', 'A cancelled order cannot be reopened.');
        }

        $updatedOrder = $result['order'];

        // Notify customer about status change
        if ($result['changed'] && $updatedOrder->user) {

            $updatedOrder->user->notify(
                new AdminAlertNotification(
                    'Order Status Updated',
                    'Your order ' . $updatedOrder->order_number .
                    ' status has been changed from ' .
                    ucfirst($result['old_status']) . ' to ' .
                    ucfirst($newStatus) . '.',
                    'order_status',
                    route('customer.orders.show', $updatedOrder->id)
                )
            );
        }

        $message = $result['changed'] && $newStatus === 'cancelled'
            ? 'Order cancelled successfully. Product stock has been restored.'
            : 'Order status updated successfully.';

        return redirect()
            ->route('admin.orders.show', $updatedOrder)
            ->with('success', $message);
    }
}
