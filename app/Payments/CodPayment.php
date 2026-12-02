<?php

namespace App\Payments;

use App\Contracts\PaymentMethod;
use App\Models\Order;

/**
 * Cash-on-delivery strategy: the customer pays on delivery rotation. Order is
 * marked paid only after delivery; pay() just records the method.
 */
class CodPayment implements PaymentMethod
{
    public function key(): string
    {
        return 'cod';
    }

    public function label(): string
    {
        return 'پرداخت در محل';
    }

    public function pay(Order $order)
    {
        $order->forceFill(['status' => Order::STATUS_PENDING, 'payment_method' => $this->key()])->save();

        return redirect()->route('checkout')->with('status', 'سفارش شما با پرداخت در محل ثبت شد.');
    }

    public function verify(Order $order): bool
    {
        $order->forceFill(['status' => Order::STATUS_PAID, 'paid_at' => now()])->save();

        return true;
    }
}
