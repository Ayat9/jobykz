<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartApiController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function index()
    {
        return response()->json($this->cartPayload());
    }

    private function cartPayload(): array
    {
        $items = $this->cartService->all();
        $totals = $this->cartService->totals();
        $itemsPayload = array_map(fn ($item) => [
            'product_id' => $item['product_id'],
            'product' => $item['product'],
            'boxes' => $item['boxes'],
            'total_units' => $item['total_units'],
            'total_weight_kg' => $item['total_weight_kg'],
            'total_volume_m3' => $item['total_volume_m3'],
            'line_total' => $item['line_total'],
        ], $items);
        return [
            'items' => $itemsPayload,
            'totals' => $totals,
            'cart_box_count' => $this->cartService->countBoxes(),
        ];
    }

    private function cartResponse(string $message)
    {
        return response()->json(['message' => $message, 'cart' => $this->cartPayload()]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'boxes' => 'required|integer|min:1|max:9999',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        if (!$product->is_active) {
            return response()->json(['message' => 'Товар недоступен.'], 422);
        }

        $this->cartService->add($product->id, $validated['boxes']);
        return $this->cartResponse('Добавлено в заказ.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'boxes' => 'required|integer|min:0|max:9999',
        ]);

        $this->cartService->update($validated['product_id'], $validated['boxes']);
        return $this->cartResponse('Корзина обновлена.');
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);
        $this->cartService->remove($validated['product_id']);
        return $this->cartResponse('Позиция удалена.');
    }
}
