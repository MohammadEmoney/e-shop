<?php

namespace App\Livewire;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Services\PaymentManager;
use App\Services\SettingService;
use Illuminate\Support\Str;
use Livewire\Component;

class Checkout extends Component
{
    public ?int $addressId = null;

    public string $paymentMethod = '';

    // New address fields
    public string $province = '';

    public string $city = '';

    public string $addressLine = '';

    public string $postalCode = '';

    public string $addressPhone = '';

    public bool $showAddAddress = false;

    public function mount(CartService $carts, PaymentManager $payments): void
    {
        $user = auth('web')->user();

        // Require login to check out.
        if (! $user) {
            $this->redirectRoute('login');
            return;
        }

        $this->addressId = $user->addresses()->where('is_default', true)->value('id')
            ?? $user->addresses()->value('id');

        $methods = $payments->availableMethods();
        if ($methods->isNotEmpty()) {
            $this->paymentMethod = $methods->keys()->first();
        }
    }

    public function addAddress(): void
    {
        $this->validate([
            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'addressLine' => ['required', 'string', 'max:255'],
            'postalCode' => ['nullable', 'string', 'max:20'],
            'addressPhone' => ['nullable', 'string', 'max:20'],
        ]);

        $address = auth('web')->user()->addresses()->create([
            'province' => $this->province,
            'city' => $this->city,
            'address_line' => $this->addressLine,
            'postal_code' => $this->postalCode ?: null,
            'phone' => $this->addressPhone ?: null,
            'is_default' => auth('web')->user()->addresses()->count() === 0,
        ]);

        $this->addressId = $address->id;
        $this->showAddAddress = false;
        $this->reset('province', 'city', 'addressLine', 'postalCode', 'addressPhone');
    }

    public function placeOrder(CartService $carts, PaymentManager $payments): mixed
    {
        $this->validate([
            'addressId' => ['required', 'exists:addresses,id'],
            'paymentMethod' => ['required', 'string'],
        ]);

        $user = auth('web')->user();
        $cart = $carts->cart();
        if ($cart->items->isEmpty()) {
            return $this->redirectRoute('cart.index');
        }

        $address = Address::query()->where('id', $this->addressId)->where('user_id', $user->id)->firstOrFail();

        $subtotal = $cart->items->sum(fn ($i) => $i->quantity * $i->unit_price);
        $shipping = (int) app(SettingService::class)->get('shipping_cost', '45000');

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-'.Str::upper(Str::random(8)),
            'status' => Order::STATUS_PENDING,
            'subtotal' => $subtotal,
            'discount' => 0,
            'shipping_cost' => $shipping,
            'total' => $subtotal + $shipping,
            'payment_method' => $this->paymentMethod,
            'shipping_address' => $address->toArray(),
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_variant_id' => $item->product_variant_id,
                'product_name' => $item->product?->name ?? '',
                'variant_name' => $item->variant?->name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total_price' => $item->quantity * $item->unit_price,
            ]);
        }

        // Clear the cart.
        $cart->items()->delete();

        return $payments->pay($order);
    }

    public function render(): string
    {
        return 'livewire.checkout';
    }
}
