@php
    $cartCount = app(\App\Services\CartService::class)->count();
    $categories = \App\Models\Category::query()->whereNull('parent_id')->with('children')->orderBy('sort_order')->orderBy('name')->get();
@endphp
<header class="border-b border-[#e3e3e0] bg-white">
    <div class="container d-flex align-items-center justify-content-between py-3 gap-3">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
            {{ config('app.name', 'فروشگاه') }}
        </a>

        <nav class="d-none d-lg-flex align-items-center gap-4">
            <a href="{{ route('shop.index') }}" class="text-dark text-decoration-none">محصولات</a>
            <a href="{{ route('blog.index') }}" class="text-dark text-decoration-none">مقالات</a>
            <a href="{{ route('about') }}" class="text-dark text-decoration-none">درباره ما</a>
            @foreach ($categories->take(3) as $category)
                <a href="{{ route('category.show', $category) }}" class="text-dark text-decoration-none">{{ $category->name }}</a>
            @endforeach
        </nav>
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary ms-3">ورود / ثبت‌نام</a>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('cart.index') }}" class="position-relative text-dark text-decoration-none" title="سبد خرید">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 4H2V6H4.3L7.582 15.025C7.79362 15.6029 8.1773 16.1021 8.68134 16.4552C9.18539 16.8083 9.78556 16.9985 10.401 17H19V15H10.401C9.982 15 9.604 14.735 9.461 14.342L8.973 13H18.246C19.136 13 19.926 12.402 20.169 11.549L21.962 5.275C22.0039 5.12615 22.0109 4.96962 21.9823 4.81763C21.9537 4.66565 21.8904 4.52234 21.7973 4.39889C21.7041 4.27544 21.5837 4.1752 21.4454 4.106C21.3071 4.107 21.1546 4.00053 21 4Z" fill="currentColor"></path>
                </svg>
                @if ($cartCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">{{ $cartCount }}</span>
                @endif
            </a>

            <button class="navbar-toggler d-lg-none border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <svg width="24" height="24" viewBox="0 0 16 16"><path d="M14 10.5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-7a.5.5 0 0 0 0 1h7a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0 0 1h11a.5.5 0 0 0 .5-.5z"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="offcanvas offcanvas-end d-lg-none" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">منو</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-2">
            <a href="{{ route('shop.index') }}" class="text-dark text-decoration-none">محصولات</a>
            <a href="{{ route('blog.index') }}" class="text-dark text-decoration-none">مقالات</a>
            <a href="{{ route('about') }}" class="text-dark text-decoration-none">درباره ما</a>
            <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none">سبد خرید</a>
        </div>
    </div>
</header>