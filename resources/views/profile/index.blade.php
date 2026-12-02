
@extends('layouts.app')

@section('title', 'My Account | Luxury Fashion Hub')

@push('styles')
<style>
.account-wrapper {
    max-width: 1250px;
    margin: 40px auto;
    padding: 20px;
    color: #222;
}

.account-welcome {
    margin-bottom: 28px;
}

.account-welcome h1 {
    font-size: 30px;
    color: #171717;
    margin-bottom: 8px;
}

.account-welcome p {
    color: #777;
}

.account-layout {
    display: grid;
    grid-template-columns: 270px minmax(0, 1fr);
    gap: 25px;
    align-items: start;
}

.account-sidebar,
.account-content {
    background: #fff;
    border: 1px solid #e7e7e7;
    border-radius: 7px;
}

.account-user {
    padding: 24px;
    border-bottom: 1px solid #eee;
}

.account-avatar {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: #171717;
    color: #d4af72;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 23px;
    font-weight: bold;
    margin-bottom: 13px;
}

.account-user h3 {
    font-size: 17px;
    color: #171717;
    margin-bottom: 5px;
}

.account-user p {
    font-size: 13px;
    color: #777;
    overflow-wrap: anywhere;
}

.account-menu {
    padding: 12px;
}

.account-menu button {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 14px 13px;
    border: none;
    border-radius: 4px;
    background: transparent;
    color: #444;
    text-align: left;
    font-size: 14px;
    cursor: pointer;
    margin-bottom: 4px;
}

.account-menu button:hover,
.account-menu button.active {
    background: #f8f3e9;
    color: #9a7135;
    font-weight: bold;
}

.account-menu .menu-count {
    background: #c9a96e;
    color: #111;
    padding: 3px 8px;
    border-radius: 20px;
    font-size: 11px;
}

.account-content {
    padding: 28px;
    min-height: 500px;
}

.account-section {
    display: none;
}

.account-section.active {
    display: block;
}

.section-heading {
    padding-bottom: 18px;
    margin-bottom: 22px;
    border-bottom: 1px solid #eee;
}

.section-heading h2 {
    font-size: 22px;
    color: #171717;
    margin-bottom: 7px;
}

.section-heading p {
    color: #888;
    font-size: 13px;
}

.account-card {
    border: 1px solid #e9e9e9;
    border-radius: 6px;
    padding: 20px;
    margin-bottom: 17px;
}

.account-card h3 {
    font-size: 16px;
    margin-bottom: 15px;
    color: #222;
}

.account-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.account-field {
    margin-bottom: 15px;
}

.account-field.full {
    grid-column: 1 / -1;
}

.account-field label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 7px;
    color: #444;
}

.account-field input,
.account-field textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    outline: none;
    font-size: 14px;
}

.account-field textarea {
    min-height: 90px;
    resize: vertical;
}

.account-field input:focus,
.account-field textarea:focus {
    border-color: #c9a96e;
}

.account-btn {
    display: inline-block;
    background: #171717;
    color: #d4af72;
    border: 1px solid #c9a96e;
    padding: 11px 20px;
    font-weight: bold;
    font-size: 12px;
    cursor: pointer;
    text-decoration: none;
}

.account-btn:hover {
    background: #c9a96e;
    color: #111;
}

.account-link {
    color: #98713a;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
}

.account-link:hover {
    text-decoration: underline;
}

