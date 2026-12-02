<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerAddressController extends Controller
{
    // Display customer's saved addresses
    public function index()
    {
        $addresses = auth()->user()
            ->addresses()
            ->latest()
            ->get();

        return view('addresses.index', compact('addresses'));
    }

    // Save a new address
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', Rule::in(['Home', 'Office', 'Other'])],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($user, $validated, $request) {
            $makeDefault = $request->boolean('is_default')
                || !$user->addresses()->exists();

            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                ...$validated,
                'is_default' => $makeDefault,
            ]);
        });

        return $this->addressRedirect($request)
            ->with('success', 'Address added successfully.');
    }

    // Update an existing address
    public function update(Request $request, $id)
    {
        $user = auth()->user();

        $address = $user->addresses()->findOrFail($id);

        $validated = $request->validate([
            'label' => ['required', Rule::in(['Home', 'Office', 'Other'])],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($user, $address, $validated, $request) {
            if ($request->boolean('is_default')) {
                $user->addresses()->update(['is_default' => false]);
                $address->is_default = true;
            }

            $address->fill($validated);
            $address->save();
        });

        return $this->addressRedirect($request)
            ->with('success', 'Address updated successfully.');
    }

    // Delete an address
    public function destroy(Request $request, $id)
    {
        $user = auth()->user();

        $address = $user->addresses()->findOrFail($id);

        $wasDefault = $address->is_default;

        DB::transaction(function () use ($user, $address, $wasDefault) {
            $address->delete();

            if ($wasDefault) {
                $nextAddress = $user->addresses()
                    ->oldest()
                    ->first();

                if ($nextAddress) {
                    $nextAddress->update(['is_default' => true]);
                }
            }
        });

        return $this->addressRedirect($request)
            ->with('success', 'Address deleted successfully.');
    }

    // Set an address as default
    public function makeDefault(Request $request, $id)
    {
        $user = auth()->user();

        $address = $user->addresses()->findOrFail($id);

        DB::transaction(function () use ($user, $address) {
            $user->addresses()->update(['is_default' => false]);

            $address->update(['is_default' => true]);
        });

        return $this->addressRedirect($request)
            ->with('success', 'Default address updated successfully.');
    }

    // Choose the correct page after an address action
    private function addressRedirect(Request $request)
    {
        if ($request->input('return_to') === 'account') {
            return redirect()->route('profile.index');
        }

        return redirect()->route('addresses.index');
    }
}
