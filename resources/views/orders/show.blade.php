
@extends('layouts.app')

@section('title', 'Order Details | Luxury Fashion Hub')

@push('styles')
<style>
    .order-details-container {
        max-width: 1100px;
        margin: 45px auto;
        padding: 20px;
    }

    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h1 {
        color: #171717;
        font-size: 30px;
    }

    .back-link {
        display: inline-block;
        color: #9b793e;
        text-decoration: none;
        margin-bottom: 20px;
        font-weight: bold;
    }

    .details-card {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .details-card h2 {
        color: #171717;
        font-size: 19px;
        margin-bottom: 20px;
        border-bottom: 1px solid #eee;
        padding-bottom: 12px;
    }

    .order-summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-label {
        color: #888;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #171717;
        font-weight: bold;
        overflow-wrap: anywhere;
    }

    .order-status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        background: #f2f2f2;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-processing {
        background: #cce5ff;
        color: #004085;
    }

    .status-shipped {
        background: #e2d9f3;
        color: #563d7c;
    }

    .status-delivered {
        background: #d4edda;
        color: #155724;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    .product-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 16px 0;
        border-bottom: 1px solid #eee;
    }

    .product-row:last-child {
        border-bottom: none;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
    }

    .product-image {
        width: 75px;
        height: 85px;
        object-fit: cover;
        background: #f5f5f5;
        border: 1px solid #eee;
    }

    .product-name {
        color: #171717;
        font-weight: bold;
    }

    .product-meta {
        color: #888;
        font-size: 13px;
        margin-top: 7px;
    }

    .product-price {
        color: #171717;
        font-weight: bold;
        white-space: nowrap;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 13px;
        color: #666;
    }

    .price-row.total {
        border-top: 1px solid #ddd;
        padding-top: 15px;
        margin-top: 15px;
        color: #171717;
        font-size: 19px;
        font-weight: bold;
    }

    .price-row.total span:last-child {
        color: #b08b4a;
    }

    .address-text {
        color: #555;
        line-height: 1.8;
    }

    @media(max-width: 600px) {
        .order-details-container {
            padding: 15px;
        }

        .details-card {
            padding: 17px;
        }

        .order-summary-grid {
            grid-template-columns: 1fr;
        }

        .product-row {
            align-items: flex-start;
        }

        .product-image {
            width: 60px;
            height: 70px;
        }
    }
/* ORDER TRACKING TIMELINE */
.tracking-card {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 6px;
    padding: 25px;
    margin-bottom: 22px;
}

.tracking-card h2 {
    color: #171717;
    font-size: 19px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee;
    padding-bottom: 12px;
}

.tracking-delivery-date {
    background: #faf7f0;
    border: 1px solid #eadfc9;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 25px;
    color: #171717;
}

.tracking-timeline {
    margin-top: 15px;
}

.tracking-step {
    display: flex;
    gap: 15px;
    min-height: 85px;
}

.tracking-indicator {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 22px;
    flex-shrink: 0;
}

.tracking-dot {
    width: 17px;
    height: 17px;
    border-radius: 50%;
    border: 2px solid #ccc;
    background: #fff;
    z-index: 1;
}

.tracking-step.completed .tracking-dot {
    background: #b08b4a;
    border-color: #b08b4a;
}

.tracking-line {
    width: 2px;
    flex: 1;
    background: #ddd;
}

.tracking-step.completed .tracking-line {
    background: #b08b4a;
}

.tracking-step-content {
    padding-bottom: 22px;
}

.tracking-step-content strong {
    color: #171717;
    display: block;
    margin-bottom: 6px;
}

.tracking-step-content p {
    color: #777;
    font-size: 13px;
    margin-bottom: 5px;
}

.tracking-step-content small {
    color: #999;
    font-size: 12px;
}

.tracking-cancelled {
    padding: 16px;
    background: #fff0f0;
    border: 1px solid #efcccc;
    border-radius: 6px;
    color: #a52a2a;
    margin-bottom: 20px;
}

@media(max-width:600px) {
    .tracking-card {
        padding: 17px;
    }
}

</style>
@endpush

@section('content')

