
@extends('layouts.admin')

@section('admin-content')

<div style="padding: 25px; color: #eee;">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">
        <div>
            <h2 style="color:#d4af72; margin-bottom:7px;">Return Management</h2>
            <p style="color:#999;">Manage customer return and refund requests.</p>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#183d28; color:#a8e6b8; padding:14px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#4a2020; color:#ffbaba; padding:14px; border-radius:6px; margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    {{-- SEARCH AND FILTER --}}
    <form method="GET" action="{{ route('admin.returns.index') }}"
        style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:22px;">

        <input type="text" name="search"
            value="{{ request('search') }}"
            placeholder="Search order, customer or email..."
            style="flex:1; min-width:220px; padding:12px; background:#171717; color:#fff; border:1px solid #39332a; border-radius:5px;">

        <select name="status"
            style="padding:12px; background:#171717; color:#fff; border:1px solid #39332a; border-radius:5px;">

            <option value="">All Statuses</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>

        </select>

        <button type="submit"
            style="background:#d4af72; color:#171717; border:none; padding:12px 22px; border-radius:5px; font-weight:bold; cursor:pointer;">
            Search
        </button>

        <a href="{{ route('admin.returns.index') }}"
            style="background:#292929; color:#ddd; padding:12px 18px; border-radius:5px; text-decoration:none;">
            Reset
        </a>

    </form>

    {{-- RETURN REQUESTS TABLE --}}
    <div style="overflow-x:auto; background:#171717; border:1px solid #302b23; border-radius:8px;">

        <table style="width:100%; border-collapse:collapse; min-width:900px;">

            <thead>
                <tr style="background:#222; color:#d4af72; text-align:left;">

                    <th style="padding:15px;">Request ID</th>
                    <th style="padding:15px;">Customer</th>
                    <th style="padding:15px;">Order</th>
                    <th style="padding:15px;">Product</th>
                    <th style="padding:15px;">Quantity</th>
                    <th style="padding:15px;">Reason</th>
                    <th style="padding:15px;">Status</th>
                    <th style="padding:15px;">Action</th>

                </tr>
            </thead>

            <tbody>

                @forelse($returnRequests as $return)

                    <tr style="border-top:1px solid #302b23; color:#ddd;">

                        <td style="padding:15px;">
                            #{{ $return->id }}
                        </td>

                        <td style="padding:15px;">
                            <strong>{{ $return->user->name ?? 'Customer unavailable' }}</strong>
                            <div style="color:#999; font-size:12px;">
                                {{ $return->user->email ?? '' }}
                            </div>
                        </td>

                        <td style="padding:15px;">
                            {{ $return->order->order_number ?? 'N/A' }}
                        </td>

                        <td style="padding:15px;">
                            {{ $return->orderItem->product_name ?? 'Product unavailable' }}
                        </td>

                        <td style="padding:15px;">
                            {{ $return->quantity }}
                        </td>

                        <td style="padding:15px;">
                            {{ ucwords(str_replace('_', ' ', $return->reason)) }}
                        </td>

                        <td style="padding:15px;">
                            @php
                                $statusColors = [
                                    'pending' => '#e5b85c',
                                    'approved' => '#75b9e7',
                                    'rejected' => '#e87979',
                                    'completed' => '#76c995',
                                ];

                                $statusColor = $statusColors[$return->status] ?? '#ccc';
                            @endphp

                            <span style="color:{{ $statusColor }}; font-weight:bold;">
                                {{ ucfirst($return->status) }}
                            </span>
                        </td>

                        <td style="padding:15px;">
                            <a href="{{ route('admin.returns.show', $return->id) }}"
                                data-admin-link
                                style="color:#d4af72; text-decoration:none; font-weight:bold;">
                                View Details →
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" style="padding:35px; text-align:center; color:#999;">
                            No return requests found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:22px;">
        {{ $returnRequests->links() }}
    </div>

</div>

@endsection
