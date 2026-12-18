<?php

namespace App\Livewire;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Services\PaymentManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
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

    public function mount(PaymentManager $payments): void
    {
        $user = auth('web')->user();

        // Require login to check out.
        if (! $user) {
            $this->requireAuth();

            return;
        }

        $this->addressId = $user->addresses()->where('is_default', true)->value('id')
            ?? $user->addresses()->value('id');

        $methods = $payments->availableMethods();
        if ($methods !== []) {
            $this->paymentMethod = array_key_first($methods);
        }
    }

    /**
     * Redirect a guest to login, remembering checkout as the intended page
     * so they are sent back here after authenticating.
     */
    protected function requireAuth(): void
    {
        session(['url.intended' => route('checkout')]);
        $this->redirectRoute('login');
    }

    public function addAddress(): void
    {
        $user = auth('web')->user();
        if (! $user) {
            $this->requireAuth();

            return;
        }

        $this->validate([
            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'addressLine' => ['required', 'string', 'max:255'],
            'postalCode' => ['nullable', 'string', 'max:20'],
            'addressPhone' => ['nullable', 'string', 'max:20'],
        ]);

        $address = $user->addresses()->create([
            'province' => $this->province,
            'city' => $this->city,
            'address_line' => $this->addressLine,
            'postal_code' => $this->postalCode ?: null,
            'phone' => $this->addressPhone ?: null,
            'is_default' => $user->addresses()->count() === 0,
        ]);

        $this->addressId = $address->id;
        $this->showAddAddress = false;
        $this->reset('province', 'city', 'addressLine', 'postalCode', 'addressPhone');
    }

    public function placeOrder(CartService $carts, PaymentManager $payments): mixed
    {
        $user = auth('web')->user();
        if (! $user) {
            $this->requireAuth();

            return null;
        }

        $methodKeys = array_keys($payments->availableMethods());

        $this->validate([
            'addressId' => [
                'required',
                Rule::exists('addresses', 'id')->where('user_id', $user->id),
            ],
            'paymentMethod' => ['required', Rule::in($methodKeys)],
        ]);

        $cart = $carts->cart()->load(['items.product', 'items.variant']);
        if ($cart->items->isEmpty()) {
            return $this->redirectRoute('cart.index');
        }

        $address = $user->addresses()->findOrFail($this->addressId);
        $subtotal = (int) $cart->items->sum(
            fn (CartItem $item) => $item->quantity * $item->unit_price,
        );
        $shipping = $carts->shippingCost();

        $order = DB::transaction(function () use ($cart, $user, $address, $subtotal, $shipping) {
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
                    'product_name' => $item->product->name,
                    'variant_name' => $item->variant?->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->quantity * $item->unit_price,
                ]);
            }

            $cart->items()->delete();

            return $order;
        });

        return $payments->pay($order);
    }

    public function render(): View
    {
        $user = auth('web')->user();
        $carts = app(CartService::class);
        $cart = $carts->cart()->load(['items.product', 'items.variant']);

        $subtotal = (int) $cart->items->sum(
            fn (CartItem $item) => $item->quantity * $item->unit_price,
        );
        $shipping = $carts->shippingCost();

        return view('livewire.checkout', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'addresses' => $user
                ? $user->addresses()->orderByDesc('is_default')->orderBy('id')->get()
                : collect(),
            'paymentMethods' => app(PaymentManager::class)->availableMethods(),
        ]);
    }
}
