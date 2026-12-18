<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(private CartService $carts) {}

    public function index()
    {
        $cart = $this->carts->cart();

        return view('storefront.cart', [
            'cart' => $cart,
            'total' => $this->carts->total(),
            'shipping' => $this->carts->shippingCost(),
            'freeShippingThreshold' => $this->carts->freeShippingThreshold(),
        ])->with('title', 'سبد خرید');
    }

    public function add(Request $request, int $product): RedirectResponse
    {
        $product = Product::query()->with('variants')->where('id', $product)->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'variant' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $variant = null;

        if (! empty($validated['variant'])) {
            $variant = $product->variants->firstWhere('id', (int) $validated['variant']);

            if (! $variant || ! $variant->is_active) {
                throw ValidationException::withMessages([
                    'variant' => 'تنوع انتخاب‌شده برای این محصول موجود نیست.',
                ]);
            }
        } elseif ($product->variants->isNotEmpty()) {
            throw ValidationException::withMessages([
                'variant' => 'لطفاً یک تنوع از محصول انتخاب کنید.',
            ]);
        }

        $quantity = (int) ($validated['quantity'] ?? 1);
        $availableStock = $variant?->stock ?? $product->stock;

        if ($quantity > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => $availableStock > 0
                    ? "حداکثر موجودی {$availableStock} عدد است."
                    : 'این محصول ناموجود است.',
            ]);
        }

        $this->carts->add($product, $variant, $quantity);

        return back()->with('status', 'به سبد خرید اضافه شد.');
    }
}
