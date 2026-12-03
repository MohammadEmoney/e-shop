<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(private PaymentManager $payments) {}

    public function start(Order $order): Response
    {
        abort_unless(auth('web')->id() === $order->user_id, 403);
        abort_unless($order->payment_method === 'online', 404);
        abort_unless($order->status === Order::STATUS_PENDING, 400);

        return response()->view('storefront.payment-redirect', [
            'order' => $order,
            'form' => $this->payments->redirectForm($order),
        ]);
    }

    public function callback(Order $order): RedirectResponse
    {
        try {
            $paid = $this->payments->verify($order);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('order.failed');
        }

        return $paid
            ? redirect()->route('order.success')
            : redirect()->route('order.failed');
    }
}
