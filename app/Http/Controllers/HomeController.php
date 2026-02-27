<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanySetting;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $settings = CompanySetting::get();
        $categories = Category::withCount('products')->orderBy('name')->get();
        $featuredProducts = Product::where('is_active', true)->with('category')->latest()->take(8)->get();

        return view('home', compact('settings', 'categories', 'featuredProducts'));
    }
}
