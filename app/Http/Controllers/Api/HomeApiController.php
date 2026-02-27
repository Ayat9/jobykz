<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CompanySetting;
use App\Models\Product;

class HomeApiController extends Controller
{
    public function settings()
    {
        $settings = CompanySetting::get();
        return response()->json([
            'company_name' => $settings->company_name,
            'address' => $settings->address,
            'phone' => $settings->phone,
            'email' => $settings->email,
            'instagram_url' => $settings->instagram_url,
            'tiktok_url' => $settings->tiktok_url,
            'whatsapp_url' => $settings->whatsapp_url,
            'map_iframe' => $settings->map_iframe,
        ]);
    }

    public function index()
    {
        $settings = CompanySetting::get();
        $categories = Category::withCount('products')->orderBy('name')->get();
        $featuredProducts = Product::where('is_active', true)->with('category')->latest()->take(8)->get();

        return response()->json([
            'settings' => [
                'company_name' => $settings->company_name,
                'address' => $settings->address,
                'phone' => $settings->phone,
                'email' => $settings->email,
                'instagram_url' => $settings->instagram_url,
                'tiktok_url' => $settings->tiktok_url,
                'whatsapp_url' => $settings->whatsapp_url,
                'map_iframe' => $settings->map_iframe,
            ],
            'categories' => $categories,
            'featured_products' => $featuredProducts,
        ]);
    }
}
