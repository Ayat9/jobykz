<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');
        if ($categories->isEmpty()) {
            return;
        }

        $products = [
            [
                'category' => 'truby',
                'name' => 'Труба ПНД 32 мм',
                'slug' => 'truba-pnd-32',
                'sku' => 'TP-32',
                'description' => 'Труба полиэтиленовая 32 мм.',
                'price_per_box' => 15000,
                'units_per_box' => 50,
                'box_length_cm' => 100,
                'box_width_cm' => 40,
                'box_height_cm' => 40,
                'box_weight_kg' => 12.5,
            ],
            [
                'category' => 'truby',
                'name' => 'Труба ПНД 50 мм',
                'slug' => 'truba-pnd-50',
                'sku' => 'TP-50',
                'description' => 'Труба полиэтиленовая 50 мм.',
                'price_per_box' => 28000,
                'units_per_box' => 30,
                'box_length_cm' => 120,
                'box_width_cm' => 50,
                'box_height_cm' => 50,
                'box_weight_kg' => 18,
            ],
            [
                'category' => 'fitingi',
                'name' => 'Муфта 32',
                'slug' => 'mufta-32',
                'sku' => 'MF-32',
                'description' => 'Муфта соединительная 32 мм.',
                'price_per_box' => 8500,
                'units_per_box' => 100,
                'box_length_cm' => 30,
                'box_width_cm' => 25,
                'box_height_cm' => 20,
                'box_weight_kg' => 5,
            ],
            [
                'category' => 'fitingi',
                'name' => 'Угол 32',
                'slug' => 'ugol-32',
                'sku' => 'UG-32',
                'description' => 'Угол 90° 32 мм.',
                'price_per_box' => 7200,
                'units_per_box' => 80,
                'box_length_cm' => 28,
                'box_width_cm' => 28,
                'box_height_cm' => 15,
                'box_weight_kg' => 4,
            ],
            [
                'category' => 'krepezh',
                'name' => 'Хомут 32',
                'slug' => 'homut-32',
                'sku' => 'XM-32',
                'description' => 'Хомут крепежный для трубы 32 мм.',
                'price_per_box' => 4500,
                'units_per_box' => 200,
                'box_length_cm' => 40,
                'box_width_cm' => 30,
                'box_height_cm' => 10,
                'box_weight_kg' => 3,
            ],
        ];

        foreach ($products as $p) {
            $cat = $categories->get($p['category']);
            if (!$cat) {
                continue;
            }
            unset($p['category']);
            $p['category_id'] = $cat->id;
            $p['is_active'] = true;
            Product::firstOrCreate(
                ['slug' => $p['slug']],
                $p
            );
        }
    }
}
