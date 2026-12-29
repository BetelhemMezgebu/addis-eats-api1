<?php

namespace App\Http\Controllers\V1;

use App\Actions\Orders\TransitionOrderStatusAction;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use App\Enum\OrderStatus;

class OrderStatusController extends Controller
{
    public function __invoke(
        Request $request,
        Order $order,
        TransitionOrderStatusAction $transitionOrderStatus
    ) {
        // Check whether this user can update this order.
        Gate::authorize('updateStatus', $order);

        // Validate the requested status.
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in(array_column(OrderStatus::cases(), 'value')),
            ],
        ]);

        // Apply the transition rules.
        $updatedOrder = $transitionOrderStatus->execute(
            $order,
            $validated['status']
        );

        return response()->json([
            'message' => 'Order status updated successfully.',
            'data' => $updatedOrder,
        ], 200);
    }
}