<div class="order-details-container">

    <a href="{{ route('customer.orders.index') }}" class="back-link">
        ← BACK TO MY ORDERS
    </a>
{{-- SUCCESS AND ERROR MESSAGES --}}
@if(session('success'))
    <div style="background:#e8f5e9; color:#256029; padding:15px; border-radius:6px; margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#fff0f0; color:#a52a2a; padding:15px; border-radius:6px; margin-bottom:20px;">
        {{ session('error') }}
    </div>
@endif
    <div class="page-heading">
        <h1>Order Details</h1>
        <p style="color:#777;">
            Order #{{ $order->order_number }}
        </p>
    </div>

{{-- ORDER TRACKING --}}
<div class="tracking-card">

    <h2>Track Your Order</h2>

    @if($order->estimated_delivery_at && $order->status !== 'cancelled')

        <div class="tracking-delivery-date">
            <strong>Expected Delivery</strong>
            <div style="font-size:20px; font-weight:bold; margin-top:7px;">
                {{ $order->estimated_delivery_at->format('d M Y') }}
            </div>
        </div>

    @endif

    @if($order->status === 'cancelled')

        <div class="tracking-cancelled">
            <strong>Order Cancelled</strong>
            <p style="margin-top:7px;">
                This order has been cancelled.
            </p>
        </div>

        @foreach($order->trackingEvents->sortBy('created_at') as $event)
            <div style="padding:12px 0; border-bottom:1px solid #eee;">
                <strong>{{ ucfirst($event->status) }}</strong>
                <p style="color:#777; margin-top:5px;">
                    {{ $event->description }}
                </p>
                <small style="color:#999;">
                    {{ $event->created_at->format('d M Y, h:i A') }}
                </small>
            </div>
        @endforeach

    @else

        @php
            $trackingSteps = [
                'pending' => 'Order Placed',
                'processing' => 'Processing',
                'shipped' => 'Shipped',
                'delivered' => 'Delivered',
            ];

            $statusOrder = array_keys($trackingSteps);
            $currentPosition = array_search($order->status, $statusOrder);

            $eventsByStatus = $order->trackingEvents
                ->sortBy('created_at')
                ->groupBy('status');
        @endphp

        <div class="tracking-timeline">

            @foreach($trackingSteps as $status => $label)

                @php
                    $stepPosition = array_search($status, $statusOrder);
                    $isCompleted = $currentPosition !== false
                        && $stepPosition <= $currentPosition;

                    $event = $eventsByStatus->get($status)?->last();
                @endphp

                <div class="tracking-step {{ $isCompleted ? 'completed' : '' }}">

                    <div class="tracking-indicator">

                        <div class="tracking-dot"></div>

                        @if(!$loop->last)
                            <div class="tracking-line"></div>
                        @endif

                    </div>

                    <div class="tracking-step-content">

                        <strong>{{ $label }}</strong>

                        @if($event)
                            <p>{{ $event->description }}</p>

                            <small>
                                {{ $event->created_at->format('d M Y, h:i A') }}
                            </small>

                        @elseif($status === 'pending')
                            <p>Your order has been placed successfully.</p>

                            <small>
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </small>

                        @else
                            <p>Waiting for this step.</p>
                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @endif


</div>

{{-- REQUEST RETURN --}}
@if($order->status === 'delivered')

    @php
        $deliveryEvent = $order->trackingEvents
            ->where('status', 'delivered')
            ->sortByDesc('created_at')
            ->first();

        $deliveryDate = $deliveryEvent?->created_at;

        $returnWindowOpen = $deliveryDate
            && now()->lessThanOrEqualTo($deliveryDate->copy()->addDays(7));

        $hasReturnableItems = $order->items->contains(function ($item) {
            $alreadyRequested = $item->returnRequests
                ->whereIn('status', ['pending', 'approved', 'completed'])
                ->sum('quantity');

            return $item->quantity > $alreadyRequested;
        });
    @endphp

    <div class="details-card" style="border:1px solid #eadfc9;">

        <h2 style="color:#9b793e;">Return & Refund</h2>

        @if($returnWindowOpen && $hasReturnableItems)

            <p style="color:#777; margin-bottom:18px;">
                You can request a return within 7 days of receiving your order.
                Select the eligible product and quantity to submit your request.
            </p>

            <a href="{{ route('customer.returns.create', $order->id) }}"
                style="display:inline-block; background:#171717; color:#d4af72; padding:12px 25px; border-radius:4px; text-decoration:none; font-weight:bold;">
                REQUEST RETURN
            </a>

        @elseif(!$returnWindowOpen)

            <p style="color:#a52a2a;">
                The 7-day return window for this order has expired.
            </p>

        @else

            <p style="color:#777;">
                All items in this order have already been included in return requests.
            </p>

        @endif

        <a href="{{ route('customer.returns.index') }}"
            style="display:inline-block; margin-left:15px; color:#9b793e; font-weight:bold; text-decoration:none;">
            MY RETURN REQUESTS
        </a>

    </div>

