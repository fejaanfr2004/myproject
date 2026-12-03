<?php

namespace App\Http\Controllers;

use App\Models\Order;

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
}
