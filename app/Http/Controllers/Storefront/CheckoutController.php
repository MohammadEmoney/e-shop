<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private CartService $carts)
    {
    }

    public function index()
    {
        if ($this->carts->count() === 0) {
            return redirect()->route('cart.index');
        }

        return view('storefront.checkout', ['total' => $this->carts->total()])->with('title', 'تسویه حساب');
    }
}