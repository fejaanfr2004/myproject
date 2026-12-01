
@extends('layouts.app')

@section('title', 'My Orders | Luxury Fashion Hub')

@push('styles')
<style>
    .orders-container {
        max-width: 1100px;
        margin: 45px auto;
        padding: 20px;
    }

    .orders-heading {
        margin-bottom: 30px;
    }

    .orders-heading h1 {
        color: #171717;
        font-size: 30px;
        margin-bottom: 8px;
    }

    .orders-heading p {
        color: #777;
    }

    .order-card {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eee;
    }

    .order-number {
        font-size: 17px;
        font-weight: bold;
        color: #171717;
    }

    .order-date {
        color: #888;
        font-size: 13px;
        margin-top: 6px;
    }

    .order-status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        background: #f2f2f2;
        color: #333;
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

    .order-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding-top: 18px;
    }

    .order-total {
        color: #171717;
        font-size: 18px;
        font-weight: bold;
    }

    .order-total span {
        color: #c9a96e;
    }

    .view-order-btn {
        display: inline-block;
        background: #111;
        color: #c9a96e;
        padding: 11px 20px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        border: 1px solid #c9a96e;
    }

    .view-order-btn:hover {
        background: #c9a96e;
        color: #111;
    }

    .empty-orders {
        background: #fff;
        border: 1px solid #eee;
        text-align: center;
        padding: 55px 20px;
    }

    .empty-orders h2 {
        color: #171717;
        margin-bottom: 10px;
    }

    .empty-orders p {
        color: #777;
        margin-bottom: 20px;
    }

    .shop-btn {
        display: inline-block;
        background: #111;
        color: #c9a96e;
        padding: 12px 22px;
        text-decoration: none;
    }

    .orders-pagination {
        margin-top: 25px;
    }

    @media(max-width: 600px) {
        .orders-container {
            padding: 15px;
        }

        .order-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="orders-container">

    <div class="orders-heading">
        <h1>My Orders</h1>
        <p>Track and manage all your purchases in one place.</p>
    </div>

    @forelse($orders as $order)

        <div class="order-card">

            <div class="order-top">

                <div>
                    <div class="order-number">
                        Order #{{ $order->order_number }}
                    </div>

                    <div class="order-date">
                        Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                    </div>
                </div>

                <span class="order-status status-{{ strtolower($order->status) }}">
                    {{ ucfirst($order->status) }}
                </span>

            </div>

            <div class="order-bottom">

                <div>
                    <div class="order-total">
                        Total: <span>₹{{ number_format((float) $order->total, 2) }}</span>
                    </div>

                    <small style="color:#888;">
                        {{ $order->items->count() }} product item(s)
                        | Payment: {{ ucfirst($order->payment_status) }}
                    </small>
                </div>

                <a href="{{ route('customer.orders.show', $order->id) }}"
                   class="view-order-btn">
                    VIEW ORDER DETAILS
                </a>

            </div>

        </div>

    @empty

        <div class="empty-orders">
            <h2>No Orders Yet</h2>
            <p>You haven't placed any orders. Explore our collection and shop now.</p>

            <a href="{{ route('products.index') }}" class="shop-btn">
                START SHOPPING
            </a>
        </div>

    @endforelse

    <div class="orders-pagination">
        {{ $orders->links() }}
    </div>

</div>

@endsection
