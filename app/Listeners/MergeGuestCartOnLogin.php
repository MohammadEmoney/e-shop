<?php

namespace App\Listeners;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Session;

/**
 * Migrates the guest cart (keyed by the session cart_token) into the just
 * authenticated user's cart. Runs on the Login event, which fires after the
 * session id is regenerated but the session data (cart_token) is preserved.
 */
class MergeGuestCartOnLogin
{
    public function handle(Login $event): void
    {
        // Nothing to merge when no guest cart token exists in this session.
        if (! Session::has('cart_token')) {
            return;
        }

        $guestCart = Cart::query()
            ->whereNull('user_id')
            ->where('session_id', Session::get('cart_token'))
            ->first();

        if ($guestCart === null || $guestCart->items->isEmpty()) {
            return;
        }

        $user = $event->user;
        if ($user === null) {
            return;
        }

        $userCart = Cart::query()->firstOrCreate(['user_id' => $user->getKey()]);

        foreach ($guestCart->items as $item) {
            CartItem::query()->updateOrCreate(
                [
                    'cart_id' => $userCart->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                ],
                [
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                ],
            );
        }

        // cart_items cascade on cart delete, so removing the guest cart
        // removes the now-duplicated guest line items too.
        $guestCart->delete();
    }
}
