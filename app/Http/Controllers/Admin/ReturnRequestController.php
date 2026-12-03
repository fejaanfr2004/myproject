<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use App\Notifications\AdminAlertNotification;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReturnRequestController extends Controller
{
    // Display all return requests
    public function index(Request $request)
    {
        $query = ReturnRequest::with(['order', 'orderItem', 'user'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('order', function ($orderQuery) use ($search) {
                    $orderQuery->where('order_number', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returnRequests = $query->paginate(15)->withQueryString();

        return view('admin.returns.index', compact('returnRequests'));
    }

    // Display one return request
    public function show($id)
    {
        $returnRequest = ReturnRequest::with([
            'order',
            'orderItem',
            'user'
        ])->findOrFail($id);

        return view('admin.returns.show', compact('returnRequest'));
    }

    // Update return and refund details
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'approved', 'rejected', 'completed']),
            ],
            'refund_status' => [
                'required',
                Rule::in(['not_applicable', 'pending', 'processing', 'refunded']),
            ],
            'refund_amount' => ['nullable', 'numeric', 'min:0'],
            'refund_reference' => ['nullable', 'string', 'max:255'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $returnRequest = DB::transaction(function () use ($validated, $id) {

            $returnRequest = ReturnRequest::with(['user', 'order', 'orderItem'])
                ->lockForUpdate()
                ->findOrFail($id);

            if ($returnRequest->status === 'rejected') {
                abort(403, 'A rejected return request cannot be changed.');
            }

            if ($returnRequest->status === 'completed' &&
                $validated['status'] !== 'completed') {
                abort(403, 'A completed return request cannot be reopened.');
            }

            if ($validated['status'] === 'approved' &&
                !$returnRequest->approved_at) {
                $returnRequest->approved_at = now();
            }

            if ($validated['status'] === 'rejected') {
                $returnRequest->rejected_at = now();
                $validated['refund_status'] = 'not_applicable';
                $validated['refund_amount'] = null;
            }

            if ($validated['refund_status'] === 'refunded') {
                if ($validated['status'] !== 'completed') {
                    abort(422, 'Complete the return before marking the refund as refunded.');
                }

                $returnRequest->refunded_at = now();
            }

            $returnRequest->fill($validated);
            $returnRequest->save();

            return $returnRequest;
        });

        ActivityLogger::log(
            'return_updated',
            'Return request #' . $returnRequest->id . ' was updated.',
            $returnRequest
        );

        if ($returnRequest->user) {
            $returnRequest->user->notify(
                new AdminAlertNotification(
                    'Return Request Updated',
                    'Your return request for order #' .
                    $returnRequest->order->order_number .
                    ' is now ' . ucfirst($returnRequest->status) . '.',
                    'success',
                    route('customer.returns.index')
                )
            );
        }

        return redirect()
            ->route('admin.returns.show', $returnRequest->id)
            ->with('success', 'Return request updated successfully.');
    }
}
