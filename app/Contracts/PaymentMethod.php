<?php

namespace App\Contracts;

use App\Models\Order;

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
     * Start a payment for the orderasnd return a Response (a redirect to the
     * bank for online, or a redirect/redirect-back for manual methods).
     */
    public function pay(Order $order);

    /**
     * Verify / finalize the payment. Returns true when the order is marked paid.
     */
    public function verify(Order $order): bool;
}
