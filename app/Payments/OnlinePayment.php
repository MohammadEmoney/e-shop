<?php

namespace App\Payments;

use App\Contracts\PaymentMethod;
use App\Models\Order;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Shetabit\Multipay\Constants\IranCurrency;
use Shetabit\Multipay\Payment as MultipayPayment;
use Shetabit\Multipay\RedirectionForm;
use Shetabit\Payment\Facade\Payment as PaymentGateway;

/**
 * Online strategy: routes the customer through a bank gateway via shetabit.
 * The active bank (driver) and the callback URL come from settings / routes.
 */
class OnlinePayment implements PaymentMethod
{
    public function __construct(private SettingService $settings) {}

    public function key(): string
    {
        return 'online';
    }

    public function label(): string
    {
        return 'پرداخت آنلاین';
    }

    public function pay(Order $order): RedirectResponse
    {
        return redirect()->route('payment.start', $order);
    }

    /**
     * Build the gateway redirection form for the order.
     */
    public function redirectForm(Order $order): RedirectionForm
    {
        return $this->gateway($order)->pay();
    }

    public function verify(Order $order): bool
    {
        $driver = $this->driver();

        $receipt = PaymentGateway::via($driver)
            ->config('mode', $this->mode($driver))
            ->amount($this->amount($order))
            ->verify();

        $order->forceFill([
            'status' => Order::STATUS_PAID,
            'paid_at' => now(),
            'payment_method' => $this->key(),
        ])->save();

        return (bool) $receipt;
    }

    /**
     * Purchase the invoice at the bank and return the ready payment instance.
     */
    private function gateway(Order $order): MultipayPayment
    {
        $driver = $this->driver();

        $payment = PaymentGateway::via($driver)
            ->callbackUrl(route('payment.callback', $order))
            ->config('mode', $this->mode($driver))
            ->amount($this->amount($order))
            ->detail('description', 'پرداخت سفارش #'.$order->order_number);

        $payment->purchase();

        return $payment;
    }

    private function amount(Order $order): int
    {
        return config("payment.drivers.{$this->driver()}.currency") === IranCurrency::RIAL
            ? $order->total * 10
            : $order->total;
    }

    private function driver(): string
    {
        return $this->settings->get('default_online_bank', 'zarinpal');
    }

    private function mode(string $driver): string
    {
        return (string) config("payment.drivers.{$driver}.mode", 'normal');
    }
}
