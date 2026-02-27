<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Трубы', 'slug' => 'truby'],
            ['name' => 'Фитинги', 'slug' => 'fitingi'],
            ['name' => 'Крепеж', 'slug' => 'krepezh'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
