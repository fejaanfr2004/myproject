<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\AdminNotificationService;
class CustomerReturnController extends Controller
{
    // Display customer return requests
    public function index()
    {
        $returnRequests = ReturnRequest::where('user_id', auth()->id())
            ->with(['order', 'orderItem'])
            ->latest()
            ->paginate(10);

        return view('returns.index', compact('returnRequests'));
    }

    // Display products eligible for return
    public function create($orderId)
    {
        $order = Order::where('user_id', auth()->id())
            ->with(['items.returnRequests', 'trackingEvents'])
            ->findOrFail($orderId);

        $deliveryDate = $this->getDeliveryDate($order);

        if ($order->status !== 'delivered' || !$deliveryDate) {
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('error', 'Only delivered orders can be returned.');
        }

        if (now()->greaterThan($deliveryDate->copy()->addDays(7))) {
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('error', 'The 7-day return window has expired.');
        }

        return view('returns.create', compact('order'));
    }

    // Submit a return request
    public function store(Request $request, $orderId)
    {
        $validated = $request->validate([
            'order_item_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => [
                'required',
                'in:wrong_item,damaged_item,defective_item,size_issue,quality_issue,other',
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $returnRequest = DB::transaction(function () use ($validated, $orderId) {

            $order = Order::where('user_id', auth()->id())
                ->lockForUpdate()
                ->findOrFail($orderId);

            $order->load('trackingEvents');

            $deliveryDate = $this->getDeliveryDate($order);

            if ($order->status !== 'delivered' || !$deliveryDate) {
                abort(403, 'Only delivered orders can be returned.');
            }

            if (now()->greaterThan($deliveryDate->copy()->addDays(7))) {
                abort(403, 'The 7-day return window has expired.');
            }

            $orderItem = OrderItem::where('order_id', $order->id)
                ->lockForUpdate()
                ->findOrFail($validated['order_item_id']);

            // Calculate quantity already requested
            $alreadyRequested = ReturnRequest::where(
                'order_item_id',
                $orderItem->id
            )
                ->whereIn('status', ['pending', 'approved', 'completed'])
                ->sum('quantity');

            $availableQuantity = $orderItem->quantity - $alreadyRequested;

            if ($validated['quantity'] > $availableQuantity) {
                abort(422, "You can return only {$availableQuantity} more item(s).");
            }

            return ReturnRequest::create([
                'order_id' => $order->id,
                'order_item_id' => $orderItem->id,
                'user_id' => auth()->id(),
                'quantity' => $validated['quantity'],
                'reason' => $validated['reason'],
                'description' => $validated['description'] ?? null,
                'status' => 'pending',
                'refund_status' => 'not_applicable',
                'requested_at' => now(),
            ]);
        });

              AdminNotificationService::send(
            'New Return Request',
            'A customer has submitted a return request for order #' . $returnRequest->order->order_number,
            'warning',
            route('admin.returns.index')
        );

        return redirect()
            ->route('customer.returns.index')
            ->with('success', 'Your return request has been submitted successfully.');
    }

    // Get the actual delivery date from order tracking
   private function getDeliveryDate(Order $order)
{
    return $order->trackingEvents
        ->where('status', 'delivered')
        ->sortByDesc('created_at')
        ->first()
        ?->created_at;
}
}
