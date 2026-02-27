<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private CartService $cartService,
        private PdfInvoiceService $pdfService,
        private OrderNotificationService $notificationService
    ) {}

    public function createFromCart(array $customerData): Order
    {
        $cartItems = $this->cartService->all();
        $totals = $this->cartService->totals();

        $order = Order::create([
            'number' => $this->generateOrderNumber(),
            'customer_name' => $customerData['customer_name'],
            'company_name' => $customerData['company_name'] ?? null,
            'phone' => $customerData['phone'],
            'email' => $customerData['email'] ?? null,
            'city' => $customerData['city'] ?? null,
            'address' => $customerData['address'] ?? null,
            'comment' => $customerData['comment'] ?? null,
            'total_boxes' => $totals['total_boxes'],
            'total_units' => $totals['total_units'],
            'total_weight_kg' => $totals['total_weight_kg'],
            'total_volume_m3' => $totals['total_volume_m3'],
            'subtotal' => $totals['subtotal'],
            'status' => 'new',
        ]);

        foreach ($cartItems as $item) {
            $product = $item['product'];
            $boxVolume = $product->box_length_cm && $product->box_width_cm && $product->box_height_cm
                ? (float) $product->box_length_cm * (float) $product->box_width_cm * (float) $product->box_height_cm / 1_000_000
                : 0;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name_snapshot' => $product->name,
                'sku_snapshot' => $product->sku,
                'price_per_box_snapshot' => $product->price_per_box,
                'boxes' => $item['boxes'],
                'units_per_box_snapshot' => $product->units_per_box,
                'total_units' => $item['total_units'],
                'box_weight_kg_snapshot' => $product->box_weight_kg,
                'total_weight_kg' => $item['total_weight_kg'],
                'box_volume_m3_snapshot' => $boxVolume,
                'total_volume_m3' => $item['total_volume_m3'],
                'line_total' => $item['line_total'],
            ]);
        }

        $this->cartService->clear();

        $this->pdfService->generate($order);
        $this->notificationService->send($order);

        return $order;
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . strtoupper(Str::random(6)) . '-' . now()->format('Ymd');
        } while (Order::where('number', $number)->exists());
        return $number;
    }
}
