<?php

use App\Livewire\Checkout;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\CartService;
use App\Services\PaymentManager;
use Livewire\Livewire;
use Mockery\MockInterface;
use Shetabit\Multipay\RedirectionForm;

it('creates a new shipping address for the customer', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(Checkout::class)
        ->set('province', 'تهران')
        ->set('city', 'تهران')
        ->set('addressLine', 'خیابان آزادی، پلاک ۱')
        ->set('postalCode', '1234567890')
        ->set('addressPhone', '09120000000')
        ->call('addAddress')
        ->assertHasNoErrors()
        ->assertSet('showAddAddress', false);

    $address = Address::query()->firstOrFail();

    expect($address->user_id)->toBe($user->id)
        ->and($address->address_line)->toBe('خیابان آزادی، پلاک ۱')
        ->and($address->is_default)->toBeTrue();
});

it('preselects the customer default address', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $default = Address::factory()->for($user)->create(['is_default' => true]);
    Address::factory()->for($user)->create(['is_default' => false]);

    Livewire::test(Checkout::class)->assertSet('addressId', $default->id);
});

it('places an order with the selected address and payment method', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $address = Address::factory()->for($user)->create(['is_default' => true]);
    app(CartService::class)->add(Product::factory()->create(['price' => 100000]), null, 2);

    Livewire::test(Checkout::class)
        ->set('addressId', $address->id)
        ->set('paymentMethod', 'cod')
        ->call('placeOrder')
        ->assertRedirect(route('order.success'));

    $order = Order::query()->firstOrFail();

    expect($order->payment_method)->toBe('cod')
        ->and($order->subtotal)->toBe(200000)
        ->and($order->shipping_cost)->toBe(45000)
        ->and($order->total)->toBe(245000)
        ->and($order->shipping_address['address_line'])->toBe($address->address_line)
        ->and($order->items)->toHaveCount(1)
        ->and(app(CartService::class)->cart()->items)->toHaveCount(0);
});

it('charges no shipping when the cart total reaches the free-shipping threshold', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Setting::create([
        'key' => 'free_shipping_threshold',
        'value' => '100000',
        'group' => 'shipping',
    ]);

    $address = Address::factory()->for($user)->create(['is_default' => true]);
    app(CartService::class)->add(Product::factory()->create(['price' => 100000]), null, 2);

    Livewire::test(Checkout::class)
        ->set('addressId', $address->id)
        ->set('paymentMethod', 'cod')
        ->call('placeOrder')
        ->assertRedirect(route('order.success'));

    $order = Order::query()->firstOrFail();

    expect($order->subtotal)->toBe(200000)
        ->and($order->shipping_cost)->toBe(0)
        ->and($order->total)->toBe(200000);
});

it('charges shipping below the free-shipping threshold', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Setting::create([
        'key' => 'free_shipping_threshold',
        'value' => '500000',
        'group' => 'shipping',
    ]);

    $address = Address::factory()->for($user)->create(['is_default' => true]);
    app(CartService::class)->add(Product::factory()->create(['price' => 100000]), null, 2);

    Livewire::test(Checkout::class)
        ->set('addressId', $address->id)
        ->set('paymentMethod', 'cod')
        ->call('placeOrder');

    $order = Order::query()->firstOrFail();

    expect($order->shipping_cost)->toBe(45000)
        ->and($order->total)->toBe(245000);
});

it('treats a zero threshold as free shipping disabled', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Setting::create([
        'key' => 'free_shipping_threshold',
        'value' => '0',
        'group' => 'shipping',
    ]);

    $address = Address::factory()->for($user)->create(['is_default' => true]);
    app(CartService::class)->add(Product::factory()->create(['price' => 1000000]));

    Livewire::test(Checkout::class)
        ->set('addressId', $address->id)
        ->set('paymentMethod', 'cod')
        ->call('placeOrder');

    $order = Order::query()->firstOrFail();

    expect($order->shipping_cost)->toBe(45000);
});

it('renders the free-shipping progress indicator on the cart page', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Setting::create([
        'key' => 'free_shipping_threshold',
        'value' => '100000',
        'group' => 'shipping',
    ]);

    app(CartService::class)->add(Product::factory()->create(['price' => 60000]), null, 1);

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('ارسال رایگان')
        ->assertSee('سفارش بالای 100,000 تومان')
        ->assertSee('فقط 40,000 تومان تا ارسال رایگان');
});

