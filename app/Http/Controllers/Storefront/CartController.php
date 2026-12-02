<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $carts)
    {
    }

    public function index()
    {
        $cart = $this->carts->cart();

        return view('storefront.cart', [
            'cart' => $cart,
            'total' => $this->carts->total(),
        ])->with('title', 'سبد خرید');
    }

    public function add(Request $request, int $product)
    {
        $product = Product::query()->where('id', $product)->where('is_active', true)->firstOrFail();
        $variant = $request->filled('variant')
            ? ProductVariant::query()->where('id', $request->integer('variant'))->where('product_id', $product->id)->first()
            : null;

        $this->carts->add($product, $variant, $request->integer('quantity', 1));

        return back()->with('status', 'به سبد خرید اضافه شد.');
    }
}