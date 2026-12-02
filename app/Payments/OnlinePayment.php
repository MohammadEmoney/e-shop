<?php

namespace App\Payments;

use App\Contracts\PaymentMethod;
use App\Models\Order;
use App\Services\SettingService;
use Shetabit\Multipay\Invoice;
use Shetabit\Multipay\Payment;

/**
 * Online strategy: routes the customer through a bank gateway via shetabit.
 * The active bank (driver) and the callback URL come from settings / routes.
 */
class OnlinePayment implements PaymentMethod
{
    public function __construct(private SettingService $settings)
    {
    }

    public function key(): string
    {
        return 'online';
    }

    public function label(): string
    {
        return 'پرداخت آنلاین';
    }

    public function pay(Order $order)
    {
        $driver = $this->settings->get('default_online_bank', 'zarinpal');
        // Order total is stored in Toman; shetabit expects Rial.
        $amountRial = $order->total * 10;
        $callback = route('payment.callback', $order);

        $payment = Payment::purchase(
            (new Invoice())->amount($amountRial),
            $callback,
            'پرداخت سفارش #'.$order->order_number,
        )->via($driver);

        return $payment->pay()->render();
    }

    public function verify(Order $order): bool
    {
        $receipt = Payment::verify();

        $order->forceFill([
            'status' => Order::STATUS_PAID,
            'paid_at' => now(),
            'payment_method' => $this->key(),
        ])->save();

        return (bool) $receipt;
    }
}
