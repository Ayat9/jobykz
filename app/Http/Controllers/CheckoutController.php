<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService
    ) {}

    public function index()
    {
        $items = $this->cartService->all();
        $totals = $this->cartService->totals();

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }

        return view('checkout.index', compact('items', 'totals'));
    }

    public function store(Request $request)
    {
        $items = $this->cartService->all();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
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

        return redirect()->route('order.success')
            ->with('order_number', $order->number);
    }
}
