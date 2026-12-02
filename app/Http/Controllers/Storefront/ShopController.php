<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('storefront.shop', [
            'products' => $products,
            'categories' => Category::query()->whereNull('parent_id')->orderBy('name')->get(),
        ])->with('title', 'محصولات');
    }
}