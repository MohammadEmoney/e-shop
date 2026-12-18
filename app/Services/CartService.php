<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Session;

/**
 * Encapsulates all cart operations so controllers stay thin (Single
 * Responsibility). The cart is resolved per-user when authenticated, or via
 * the session id for guests.
 */
class CartService
{
    /**
     * Resolve the current cart (create it when absent).
     */
    public function cart(): Cart
    {
        $user = auth('web')->user();

        return Cart::query()->firstOrCreate(
            $user
                ? ['user_id' => $user->id]
                : ['session_id' => $this->sessionId()],
        );
    }

    /**
     * Add (or increment) a product/variant to the cart.
     */
    public function add(Product $product, ?ProductVariant $variant = null, int $quantity = 1): CartItem
    {
        $quantity = max(1, $quantity);
        $price = $variant?->price ?? $product->price;

        $cart = $this->cart();

        return CartItem::query()->updateOrCreate(
            [
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
            ],
            [
                'quantity' => $quantity,
                'unit_price' => $price,
            ],
        );
    }

    /**
     * The number of distinct line items (used for the nav badge).
     */
    public function count(): int
    {
        return $this->cart()->items()->sum('quantity');
    }

    /**
     * Total cart value in Toman.
     */
    public function total(): int
    {
        return $this->cart()->items->sum(fn (CartItem $item) => $item->quantity * $item->unit_price);
    }

    /**
     * The free-shipping threshold in Toman, or 0 when the feature is disabled.
     */
    public function freeShippingThreshold(): int
    {
        return (int) (app(SettingService::class)->get('free_shipping_threshold') ?? 0);
    }

    /**
     * Whether the current cart qualifies for free shipping.
     */
    public function shippingIsFree(): bool
    {
        $threshold = $this->freeShippingThreshold();

        return $threshold > 0 && $this->total() >= $threshold;
    }

    /**
     * The shipping cost in Toman for the current cart.
     *
     * Returns 0 when the cart total reaches the free-shipping threshold,
     * otherwise the configured base shipping cost.
     */
    public function shippingCost(): int
    {
        if ($this->shippingIsFree()) {
            return 0;
        }

        return (int) (app(SettingService::class)->get('shipping_cost', '45000'));
    }

    /**
     * Guest cart identifier held in the session.
     */
    protected function sessionId(): string
    {
        if (! Session::has('cart_token')) {
            Session::put('cart_token', (string) str()->uuid());
        }

        return Session::get('cart_token');
    }
}
