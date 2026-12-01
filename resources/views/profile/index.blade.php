
@extends('layouts.app')

@section('title', 'My Profile | Luxury Fashion Hub')

@push('styles')
<style>
    .profile-container {
        max-width: 1050px;
        margin: 45px auto;
        padding: 20px;
    }

    .profile-heading {
        margin-bottom: 30px;
    }

    .profile-heading h1 {
        color: #171717;
        font-size: 30px;
    }

    .profile-heading p {
        color: #777;
        margin-top: 8px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        padding: 28px;
        margin-bottom: 25px;
    }

    .profile-card h2 {
        color: #171717;
        font-size: 20px;
        margin-bottom: 22px;
        padding-bottom: 14px;
        border-bottom: 1px solid #eee;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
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
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        background: #fff;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #c9a96e;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .profile-btn {
        background: #111;
        color: #c9a96e;
        border: 1px solid #c9a96e;
        padding: 12px 24px;
        font-weight: bold;
        cursor: pointer;
    }

    .profile-btn:hover {
        background: #c9a96e;
        color: #111;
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

    .profile-note {
        color: #888;
        font-size: 13px;
        margin-top: 10px;
    }

    @media(max-width: 650px) {
        .profile-container {
            padding: 15px;
        }

        .profile-card {
            padding: 18px;
        }

        .profile-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full-width {
            grid-column: auto;
        }
    }
</style>
@endpush

@section('content')

<div class="profile-container">

    <div class="profile-heading">
        <h1>My Profile</h1>
        <p>Manage your personal information and account security.</p>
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

    {{-- PERSONAL INFORMATION --}}
    <div class="profile-card">

        <h2>Personal Information</h2>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="profile-grid">

                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="Enter phone number"
                    >
                    @error('phone')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input
                        type="text"
                        name="city"
                        value="{{ old('city', $user->city) }}"
                        placeholder="Enter your city"
                    >
                    @error('city')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>State</label>
                    <input
                        type="text"
                        name="state"
                        value="{{ old('state', $user->state) }}"
                        placeholder="Enter your state"
                    >
                    @error('state')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Postal Code</label>
                    <input
                        type="text"
                        name="postal_code"
                        value="{{ old('postal_code', $user->postal_code) }}"
                        placeholder="Enter postal code"
                    >
                    @error('postal_code')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label>Full Address</label>
                    <textarea
                        name="address"
                        placeholder="Enter your complete delivery address"
                    >{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <button type="submit" class="profile-btn">
                SAVE PROFILE
            </button>

        </form>

    </div>

    {{-- CHANGE PASSWORD --}}
    <div class="profile-card">

        <h2>Change Password</h2>

        <form action="{{ route('profile.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="profile-grid">

                <div class="form-group full-width">
                    <label>Current Password</label>
                    <input
                        type="password"
                        name="current_password"
                        autocomplete="current-password"
                        required
                    >
                    @error('current_password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input
                        type="password"
                        name="password"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                    >
                </div>

            </div>

            <p class="profile-note">
                Your new password must contain at least 8 characters.
            </p>

            <button type="submit" class="profile-btn">
                UPDATE PASSWORD
            </button>

        </form>

    </div>

</div>

@endsection