.account-alert {
    padding: 13px 16px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.account-success {
    background: #d4edda;
    color: #155724;
}

.account-error {
    background: #f8d7da;
    color: #721c24;
}

.account-muted {
    color: #888;
    font-size: 13px;
}

.account-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.account-table th,
.account-table td {
    padding: 13px 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

.account-table th {
    color: #777;
    background: #fafafa;
}

.account-table td {
    color: #444;
}

.account-status {
    display: inline-block;
    padding: 5px 9px;
    background: #f3eee4;
    color: #85642f;
    border-radius: 3px;
    font-size: 11px;
    font-weight: bold;
    text-transform: capitalize;
}

.default-label {
    display: inline-block;
    padding: 4px 8px;
    background: #c9a96e;
    color: #111;
    font-size: 10px;
    font-weight: bold;
    border-radius: 3px;
}

.account-address {
    line-height: 1.8;
    color: #666;
    font-size: 13px;
}

.account-address strong {
    color: #222;
}

.notification-item {
    padding: 15px;
    border: 1px solid #eee;
    border-radius: 5px;
    margin-bottom: 12px;
}

.notification-item.unread {
    background: #fffaf0;
    border-left: 3px solid #c9a96e;
}

.notification-item h4 {
    font-size: 14px;
    margin-bottom: 6px;
}

.notification-item p {
    font-size: 13px;
    color: #666;
    margin-bottom: 7px;
}

.notification-item small {
    color: #999;
}

.empty-account {
    padding: 30px 15px;
    text-align: center;
    background: #fafafa;
    border: 1px dashed #ddd;
    color: #777;
    font-size: 13px;
}

@media(max-width: 800px) {
    .account-layout {
        grid-template-columns: 1fr;
    }

    .account-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .account-menu button {
        font-size: 12px;
        padding: 12px 8px;
    }
}

@media(max-width: 550px) {
    .account-wrapper {
        padding: 12px;
    }

    .account-content {
        padding: 17px;
    }

    .account-grid {
        grid-template-columns: 1fr;
    }

    .account-field.full {
        grid-column: auto;
    }

    .account-table {
        min-width: 580px;
    }

    .table-scroll {
        overflow-x: auto;
    }
}
</style>
@endpush

@section('content')

<div class="account-wrapper">

    <div class="account-welcome">
        <h1>My Account</h1>
        <p>Welcome back, {{ $user->name }}. Manage your orders and account details here.</p>
    </div>

    @if(session('success'))
        <div class="account-alert account-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="account-alert account-error">
            <strong>Please correct the following errors:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="account-layout">

        {{-- LEFT ACCOUNT MENU --}}
        <aside class="account-sidebar">

            <div class="account-user">
                <div class="account-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
            </div>

            <div class="account-menu">

                <button type="button" class="active" data-section="overview">
                    <span>⌂ &nbsp; Account Overview</span>
                </button>

                <button type="button" data-section="orders">
                    <span>▣ &nbsp; My Orders</span>
                    <span class="menu-count">{{ $ordersCount }}</span>
                </button>

                <button type="button" data-section="addresses">
                    <span>⌖ &nbsp; Address Book</span>
                    <span class="menu-count">{{ $addresses->count() }}</span>
                </button>

                <button type="button" data-section="personal">
                    <span>♙ &nbsp; Personal Information</span>
                </button>

                <button type="button" data-section="security">
                    <span>♢ &nbsp; Login & Security</span>
                </button>

                <button type="button" data-section="notifications">
                    <span>♧ &nbsp; Notifications</span>

                    @if($unreadNotificationsCount > 0)
                        <span class="menu-count">
                            {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                        </span>
                    @endif
                </button>

            </div>
        </aside>

        {{-- RIGHT ACCOUNT CONTENT --}}
        <main class="account-content">

            {{-- OVERVIEW --}}
            <section class="account-section active" id="section-overview">

                <div class="section-heading">
                    <h2>Account Overview</h2>
                    <p>Your account information at a glance.</p>
                </div>

                <div class="account-card">
                    <h3>Welcome, {{ $user->name }}</h3>
                    <p class="account-muted">
                        Manage your shopping experience from one convenient place.
                    </p>
                </div>

                <div class="account-grid">

                    <div class="account-card">
                        <h3>My Orders</h3>
                        <p style="font-size:25px;font-weight:bold;color:#171717;">
                            {{ $ordersCount }}
                        </p>
                        <p class="account-muted">Total orders placed</p>
                        <br>
                        <a href="#" class="account-link" data-open-section="orders">
                            VIEW ORDERS →
                        </a>
                    </div>

                    <div class="account-card">
                        <h3>Saved Addresses</h3>
                        <p style="font-size:25px;font-weight:bold;color:#171717;">
                            {{ $addresses->count() }}
                        </p>
                        <p class="account-muted">Delivery addresses saved</p>
                        <br>
                        <a href="#" class="account-link" data-open-section="addresses">
                            MANAGE ADDRESSES →
                        </a>
                    </div>

                    <div class="account-card">
                        <h3>Personal Information</h3>
                        <p class="account-muted">
                            {{ $user->name }}<br>
                            {{ $user->email }}<br>
                            {{ $user->phone ?: 'Phone number not added' }}
                        </p>
                        <br>
                        <a href="#" class="account-link" data-open-section="personal">
                            EDIT PROFILE →
                        </a>
                    </div>

                    <div class="account-card">
                        <h3>Notifications</h3>
                        <p style="font-size:25px;font-weight:bold;color:#171717;">
                            {{ $unreadNotificationsCount }}
                        </p>
                        <p class="account-muted">Unread notifications</p>
                        <br>
                        <a href="#" class="account-link" data-open-section="notifications">
                            VIEW NOTIFICATIONS →
                        </a>
                    </div>

                </div>

            </section>

            {{-- MY ORDERS --}}
            <section class="account-section" id="section-orders">

                <div class="section-heading">
                    <h2>My Orders</h2>
                    <p>View your recent purchases and order status.</p>
                </div>

                @forelse($orders as $order)

                    <div class="account-card">

                        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">

                            <div>
                                <h3>Order #{{ $order->order_number }}</h3>
                                <p class="account-muted">
                                    {{ $order->created_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            <span class="account-status">
                                {{ $order->status }}
                            </span>

                        </div>

                        <p style="margin:12px 0;color:#444;font-size:13px;">
                            {{ $order->items->count() }} item(s)
                            &nbsp; | &nbsp;
                            Total: <strong>₹{{ number_format($order->total, 2) }}</strong>
                        </p>

                        <a href="{{ route('customer.orders.show', $order->id) }}"
                           class="account-link">
                            VIEW ORDER DETAILS →
                        </a>

                    </div>

                @empty

                    <div class="empty-account">
                        <h3>No Orders Yet</h3>
                        <p>You haven't placed any orders yet.</p>
                    </div>

                @endforelse

                <br>

                <a href="{{ route('customer.orders.index') }}" class="account-btn">
                    VIEW ALL ORDERS
                </a>

            </section>

            {{-- ADDRESS BOOK --}}
           
{{-- ADDRESS BOOK --}}
<section class="account-section" id="section-addresses">

    <div class="section-heading">
        <h2>My Address Book</h2>
        <p>Add, edit and manage your delivery addresses.</p>
    </div>

    {{-- ADD NEW ADDRESS --}}
    <div class="account-card">
        <h3>Add New Address</h3>

       <form action="{{ route('addresses.store') }}" method="POST">
    @csrf
    <input type="hidden" name="return_to" value="account">

            <div class="account-grid">

                <div class="account-field">
                    <label>Address Type</label>
                    <select name="label" required>
                        <option value="">Select Type</option>
                        <option value="Home">Home</option>
                        <option value="Office">Office</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="account-field">
                    <label>Recipient Name</label>
                    <input type="text" name="recipient_name" required>
                </div>

                <div class="account-field">
                    <label>Phone Number</label>
                    <input type="text" name="phone" required>
                </div>

                <div class="account-field">
                    <label>City</label>
                    <input type="text" name="city" required>
                </div>

                <div class="account-field">
                    <label>State</label>
                    <input type="text" name="state" required>
                </div>

                <div class="account-field">
                    <label>Postal Code</label>
                    <input type="text" name="postal_code" required>
                </div>

                <div class="account-field full">
                    <label>Full Address</label>
                    <textarea name="address" required></textarea>
                </div>

            </div>

            <label style="display:block;margin:12px 0 18px;font-size:13px;">
                <input type="checkbox" name="is_default" value="1">
                Set as default delivery address
            </label>

            <button type="submit" class="account-btn">
                SAVE ADDRESS
            </button>
        </form>
    </div>

    {{-- SAVED ADDRESSES --}}
    <h3 style="margin:25px 0 15px;">Saved Addresses</h3>

    @forelse($addresses as $address)

        <div class="account-card">

            <h3>
                {{ $address->label }}

                @if($address->is_default)
                    <span class="default-label">DEFAULT ADDRESS</span>
                @endif
            </h3>

            <div class="account-address">
                <strong>{{ $address->recipient_name }}</strong><br>
                {{ $address->phone }}<br>
                {{ $address->address }}<br>
                {{ $address->city }}, {{ $address->state }}
                - {{ $address->postal_code }}
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:18px;">

                @if(!$address->is_default)
                 <form action="{{ route('addresses.default', $address->id) }}" method="POST">
    @csrf
    <input type="hidden" name="return_to" value="account">
                        <button type="submit" class="account-btn">
                            SET AS DEFAULT
                        </button>
                    </form>
                @endif

               <details style="margin-top:15px;">
    <summary class="account-btn" style="display:inline-block;cursor:pointer;">
        EDIT ADDRESS
    </summary>

    <form action="{{ route('addresses.update', $address->id) }}"
          method="POST"
          style="margin-top:20px;">

        @csrf
        @method('PUT')
        <input type="hidden" name="return_to" value="account">

        <div class="account-grid">

            <div class="account-field">
                <label>Address Type</label>
                <select name="label" required>
                    <option value="Home" {{ $address->label == 'Home' ? 'selected' : '' }}>Home</option>
                    <option value="Office" {{ $address->label == 'Office' ? 'selected' : '' }}>Office</option>
                    <option value="Other" {{ $address->label == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="account-field">
                <label>Recipient Name</label>
                <input type="text" name="recipient_name"
                       value="{{ $address->recipient_name }}" required>
            </div>

            <div class="account-field">
                <label>Phone Number</label>
                <input type="text" name="phone"
                       value="{{ $address->phone }}" required>
            </div>

            <div class="account-field">
                <label>City</label>
                <input type="text" name="city"
                       value="{{ $address->city }}" required>
            </div>

            <div class="account-field">
                <label>State</label>
                <input type="text" name="state"
                       value="{{ $address->state }}" required>
            </div>

            <div class="account-field">
                <label>Postal Code</label>
                <input type="text" name="postal_code"
                       value="{{ $address->postal_code }}" required>
            </div>

            <div class="account-field full">
                <label>Full Address</label>
                <textarea name="address" required>{{ $address->address }}</textarea>
            </div>

        </div>

        <label style="display:block;margin:12px 0 18px;font-size:13px;">
            <input type="checkbox" name="is_default" value="1"
                   {{ $address->is_default ? 'checked' : '' }}>
            Set as default delivery address
        </label>

        <button type="submit" class="account-btn">
            UPDATE ADDRESS
        </button>

    </form>
</details>

                <form action="{{ route('addresses.destroy', $address->id) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this address?')">
                    @csrf
                    <input type="hidden" name="return_to" value="account">
                    @method('DELETE')

                    <button type="submit"
                            class="account-btn"
                            style="background:#a52a2a;color:white;border-color:#a52a2a;">
                        DELETE
                    </button>
                </form>

            </div>

        </div>

    @empty

        <div class="empty-account">
            <h3>No Saved Addresses</h3>
            <p>Add your first delivery address above.</p>
        </div>

    @endforelse

</section>


            {{-- PERSONAL INFORMATION --}}
            <section class="account-section" id="section-personal">

                <div class="section-heading">
                    <h2>Personal Information</h2>
                    <p>Update your personal and contact information.</p>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="account-grid">

                        <div class="account-field">
                            <label>Full Name</label>
                            <input type="text" name="name"
                                   value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="account-field">
                            <label>Email Address</label>
                            <input type="email" name="email"
                                   value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="account-field">
                            <label>Phone Number</label>
                            <input type="text" name="phone"
                                   value="{{ old('phone', $user->phone) }}">
                        </div>

                        <div class="account-field">
                            <label>City</label>
                            <input type="text" name="city"
                                   value="{{ old('city', $user->city) }}">
                        </div>

                        <div class="account-field">
                            <label>State</label>
                            <input type="text" name="state"
                                   value="{{ old('state', $user->state) }}">
                        </div>

                        <div class="account-field">
                            <label>Postal Code</label>
                            <input type="text" name="postal_code"
                                   value="{{ old('postal_code', $user->postal_code) }}">
                        </div>

                        <div class="account-field full">
                            <label>Full Address</label>
                            <textarea name="address">{{ old('address', $user->address) }}</textarea>
                        </div>

                    </div>

                    <button type="submit" class="account-btn">
                        SAVE CHANGES
                    </button>

                </form>

            </section>

            {{-- LOGIN AND SECURITY --}}
            <section class="account-section" id="section-security">

                <div class="section-heading">
                    <h2>Login & Security</h2>
                    <p>Keep your account safe by updating your password.</p>
                </div>

                <div class="account-card">

                    <h3>Change Password</h3>

                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="account-field">
                            <label>Current Password</label>
                            <input type="password" name="current_password"
                                   autocomplete="current-password" required>
                        </div>

                        <div class="account-field">
                            <label>New Password</label>
                            <input type="password" name="password"
                                   autocomplete="new-password" required>
                        </div>

                        <div class="account-field">
                            <label>Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                   autocomplete="new-password" required>
                        </div>

                        <p class="account-muted" style="margin-bottom:15px;">
                            Your new password must contain at least 8 characters.
                        </p>

                        <button type="submit" class="account-btn">
                            UPDATE PASSWORD
                        </button>

                    </form>

                </div>

            </section>

            {{-- NOTIFICATIONS --}}
            <section class="account-section" id="section-notifications">

                <div class="section-heading">
                    <h2>My Notifications</h2>
                    <p>Stay updated about your orders and account.</p>
                </div>

                @forelse($notifications as $notification)

                    <div class="notification-item {{ is_null($notification->read_at) ? 'unread' : '' }}">

                        <h4>
                            {{ $notification->data['title'] ?? 'Notification' }}
                        </h4>

                        <p>
                            {{ $notification->data['message'] ?? '' }}
                        </p>

                        <small>
                            {{ $notification->created_at->format('d M Y, h:i A') }}
                            @if(is_null($notification->read_at))
                                &nbsp; • Unread
                            @endif
                        </small>

                    </div>

                @empty

                    <div class="empty-account">
                        No notifications available.
                    </div>

                @endforelse

                <a href="{{ route('notifications.index') }}" class="account-btn">
                    VIEW ALL NOTIFICATIONS
                </a>

            </section>

        </main>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuButtons = document.querySelectorAll('[data-section]');
    const sections = document.querySelectorAll('.account-section');

    function openSection(sectionName) {

        sections.forEach(function (section) {
            section.classList.remove('active');
        });

        menuButtons.forEach(function (button) {
            button.classList.remove('active');
        });

        const selectedSection = document.getElementById('section-' + sectionName);

        if (selectedSection) {
            selectedSection.classList.add('active');
        }

        const selectedButton = document.querySelector(
            '[data-section="' + sectionName + '"]'
        );

        if (selectedButton) {
            selectedButton.classList.add('active');
        }
    }

    menuButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            openSection(this.dataset.section);
        });
    });

    document.querySelectorAll('[data-open-section]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            openSection(this.dataset.openSection);
        });
    });

    // Reopen the relevant section after a validation error.
    @if($errors->any())
        @if($errors->has('current_password') || $errors->has('password'))
            openSection('security');
        @else
            openSection('personal');
        @endif
    @endif

});
</script>
@endpush
