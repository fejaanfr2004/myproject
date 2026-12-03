
@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 900px; margin: 40px auto; padding: 20px;">

    <div style="margin-bottom: 25px;">
        <h2 style="font-weight: 700;">Request a Return</h2>
        <p style="color: #777;">Submit a return request for an item from your order.</p>
    </div>

    @if ($errors->any())
        <div style="background: #ffe5e5; color: #a00000; padding: 15px; margin-bottom: 20px; border-radius: 6px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="border: 1px solid #ddd; padding: 25px; border-radius: 8px;">

        <h4 style="margin-bottom: 20px;">Order #{{ $order->order_number }}</h4>

        <form method="POST" action="{{ route('customer.returns.store', $order->id) }}">
            @csrf

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                    Select Product
                </label>

                <select name="order_item_id" required
                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;">
                    <option value="">Choose a product</option>

                    @foreach ($order->items as $item)
                        @php
                            $alreadyRequested = $item->returnRequests
                                ->whereIn('status', ['pending', 'approved', 'completed'])
                                ->sum('quantity');

                            $availableQuantity = $item->quantity - $alreadyRequested;
                        @endphp

                        @if ($availableQuantity > 0)
                            <option value="{{ $item->id }}"
                                {{ old('order_item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->product_name }} —
                                {{ $availableQuantity }} available to return
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                    Quantity
                </label>

                <input type="number" name="quantity"
                    value="{{ old('quantity', 1) }}" min="1" required
                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                    Reason for Return
                </label>

                <select name="reason" required
                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;">
                    <option value="">Select a reason</option>
                    <option value="wrong_item" {{ old('reason') == 'wrong_item' ? 'selected' : '' }}>Wrong item received</option>
                    <option value="damaged_item" {{ old('reason') == 'damaged_item' ? 'selected' : '' }}>Item arrived damaged</option>
                    <option value="defective_item" {{ old('reason') == 'defective_item' ? 'selected' : '' }}>Defective product</option>
                    <option value="size_issue" {{ old('reason') == 'size_issue' ? 'selected' : '' }}>Size or fitting issue</option>
                    <option value="quality_issue" {{ old('reason') == 'quality_issue' ? 'selected' : '' }}>Quality issue</option>
                    <option value="other" {{ old('reason') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                    Additional Details (Optional)
                </label>

                <textarea name="description" rows="4" maxlength="1000"
                    placeholder="Please explain why you want to return this product..."
                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;">{{ old('description') }}</textarea>
            </div>

            <button type="submit"
                style="background: #171717; color: #d4af72; border: none; padding: 13px 25px; border-radius: 5px; font-weight: 600; cursor: pointer;">
                Submit Return Request
            </button>

            <a href="{{ route('customer.orders.show', $order->id) }}"
                style="margin-left: 15px; color: #555; text-decoration: none;">
                Cancel
            </a>
        </form>
    </div>
</div>
@endsection
