<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutApiController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService
    ) {}

    public function store(Request $request)
    {
        $items = $this->cartService->all();
        if (empty($items)) {
            return response()->json(['message' => 'Корзина пуста.'], 422);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = $this->orderService->createFromCart($validated);

        return response()->json([
            'message' => 'Заказ оформлен.',
            'order_id' => $order->id,
            'order_number' => $order->number,
        ]);
    }
}