it('renders the unlocked state when the cart reaches the free-shipping threshold', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Setting::create([
        'key' => 'free_shipping_threshold',
        'value' => '100000',
        'group' => 'shipping',
    ]);

    app(CartService::class)->add(Product::factory()->create(['price' => 100000]), null, 2);

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('ارسال رایگان فعال شد');
});

it('hides the free-shipping progress indicator when the threshold is disabled', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Setting::create([
        'key' => 'free_shipping_threshold',
        'value' => '0',
        'group' => 'shipping',
    ]);

    app(CartService::class)->add(Product::factory()->create(['price' => 60000]), null, 1);

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertDontSee('ارسال رایگان');
});

it('rejects an address owned by another customer', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $address = Address::factory()->for($user)->create();
    $otherAddress = Address::factory()->create();
    app(CartService::class)->add(Product::factory()->create());

    Livewire::test(Checkout::class)
        ->set('addressId', $otherAddress->id)
        ->set('paymentMethod', 'cod')
        ->call('placeOrder')
        ->assertHasErrors(['addressId']);

    expect(Address::query()->whereKey($address->id)->exists())->toBeTrue()
        ->and(Order::query()->count())->toBe(0);
});

it('rejects a payment method that is not enabled', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $address = Address::factory()->for($user)->create();
    app(CartService::class)->add(Product::factory()->create());

    Livewire::test(Checkout::class)
        ->set('addressId', $address->id)
        ->set('paymentMethod', 'bitcoin')
        ->call('placeOrder')
        ->assertHasErrors(['paymentMethod']);

    expect(Order::query()->count())->toBe(0);
});

it('redirects online payments to the payment page', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $address = Address::factory()->for($user)->create();
    app(CartService::class)->add(Product::factory()->create());

    $component = Livewire::test(Checkout::class)
        ->set('addressId', $address->id)
        ->set('paymentMethod', 'online')
        ->call('placeOrder');

    $order = Order::query()->firstOrFail();

    $component->assertRedirect(route('payment.start', $order));
});

it('requires authentication to start a payment', function () {
    $order = Order::factory()->create([
        'payment_method' => 'online',
        'status' => Order::STATUS_PENDING,
    ]);

    $this->get(route('payment.start', $order))->assertRedirect(route('login'));
});

it('forbids starting a payment for another customer order', function () {
    $order = Order::factory()->create([
        'payment_method' => 'online',
        'status' => Order::STATUS_PENDING,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('payment.start', $order))
        ->assertForbidden();
});

it('renders the gateway redirect page for the order owner', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create([
        'payment_method' => 'online',
        'status' => Order::STATUS_PENDING,
    ]);

    $this->mock(PaymentManager::class, function (MockInterface $mock) {
        $mock->shouldReceive('redirectForm')
            ->once()
            ->andReturn(new RedirectionForm('https://sandbox.zarinpal.com/pg/StartPay/A00000000000000000000000000000000000'));
    });

    $this->actingAs($user)
        ->get(route('payment.start', $order))
        ->assertOk()
        ->assertSee('https://sandbox.zarinpal.com/pg/StartPay/A00000000000000000000000000000000000', false)
        ->assertSee($order->order_number);
});

it('redirects to success after a successful payment callback', function () {
    $order = Order::factory()->create([
        'payment_method' => 'online',
        'status' => Order::STATUS_PENDING,
    ]);

    $this->mock(PaymentManager::class, function (MockInterface $mock) use ($order) {
        $mock->shouldReceive('verify')
            ->once()
            ->withArgs(fn (Order $verified) => $verified->is($order))
            ->andReturn(true);
    });

    $this->get(route('payment.callback', $order))->assertRedirect(route('order.success'));
});

it('redirects to failure when payment verification fails', function () {
    $order = Order::factory()->create([
        'payment_method' => 'online',
        'status' => Order::STATUS_PENDING,
    ]);

    $this->mock(PaymentManager::class, function (MockInterface $mock) {
        $mock->shouldReceive('verify')->once()->andThrow(new RuntimeException('verification failed'));
    });

    $this->get(route('payment.callback', $order))->assertRedirect(route('order.failed'));
});
