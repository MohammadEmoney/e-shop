<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function about()
    {
        return view('storefront.about')->with('title', 'درباره ما');
    }
}