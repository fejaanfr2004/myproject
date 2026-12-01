
@extends('layouts.app')

@section('title', 'My Address Book | Luxury Fashion Hub')

@push('styles')
<style>
    .address-container {
        max-width: 1100px;
        margin: 45px auto;
        padding: 20px;
    }

    .address-heading {
        margin-bottom: 30px;
    }

    .address-heading h1 {
        color: #171717;
        font-size: 30px;
    }

    .address-heading p {
        color: #777;
        margin-top: 8px;
    }

    .address-card {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .address-card h2 {
        color: #171717;
        font-size: 20px;
        margin-bottom: 20px;
        padding-bottom: 13px;
        border-bottom: 1px solid #eee;
    }

    .address-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #333;
        font-weight: bold;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        box-sizing: border-box;
        background: #fff;
    }

    .form-group textarea {
        min-height: 90px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #c9a96e;
    }

    .default-checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #555;
        font-size: 13px;
        margin: 10px 0 18px;
    }

    .default-checkbox input {
        width: auto;
        accent-color: #c9a96e;
    }

    .address-btn {
        background: #111;
        color: #c9a96e;
        border: 1px solid #c9a96e;
        padding: 11px 20px;
        font-weight: bold;
        cursor: pointer;
    }

    .address-btn:hover {
        background: #c9a96e;
        color: #111;
    }

    .delete-btn {
        background: #dc3545;
        color: #fff;
        border: none;
        padding: 10px 16px;
        cursor: pointer;
        font-weight: bold;
    }

    .delete-btn:hover {
        background: #b52a37;
    }

    .success-message {
        background: #d4edda;
        color: #155724;
        padding: 14px 18px;
        margin-bottom: 22px;
        border-radius: 4px;
    }

    .error-message {
        background: #f8d7da;
        color: #721c24;
        padding: 14px 18px;
        margin-bottom: 22px;
        border-radius: 4px;
    }

    .error-text {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .saved-address {
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        padding: 22px;
        margin-bottom: 18px;
        background: #fff;
    }

    .saved-address.is-default {
        border: 2px solid #c9a96e;
        background: #fffdf8;
    }

    .saved-address-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 15px;
    }

    .address-label {
        color: #171717;
        font-size: 17px;
        font-weight: bold;
    }

    .default-badge {
        display: inline-block;
        background: #c9a96e;
        color: #111;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: bold;
        border-radius: 3px;
        margin-left: 8px;
    }

    .address-information {
        color: #666;
        line-height: 1.8;
        margin-bottom: 18px;
    }

    .address-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .edit-details {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .empty-address {
        text-align: center;
        padding: 35px 15px;
        color: #777;
        background: #fafafa;
        border: 1px dashed #ddd;
    }

    @media(max-width: 650px) {
        .address-container {
            padding: 15px;
        }

        .address-card {
            padding: 18px;
        }

        .address-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full-width {
            grid-column: auto;
        }
    }
</style>
@endpush

@section('content')

<div class="address-container">

    <div class="address-heading">
        <h1>My Address Book</h1>
        <p>Save and manage your delivery addresses.</p>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="error-message">
            <strong>Please correct the following errors:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ADD NEW ADDRESS --}}
    <div class="address-card">

        <h2>Add New Address</h2>

        <form action="{{ route('addresses.store') }}" method="POST">
            @csrf

            <div class="address-grid">

                <div class="form-group">
                    <label>Address Type</label>
                    <select name="label" required>
                        <option value="">Select Address Type</option>
                        <option value="Home" {{ old('label') == 'Home' ? 'selected' : '' }}>Home</option>
                        <option value="Office" {{ old('label') == 'Office' ? 'selected' : '' }}>Office</option>
                        <option value="Other" {{ old('label') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Recipient Name</label>
                    <input type="text" name="recipient_name"
                           value="{{ old('recipient_name') }}"
                           placeholder="Enter recipient name" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone"
                           value="{{ old('phone') }}"
                           placeholder="Enter phone number" required>
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city"
                           value="{{ old('city') }}"
                           placeholder="Enter city" required>
                </div>

                <div class="form-group">
                    <label>State</label>
                    <input type="text" name="state"
                           value="{{ old('state') }}"
                           placeholder="Enter state" required>
                </div>

                <div class="form-group">
                    <label>Postal Code</label>
                    <input type="text" name="postal_code"
                           value="{{ old('postal_code') }}"
                           placeholder="Enter postal code" required>
                </div>

                <div class="form-group full-width">
                    <label>Full Delivery Address</label>
                    <textarea name="address"
                              placeholder="House number, street, area, landmark"
                              required>{{ old('address') }}</textarea>
                </div>

            </div>

            <label class="default-checkbox">
                <input type="checkbox" name="is_default" value="1"
                       {{ old('is_default') ? 'checked' : '' }}>
                Set as default delivery address
            </label>

            <button type="submit" class="address-btn">
                SAVE ADDRESS
            </button>

        </form>

    </div>

    {{-- SAVED ADDRESSES --}}
    <div class="address-card">

        <h2>Saved Addresses ({{ $addresses->count() }})</h2>

        @forelse($addresses as $address)

            <div class="saved-address {{ $address->is_default ? 'is-default' : '' }}">

                <div class="saved-address-header">

                    <div class="address-label">
                        {{ $address->label }}

                        @if($address->is_default)
                            <span class="default-badge">DEFAULT ADDRESS</span>
                        @endif
                    </div>

                </div>

                <div class="address-information">
                    <strong>{{ $address->recipient_name }}</strong><br>
                    {{ $address->phone }}<br>
                    {{ $address->address }}<br>
                    {{ $address->city }}, {{ $address->state }}
                    - {{ $address->postal_code }}
                </div>

                <div class="address-actions">

                    @if(!$address->is_default)

                        <form action="{{ route('addresses.default', $address->id) }}"
                              method="POST">
                            @csrf
                            <button type="submit" class="address-btn">
                                SET AS DEFAULT
                            </button>
                        </form>

                    @endif

                    <button type="button" class="address-btn"
                            onclick="document.getElementById('edit-address-{{ $address->id }}').hidden = !document.getElementById('edit-address-{{ $address->id }}').hidden">
                        EDIT ADDRESS
                    </button>

                    <form action="{{ route('addresses.destroy', $address->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this address?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-btn">
                            DELETE
                        </button>
                    </form>

                </div>

                {{-- EDIT ADDRESS FORM --}}
                <div class="edit-details" id="edit-address-{{ $address->id }}" hidden>

                    <h3 style="color:#171717; margin-bottom:18px;">
                        Edit {{ $address->label }} Address
                    </h3>

                    <form action="{{ route('addresses.update', $address->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="address-grid">

                            <div class="form-group">
                                <label>Address Type</label>
                                <select name="label" required>
                                    <option value="Home" {{ $address->label == 'Home' ? 'selected' : '' }}>Home</option>
                                    <option value="Office" {{ $address->label == 'Office' ? 'selected' : '' }}>Office</option>
                                    <option value="Other" {{ $address->label == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Recipient Name</label>
                                <input type="text" name="recipient_name"
                                       value="{{ $address->recipient_name }}" required>
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone"
                                       value="{{ $address->phone }}" required>
                            </div>

                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city"
                                       value="{{ $address->city }}" required>
                            </div>

                            <div class="form-group">
                                <label>State</label>
                                <input type="text" name="state"
                                       value="{{ $address->state }}" required>
                            </div>

                            <div class="form-group">
                                <label>Postal Code</label>
                                <input type="text" name="postal_code"
                                       value="{{ $address->postal_code }}" required>
                            </div>

                            <div class="form-group full-width">
                                <label>Full Delivery Address</label>
                                <textarea name="address" required>{{ $address->address }}</textarea>
                            </div>

                        </div>

                        <label class="default-checkbox">
                            <input type="checkbox" name="is_default" value="1"
                                   {{ $address->is_default ? 'checked' : '' }}>
                            Make this my default address
                        </label>

                        <button type="submit" class="address-btn">
                            UPDATE ADDRESS
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="empty-address">
                <h3>No Saved Addresses</h3>
                <p>Add your first delivery address using the form above.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
