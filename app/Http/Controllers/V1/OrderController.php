<?php

namespace App\Http\Controllers\V1;

use App\Actions\Orders\PlaceOrderAction;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Queries\ListOrdersQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    // List orders visible to the authenticated user.
    public function index(
        Request $request,
        ListOrdersQuery $listOrders
    ) {
        $orders = $listOrders->execute($request->user());

        return response()->json([
            'data' => $orders,
        ], 200);
    }

    // Place a new order using database prices.
    public function store(
        Request $request,
        PlaceOrderAction $placeOrder
    ) {
        $validated = $request->validate([
            'restaurant_id' => [
                'required',
                'integer',
                'exists:restaurants,id',
            ],
            'delivery_area' => [
                'required',
                'string',
                'max:255',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.dish_id' => [
                'required',
                'integer',
                'distinct',
                'exists:dishes,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        $order = $placeOrder->execute(
            $request->user(),
            (int) $validated['restaurant_id'],
            $validated['delivery_area'],
            $validated['items']
        );

        return response()->json([
            'message' => 'Order placed successfully.',
            'data' => $order,
        ], 201);
    }

    // Show one order after checking ownership.
    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        return response()->json([
            'data' => $order->load([
                'customer',
                'restaurant',
                'items.dish',
            ]),
        ], 200);
    }
}
