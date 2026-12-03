
@extends('layouts.admin')

@section('admin-content')

<div style="padding:25px; color:#eee; max-width:1100px;">

    <div style="margin-bottom:25px;">
        <a href="{{ route('admin.returns.index') }}"
            data-admin-link
            style="color:#d4af72; text-decoration:none;">
            ← Back to Return Requests
        </a>

        <h2 style="color:#d4af72; margin-top:18px;">
            Return Request #{{ $returnRequest->id }}
        </h2>

        <p style="color:#999;">Review and manage this customer's return and refund.</p>
    </div>

    @if(session('success'))
        <div style="background:#183d28; color:#a8e6b8; padding:14px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#4a2020; color:#ffbaba; padding:14px; border-radius:6px; margin-bottom:20px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CUSTOMER INFORMATION --}}
    <div style="background:#171717; border:1px solid #302b23; border-radius:8px; padding:22px; margin-bottom:20px;">

        <h3 style="color:#d4af72; margin-bottom:18px;">Customer Information</h3>

        <p><strong>Name:</strong> {{ $returnRequest->user->name ?? 'Unavailable' }}</p>
        <p><strong>Email:</strong> {{ $returnRequest->user->email ?? 'Unavailable' }}</p>
        <p><strong>Order Number:</strong> {{ $returnRequest->order->order_number ?? 'N/A' }}</p>

    </div>

    {{-- PRODUCT AND RETURN INFORMATION --}}
    <div style="background:#171717; border:1px solid #302b23; border-radius:8px; padding:22px; margin-bottom:20px;">

        <h3 style="color:#d4af72; margin-bottom:18px;">Return Information</h3>

        <p><strong>Product:</strong> {{ $returnRequest->orderItem->product_name ?? 'Unavailable' }}</p>

        <p><strong>Requested Quantity:</strong> {{ $returnRequest->quantity }}</p>

        <p>
            <strong>Unit Price:</strong>
            ₹{{ number_format((float) ($returnRequest->orderItem->unit_price ?? 0), 2) }}
        </p>

        <p>
            <strong>Return Reason:</strong>
            {{ ucwords(str_replace('_', ' ', $returnRequest->reason)) }}
        </p>

        <p>
            <strong>Customer Description:</strong>
            {{ $returnRequest->description ?: 'No additional description provided.' }}
        </p>

        <p>
            <strong>Requested At:</strong>
            {{ $returnRequest->requested_at?->format('d M Y, h:i A') ?? $returnRequest->created_at->format('d M Y, h:i A') }}
        </p>

        <p>
            <strong>Current Status:</strong>
            {{ ucfirst($returnRequest->status) }}
        </p>

    </div>

    {{-- REFUND INFORMATION --}}
    <div style="background:#171717; border:1px solid #302b23; border-radius:8px; padding:22px; margin-bottom:20px;">

        <h3 style="color:#d4af72; margin-bottom:18px;">Refund Information</h3>

        <p>
            <strong>Refund Status:</strong>
            {{ ucwords(str_replace('_', ' ', $returnRequest->refund_status)) }}
        </p>

        <p>
            <strong>Refund Amount:</strong>
            {{ $returnRequest->refund_amount !== null
                ? '₹' . number_format((float) $returnRequest->refund_amount, 2)
                : 'Not entered' }}
        </p>

        <p>
            <strong>Refund Reference:</strong>
            {{ $returnRequest->refund_reference ?: 'Not entered' }}
        </p>

    </div>

    {{-- UPDATE RETURN REQUEST --}}
    <div style="background:#171717; border:1px solid #302b23; border-radius:8px; padding:22px;">

        <h3 style="color:#d4af72; margin-bottom:20px;">Update Return Request</h3>

        @if(in_array($returnRequest->status, ['rejected', 'completed']))

            <p style="color:#aaa;">
                This return request is {{ $returnRequest->status }} and cannot be reopened.
            </p>

        @else

            <form method="POST" action="{{ route('admin.returns.update', $returnRequest->id) }}">
                @csrf
                @method('PUT')

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold;">
                        Return Status
                    </label>

                    <select name="status" required
                        style="width:100%; padding:12px; background:#222; color:#fff; border:1px solid #39332a; border-radius:5px;">

                        <option value="pending" {{ old('status', $returnRequest->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ old('status', $returnRequest->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ old('status', $returnRequest->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="completed" {{ old('status', $returnRequest->status) == 'completed' ? 'selected' : '' }}>Completed</option>

                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold;">
                        Refund Status
                    </label>

                    <select name="refund_status" required
                        style="width:100%; padding:12px; background:#222; color:#fff; border:1px solid #39332a; border-radius:5px;">

                        <option value="not_applicable" {{ old('refund_status', $returnRequest->refund_status) == 'not_applicable' ? 'selected' : '' }}>Not Applicable</option>
                        <option value="pending" {{ old('refund_status', $returnRequest->refund_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ old('refund_status', $returnRequest->refund_status) == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="refunded" {{ old('refund_status', $returnRequest->refund_status) == 'refunded' ? 'selected' : '' }}>Refunded</option>

                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold;">
                        Refund Amount (₹)
                    </label>

                    <input type="number" name="refund_amount"
                        step="0.01" min="0"
                        value="{{ old('refund_amount', $returnRequest->refund_amount) }}"
                        placeholder="Enter refund amount"
                        style="width:100%; padding:12px; background:#222; color:#fff; border:1px solid #39332a; border-radius:5px;">
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold;">
                        Refund Reference
                    </label>

                    <input type="text" name="refund_reference"
                        value="{{ old('refund_reference', $returnRequest->refund_reference) }}"
                        placeholder="Enter transaction or refund reference"
                        style="width:100%; padding:12px; background:#222; color:#fff; border:1px solid #39332a; border-radius:5px;">
                </div>

                <div style="margin-bottom:22px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold;">
                        Admin Notes
                    </label>

                    <textarea name="admin_notes" rows="4"
                        placeholder="Write internal notes or an update for the customer..."
                        style="width:100%; padding:12px; background:#222; color:#fff; border:1px solid #39332a; border-radius:5px;">{{ old('admin_notes', $returnRequest->admin_notes) }}</textarea>
                </div>

                <button type="submit"
                    style="background:#d4af72; color:#171717; border:none; padding:13px 25px; border-radius:5px; font-weight:bold; cursor:pointer;">
                    SAVE RETURN DETAILS
                </button>

            </form>

        @endif

    </div>

</div>

@endsection