@endif

{{-- CANCEL ORDER --}}

@if(in_array($order->status, ['pending', 'processing']))

    <div class="details-card" style="border:1px solid #efcccc;">

        <h2 style="color:#a52a2a;">Cancel Order</h2>

        <p style="color:#777; margin-bottom:18px;">
            If you no longer want this order, you can cancel it here.
            This action cannot be undone.
        </p>

        <form
            action="{{ route('customer.orders.cancel', $order->id) }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to cancel this order?');"
        >
            @csrf

            <button
                type="submit"
                style="background:#a52a2a; color:#fff; border:none; padding:12px 25px; border-radius:4px; font-weight:bold; cursor:pointer;"
            >
                CANCEL ORDER
            </button>

        </form>

    </div>

@endif
    {{-- ORDER SUMMARY --}}
    <div class="details-card">

        <h2>Order Information</h2>

        <div class="order-summary-grid">

            <div>
                <div class="detail-label">Order Number</div>
                <div class="detail-value">{{ $order->order_number }}</div>
            </div>

            <div>
                <div class="detail-label">Order Date</div>
                <div class="detail-value">
                    {{ $order->created_at->format('d M Y, h:i A') }}
                </div>
            </div>

            <div>
                <div class="detail-label">Order Status</div>
                <div>
                    <span class="order-status status-{{ strtolower($order->status) }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div>
                <div class="detail-label">Payment Method</div>
                <div class="detail-value">
                    {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}
                </div>
            </div>

            <div>
                <div class="detail-label">Payment Status</div>
                <div class="detail-value">
                    {{ ucfirst($order->payment_status) }}
                </div>
            </div>

        </div>

    </div>

    {{-- PRODUCTS --}}
    <div class="details-card">

        <h2>Products Ordered</h2>

        @forelse($order->items as $item)

            <div class="product-row">

                <div class="product-info">

                    @if($item->product_image)
                        <img
                            src="{{ asset('storage/' . $item->product_image) }}"
                            alt="{{ $item->product_name }}"
                            class="product-image"
                        >
                    @else
                        <div class="product-image"></div>
                    @endif

                    <div>
                        <div class="product-name">
                            {{ $item->product_name }}
                        </div>

                        <div class="product-meta">
                            Quantity: {{ $item->quantity }}
                        </div>

                        <div class="product-meta">
                            Unit Price: ₹{{ number_format((float) $item->unit_price, 2) }}
                        </div>
                    </div>

                </div>

                <div class="product-price">
                    ₹{{ number_format((float) $item->line_total, 2) }}
                </div>

            </div>

        @empty

            <p style="color:#777;">No products found for this order.</p>

        @endforelse

    </div>

    {{-- PRICE SUMMARY --}}
    <div class="details-card">

        <h2>Price Summary</h2>

        <div class="price-row">
            <span>Subtotal</span>
            <span>₹{{ number_format((float) $order->subtotal, 2) }}</span>
        </div>

        <div class="price-row">
            <span>Shipping Charges</span>
            <span>₹{{ number_format((float) $order->shipping_cost, 2) }}</span>
        </div>

        <div class="price-row total">
            <span>Grand Total</span>
            <span>₹{{ number_format((float) $order->total, 2) }}</span>
        </div>

    </div>

    {{-- SHIPPING ADDRESS --}}
    <div class="details-card">

        <h2>Delivery Information</h2>

        <div class="address-text">

            <strong>{{ $order->customer_name }}</strong><br>

            {{ $order->customer_phone }}<br>

            {{ $order->customer_email }}<br>

            {{ $order->shipping_address }}<br>

            {{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}

        </div>

    </div>

</div>

@endsection
