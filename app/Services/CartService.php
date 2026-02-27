<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'wholesale_cart';

    public function all(): array
    {
        $raw = Session::get(self::SESSION_KEY, []);
        $items = [];
        foreach ($raw as $productId => $boxes) {
            $product = Product::find($productId);
            if (!$product || !$product->is_active || $boxes < 1) {
                continue;
            }
            $boxVolume = $this->boxVolumeM3($product);
            $items[] = [
                'product_id' => $product->id,
                'product' => $product,
                'boxes' => (int) $boxes,
                'total_units' => $product->units_per_box * (int) $boxes,
                'total_weight_kg' => (float) $product->box_weight_kg * (int) $boxes,
                'total_volume_m3' => $boxVolume * (int) $boxes,
                'line_total' => (float) $product->price_per_box * (int) $boxes,
            ];
        }
        return $items;
    }

    public function add(int $productId, int $boxes = 1): void
    {
        $cart = Session::get(self::SESSION_KEY, []);
        $cart[$productId] = ($cart[$productId] ?? 0) + $boxes;
        Session::put(self::SESSION_KEY, $cart);
    }

    public function update(int $productId, int $boxes): void
    {
        $cart = Session::get(self::SESSION_KEY, []);
        if ($boxes < 1) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $boxes;
        }
        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = Session::get(self::SESSION_KEY, []);
        unset($cart[$productId]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function totals(): array
    {
        $items = $this->all();
        $totalBoxes = 0;
        $totalUnits = 0;
        $totalWeightKg = 0.0;
        $totalVolumeM3 = 0.0;
        $subtotal = 0.0;
        foreach ($items as $item) {
            $totalBoxes += $item['boxes'];
            $totalUnits += $item['total_units'];
            $totalWeightKg += $item['total_weight_kg'];
            $totalVolumeM3 += $item['total_volume_m3'];
            $subtotal += $item['line_total'];
        }
        return [
            'total_boxes' => $totalBoxes,
            'total_units' => $totalUnits,
            'total_weight_kg' => round($totalWeightKg, 2),
            'total_weight_tonnes' => round($totalWeightKg / 1000, 3),
            'total_volume_m3' => round($totalVolumeM3, 6),
            'subtotal' => round($subtotal, 2),
        ];
    }

    public function count(): int
    {
        return array_sum(Session::get(self::SESSION_KEY, []));
    }

    public function countBoxes(): int
    {
        return array_sum(Session::get(self::SESSION_KEY, []));
    }

    private function boxVolumeM3(Product $product): float
    {
        if ($product->box_length_cm && $product->box_width_cm && $product->box_height_cm) {
            return (float) $product->box_length_cm * (float) $product->box_width_cm * (float) $product->box_height_cm / 1_000_000;
        }
        return 0.0;
    }
}
