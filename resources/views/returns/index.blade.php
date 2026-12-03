
@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1100px; margin: 40px auto; padding: 20px;">

    <div style="margin-bottom: 30px;">
        <h2 style="font-weight: 700;">My Returns</h2>
        <p style="color: #777;">Track your return requests and refund updates.</p>
    </div>

    @if(session('success'))
        <div style="background: #e5f5e9; color: #176b32; padding: 14px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #ffe5e5; color: #a00000; padding: 14px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    @forelse($returnRequests as $return)
        <div style="border: 1px solid #ddd; border-radius: 8px; padding: 22px; margin-bottom: 20px;">

            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h4 style="margin: 0 0 8px;">
                        {{ $return->orderItem->product_name ?? 'Product unavailable' }}
                    </h4>

                    <p style="color: #777; margin: 0;">
                        Order: #{{ $return->order->order_number ?? 'N/A' }}
                    </p>

                    <p style="color: #777; margin: 5px 0;">
                        Request date:
                        {{ $return->requested_at ? $return->requested_at->format('d M Y, h:i A') : $return->created_at->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <span style="display: inline-block; padding: 7px 13px; border-radius: 20px; background: #f3f0e8; color: #705b30; font-weight: 600;">
                        {{ ucfirst($return->status) }}
                    </span>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 18px 0;">

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 18px;">

                <div>
                    <small style="color: #888;">Quantity</small>
                    <p style="font-weight: 600; margin: 5px 0;">{{ $return->quantity }}</p>
                </div>

                <div>
                    <small style="color: #888;">Return Reason</small>
                    <p style="font-weight: 600; margin: 5px 0;">
                        {{ ucwords(str_replace('_', ' ', $return->reason)) }}
                    </p>
                </div>

                <div>
                    <small style="color: #888;">Refund Status</small>
                    <p style="font-weight: 600; margin: 5px 0;">
                        {{ ucwords(str_replace('_', ' ', $return->refund_status)) }}
                    </p>
                </div>

                <div>
                    <small style="color: #888;">Refund Amount</small>
                    <p style="font-weight: 600; margin: 5px 0;">
                        {{ $return->refund_amount !== null ? '₹' . number_format((float) $return->refund_amount, 2) : 'Not updated yet' }}
                    </p>
                </div>

            </div>

            @if($return->description)
                <div style="margin-top: 15px;">
                    <small style="color: #888;">Your Description</small>
                    <p style="margin: 5px 0;">{{ $return->description }}</p>
                </div>
            @endif

            @if($return->admin_notes)
                <div style="background: #f8f6f1; padding: 14px; border-radius: 5px; margin-top: 15px;">
                    <strong>Admin Update</strong>
                    <p style="margin: 5px 0 0;">{{ $return->admin_notes }}</p>
                </div>
            @endif

            @if($return->refund_reference)
                <p style="margin-top: 15px;">
                    <strong>Refund Reference:</strong>
                    {{ $return->refund_reference }}
                </p>
            @endif

            @if($return->refunded_at)
                <p style="color: #176b32; margin-top: 10px;">
                    Refund completed on {{ $return->refunded_at->format('d M Y') }}
                </p>
            @endif

        </div>
    @empty
        <div style="text-align: center; padding: 50px 20px; border: 1px solid #ddd; border-radius: 8px;">
            <h4>No Return Requests Yet</h4>
            <p style="color: #777;">You haven't submitted any return requests.</p>

            <a href="{{ route('customer.orders.index') }}"
                style="display: inline-block; background: #171717; color: #d4af72; padding: 12px 22px; text-decoration: none; border-radius: 5px;">
                View My Orders
            </a>
        </div>
    @endforelse

    <div style="margin-top: 25px;">
        {{ $returnRequests->links() }}
    </div>

</div>
@endsection
