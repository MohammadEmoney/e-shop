<?php

namespace App\Services;

use App\Contracts\PaymentMethod;
use App\Models\Order;
use App\Payments\CardToCardPayment;
use App\Payments\CodPayment;
use App\Payments\OnlinePayment;
use Illuminate\Http\RedirectResponse;
use Shetabit\Multipay\RedirectionForm;

/**
 * PaymentManager is the Strategy "context". It maps a payment method key to
 * the matching PaymentMethod strategy and honours the payment settings
 * (which methods are enabled, which banks are available for online).
 */
class PaymentManager
{
    /** @var array<string, PaymentMethod> */
    private array $strategies = [];

    public function __construct(
        private SettingService $settings,
        OnlinePayment $online,
        CardToCardPayment $cardToCard,
        CodPayment $cod,
    ) {
        foreach ([$online, $cardToCard, $cod] as $strategy) {
            $this->strategies[$strategy->key()] = $strategy;
        }
    }

    /**
     * Resolve the strategy for an order based on its stored method.
     */
    public function resolve(Order $order): PaymentMethod
    {
        return $this->strategies[$order->payment_method] ?? throw new \InvalidArgumentException(
            "پرداخت نامعتبر: {$order->payment_method}",
        );
    }

    /**
     * The methods currently enabled in settings.
     *
     * @return array<string, PaymentMethod>
     */
    public function availableMethods(): array
    {
        $keys = $this->settings->getArray('payment_methods', ['online', 'card_to_card', 'cod']);

        return array_intersect_key($this->strategies, array_flip($keys));
    }

    /**
     * Start a payment for an order via its method strategy.
     */
    public function pay(Order $order): RedirectResponse
    {
        return $this->resolve($order)->pay($order);
    }

    /**
     * Build the bank redirection form for an online order.
     */
    public function redirectForm(Order $order): RedirectionForm
    {
        $method = $this->resolve($order);

        if (! $method instanceof OnlinePayment) {
            throw new \InvalidArgumentException(
                "درگاه پرداخت آنلاین برای این سفارش در دسترس نیست: {$order->payment_method}",
            );
        }

        return $method->redirectForm($order);
    }

    /**
     * Finalize a payment.
     */
    public function verify(Order $order): bool
    {
        return $this->resolve($order)->verify($order);
    }
}
