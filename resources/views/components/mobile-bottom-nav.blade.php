@php
    $cartCount = app(\App\Services\CartService::class)->count();
@endphp

<nav class="fur-bottom-nav d-md-none" aria-label="منوی پایین موبایل">

    {{-- Home --}}
    <a
        href="{{ route('home') }}"
        class="fur-bottom-nav-item"
        @class(['active' => request()->routeIs('home')])
    >
        <span class="fur-bottom-nav-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1v-5H9v5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/></svg>
        </span>
        <span class="fur-bottom-nav-label">خانه</span>
    </a>

    {{-- Products --}}
    <a
        href="{{ route('shop.index') }}"
        class="fur-bottom-nav-item {{ request()->routeIs('shop.*') || request()->routeIs('products.*') || request()->routeIs('category.*') ? 'active' : '' }}"
    >
        <span class="fur-bottom-nav-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h2l1.6 8.2A2 2 0 0 0 7.6 14H18a2 2 0 0 0 2-1.4L21 7H6"/><circle cx="8.5" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
        </span>
        <span class="fur-bottom-nav-label">محصولات</span>
    </a>

    {{-- Search (opens full-screen overlay) --}}
    <button
        type="button"
        class="fur-bottom-nav-item fur-bottom-nav-action"
        data-bs-toggle="offcanvas"
        data-bs-target="#furSearchOverlay"
        aria-controls="furSearchOverlay"
        aria-label="جستجو"
    >
        <span class="fur-bottom-nav-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        </span>
        <span class="fur-bottom-nav-label">جستجو</span>
    </button>

    {{-- Cart --}}
    <a
        href="{{ route('cart.index') }}"
        class="fur-bottom-nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }}"
    >
        <span class="fur-bottom-nav-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.5a1.5 1.5 0 0 0 1.47 1.2h7.9a1.5 1.5 0 0 0 1.47-1.2L20 7H6"/></svg>
            @if ($cartCount > 0)
                <span class="fur-bottom-nav-badge">{{ $cartCount > 99 ? '۹۹+' : $cartCount }}</span>
            @endif
        </span>
        <span class="fur-bottom-nav-label">سبد</span>
    </a>

    {{-- Account (dashboard when logged in, login otherwise) --}}
    @auth
        <a
            href="{{ route('dashboard') }}"
            class="fur-bottom-nav-item {{ request()->routeIs('dashboard*') || request()->routeIs('profile') ? 'active' : '' }}"
        >
            <span class="fur-bottom-nav-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            <span class="fur-bottom-nav-label">حساب</span>
        </a>
    @else
        <a
            href="{{ route('login') }}"
            class="fur-bottom-nav-item {{ request()->routeIs('login') ? 'active' : '' }}"
        >
            <span class="fur-bottom-nav-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            <span class="fur-bottom-nav-label">حساب</span>
        </a>
    @endauth

    {{-- Links (opens bottom sheet) --}}
    <button
        type="button"
        class="fur-bottom-nav-item fur-bottom-nav-action"
        data-bs-toggle="offcanvas"
        data-bs-target="#furLinksSheet"
        aria-controls="furLinksSheet"
        aria-label="لینک‌ها"
    >
        <span class="fur-bottom-nav-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h10M4 18h7"/></svg>
        </span>
        <span class="fur-bottom-nav-label">لینک‌ها</span>
    </button>
</nav>

{{-- Search overlay (full screen) --}}
<div class="offcanvas offcanvas-fullscreen fur-search-overlay" tabindex="-1" id="furSearchOverlay" aria-label="جستجو">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title">جستجوی محصول</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="بستن"></button>
    </div>
    <div class="offcanvas-body">
        <form action="{{ route('search') }}" method="GET" class="fur-search-form" role="search">
            <div class="fur-search-field">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" name="q" class="fur-search-input" placeholder="نام محصول را جستجو کنید..." autocomplete="off" autofocus>
            </div>
            <button type="submit" class="btn btn-primary w-100">جستجو</button>
        </form>
    </div>
</div>

{{-- Links bottom sheet --}}
<div class="offcanvas offcanvas-bottom fur-links-sheet" tabindex="-1" id="furLinksSheet" aria-label="لینک‌ها">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">لینک‌های مفید</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="بستن"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-grid gap-2">
            <a href="{{ route('home') }}" class="fur-links-item">خانه</a>
            <a href="{{ route('shop.index') }}" class="fur-links-item">محصولات</a>
            <a href="{{ route('about') }}" class="fur-links-item">درباره ما</a>
            <a href="{{ route('cart.index') }}" class="fur-links-item">سبد خرید</a>
            <a href="{{ route('login') }}" class="fur-links-item">ورود / ثبت‌نام</a>
        </div>
        <p class="fur-links-note mt-4 mb-0">فروشگاه آنلاین لباس کودک — پشتیبانی در تمام روزهای هفته</p>
    </div>
</div>
