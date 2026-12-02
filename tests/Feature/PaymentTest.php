<?php

use App\Models\Order;
use App\Payments\CardToCardPayment;
use App\Payments\CodPayment;
use App\Payments\OnlinePayment;
use App\Services\PaymentManager;
use App\Services\SettingService;

it('resolves the correct strategy for each payment method', function () {
    $manager = app(PaymentManager::class);

    $order = Order::factory()->create(['payment_method' => 'online']);
    expect($manager->resolve($order))->toBeInstanceOf(OnlinePayment::class);

    $order->payment_method = 'card_to_card';
    expect($manager->resolve($order))->toBeInstanceOf(CardToCardPayment::class);

    $order->payment_method = 'cod';
    expect($manager->resolve($order))->toBeInstanceOf(CodPayment::class);
});

it('only exposes the methods enabled in settings', function () {
    app(SettingService::class)->set('payment_methods', json_encode(['online', 'cod']));

    $available = app(PaymentManager::class)->availableMethods();

    expect(array_keys($available))->toBe(['online', 'cod']);
});
