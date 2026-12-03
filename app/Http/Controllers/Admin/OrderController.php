<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\ActivityLogger;
use App\Notifications\AdminAlertNotification;
use Illuminate\Http\Request;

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

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        // Update order information
        $updates = [
            'status' => $newStatus,
        ];

        // Update estimated delivery date if provided
        if (array_key_exists('estimated_delivery_at', $validated)) {
            $updates['estimated_delivery_at'] =
                $validated['estimated_delivery_at'];
        }

        $order->update($updates);

        // Record tracking only when status actually changes
        if ($oldStatus !== $newStatus) {

            $description = match ($newStatus) {
                'pending' => 'Your order is awaiting processing.',
                'processing' => 'Your order is being prepared.',
                'shipped' => 'Your order has been shipped.',
                'delivered' => 'Your order has been delivered successfully.',
                'cancelled' => 'Your order has been cancelled.',
                default => 'Your order status has been updated.',
            };

            // Save tracking history
            $order->trackingEvents()->create([
                'status' => $newStatus,
                'description' => $description,
                'location' => null,
            ]);

            // Record admin activity
            ActivityLogger::log(
                'Order Status Updated',
                "Order {$order->order_number} status changed from {$oldStatus} to {$newStatus}",
                $order
            );

            // Notify customer about status change
            if ($order->user) {
                $order->user->notify(
                    new AdminAlertNotification(
                        'Order Status Updated',
                        'Your order ' . $order->order_number .
                        ' status has been changed from ' .
                        ucfirst($oldStatus) . ' to ' .
                        ucfirst($newStatus) . '.',
                        'order_status',
                        route('customer.orders.show', $order->id)
                    )
                );
            }
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }
}
