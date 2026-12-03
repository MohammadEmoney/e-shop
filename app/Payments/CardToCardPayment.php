<?php

namespace App\Payments;

use App\Contracts\PaymentMethod;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;

/**
 * Card-to-card strategy: the customer transfers to a store card, then the
 * admin confirms. pay() marks the order pending; verify() finalizes it.
 */
class CardToCardPayment implements PaymentMethod
{
    public function key(): string
    {
        return 'card_to_card';
    }

    public function label(): string
    {
        return 'کارت به کارت';
    }

    public function pay(Order $order): RedirectResponse
    {
        $order->forceFill(['status' => Order::STATUS_PENDING, 'payment_method' => $this->key()])->save();

        return redirect()->route('order.success')->with('status', 'مشخصات کارت برای انتقال نمایش داده شد.');
    }

    public function verify(Order $order): bool
    {
        $order->forceFill(['status' => Order::STATUS_PAID, 'paid_at' => now()])->save();

        return true;
    }
}
