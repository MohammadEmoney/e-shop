<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $product = Product::query()
            ->with(['variants.optionValues.option', 'category'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('storefront.product', [
            'product' => $product,
            'related' => Product::query()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->where('is_active', true)
                ->orderByDesc('created_at')
                ->limit(4)
                ->get(),
        ])->with('title', $product->name)
          ->with('meta_description', $product->short_description);
    }
}