<?php

namespace App\Contracts;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;

/**
 * Strategy contract for a payment method (online / card-to-card / COD).
 *
 * Each implementation encapsulates a distinct payment flow so the checkout
 * can switch strategies without changing its logic (Strategy pattern).
 */
interface PaymentMethod
{
    /**
     * Stable machine key stored on orders (e.g. 'online', 'card_to_card', 'cod').
     */
    public function key(): string;

    /**
     * Human-friendly Persian label shown in the UI.
     */
    public function label(): string;

    /**
     * Start a payment for the order and return a redirect response (to the
     * bank for online, or back to the store for manual methods).
     */
    public function pay(Order $order): RedirectResponse;

    /**
     * Verify / finalize the payment. Returns true when the order is marked paid.
     */
    public function verify(Order $order): bool;
}
