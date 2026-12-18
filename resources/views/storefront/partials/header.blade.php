@php
    $cartCount = app(\App\Services\CartService::class)->count();
    $categories = \App\Models\Category::query()->whereNull('parent_id')->with('children')->orderBy('sort_order')->orderBy('name')->get();
@endphp
<header class="fur-header">
    <div class="fur-header-inner">
        <a class="fur-logo" href="{{ route('home') }}" aria-label="{{ config('app.name', 'فروشگاه') }}">
            <img src="{{ asset('front/src/assets/logo.svg') }}" alt="" width="50" height="32" class="h-8">
            <span class="fur-logo-name">{{ config('app.name', 'فروشگاه') }}</span>
        </a>

        <nav class="d-none d-lg-block ms-auto" aria-label="اصلی">
            <ul class="mb-0 d-flex list-unstyled align-items-center gap-4 gap-xl-5 ps-0">
                <li><a href="{{ route('home') }}" class="fur-nav-link" @class(['fur-nav-active' => request()->routeIs('home')])>خانه</a></li>
                <li><a href="{{ route('shop.index') }}" class="fur-nav-link" @class(['fur-nav-active' => request()->routeIs('shop.index')])>محصولات</a></li>
                <li><a href="{{ route('blog.index') }}" class="fur-nav-link" @class(['fur-nav-active' => request()->routeIs('blog.index')])>مقالات</a></li>
                <li><a href="{{ route('about') }}" class="fur-nav-link" @class(['fur-nav-active' => request()->routeIs('about')])>درباره ما</a></li>
                @foreach ($categories->take(3) as $category)
                    <li><a href="{{ route('category.show', $category) }}" class="fur-nav-link">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="d-flex align-items-center gap-4 gap-lg-5 ms-auto ms-lg-0">
            @auth
                <a href="{{ route('dashboard') }}" class="fur-icon-link d-none d-sm-grid" aria-label="داشبورد" title="داشبورد">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="fur-icon"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                </a>
            @else
                <a href="{{ route('login') }}" class="fur-icon-link d-none d-sm-grid" aria-label="ورود / ثبت‌نام" title="ورود / ثبت‌نام">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="fur-icon"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                </a>
            @endauth
            <a href="{{ route('search') }}" class="fur-icon-link" aria-label="جستجو" title="جستجو">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" class="fur-icon"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </a>
            <a href="{{ route('cart.index') }}" class="fur-icon-link" aria-label="سبد خرید" title="سبد خرید">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="fur-icon"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.5a1.5 1.5 0 0 0 1.47 1.2h7.9a1.5 1.5 0 0 0 1.47-1.2L20 7H6"/></svg>
                @if ($cartCount > 0)
                    <span class="fur-count">{{ $cartCount }}<span class="visually-hidden"> قلم در سبد</span></span>
                @endif
            </a>

            <button class="fur-icon-link d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="گشودن منو">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
</header>

{{-- Mobile menu offcanvas. Kept outside <header>: .fur-header uses backdrop-filter,
     which creates a containing block that pins the fixed offcanvas to the header and
     pushes its closed (translateX(100%)) position past the viewport, causing horizontal
     scroll on mobile. As a body-level sibling it behaves like a normal fixed overlay. --}}
<div class="offcanvas offcanvas-end d-lg-none" tabindex="-1" id="mobileMenu" aria-label="منو">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">منو</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="بستن"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2">
        <a href="{{ route('home') }}" class="fur-footer-link">خانه</a>
        <a href="{{ route('shop.index') }}" class="fur-footer-link">محصولات</a>
        <a href="{{ route('blog.index') }}" class="fur-footer-link">مقالات</a>
        <a href="{{ route('about') }}" class="fur-footer-link">درباره ما</a>
        <a href="{{ route('cart.index') }}" class="fur-footer-link">سبد خرید</a>
        @auth
            <a href="{{ route('dashboard') }}" class="fur-footer-link">داشبورد</a>
        @else
            <a href="{{ route('login') }}" class="fur-footer-link">ورود / ثبت‌نام</a>
        @endauth
    </div>
</div>
