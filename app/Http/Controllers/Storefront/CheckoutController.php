<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private CartService $carts) {}

    public function index(): RedirectResponse|View
    {
        if ($this->carts->count() === 0) {
            return redirect()->route('cart.index');
        }

        return view('storefront.checkout')->with('title', 'تسویه حساب');
    }
}
