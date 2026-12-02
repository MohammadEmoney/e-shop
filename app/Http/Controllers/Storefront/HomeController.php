<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featured = Product::query()
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $categories = Category::query()
            ->whereNull('parent_id')
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('storefront.home', [
            'featured' => $featured,
            'categories' => $categories,
        ])->with('title', config('app.name', 'فروشگاه'));
    }
}