<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function index()
    {
        $items = $this->cartService->all();
        $totals = $this->cartService->totals();
        return view('cart.index', compact('items', 'totals'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'boxes' => 'required|integer|min:1|max:9999',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        if (!$product->is_active) {
            return back()->with('error', 'Товар недоступен.');
        }

        $this->cartService->add($product->id, $validated['boxes']);

        return back()->with('success', 'Добавлено в заказ.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'boxes' => 'required|integer|min:0|max:9999',
        ]);

        $this->cartService->update($validated['product_id'], $validated['boxes']);
        return back()->with('success', 'Корзина обновлена.');
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);
        $this->cartService->remove($validated['product_id']);
        return back()->with('success', 'Позиция удалена.');
    }
}
