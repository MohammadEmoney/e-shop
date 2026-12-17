<footer id="contact" class="fur-footer mt-auto">
    <div class="container-page pt-5">
        <div class="row g-5">
            <div class="col-12 col-xl-4">
                <p class="mb-0 fs-4 fw-bold text-black">{{ config('app.name', 'فروشگاه') }}.</p>
                <p class="mt-4 mb-0 text-body-secondary" style="color: var(--fur-gray)">
                    فروشگاه آنلاین لباس کودک — بهترین انتخاب‌ها برای کوچولوهای شما.
                </p>
            </div>

            <nav class="col-6 col-md-4 col-xl-2" aria-label="لینک‌ها">
                <h2 class="fur-footer-heading">لینک‌ها</h2>
                <ul class="list-unstyled mt-4 d-flex flex-column gap-3 mb-0">
                    <li><a href="{{ route('home') }}" class="fur-footer-link">خانه</a></li>
                    <li><a href="{{ route('shop.index') }}" class="fur-footer-link">محصولات</a></li>
                    <li><a href="{{ route('blog.index') }}" class="fur-footer-link">مقالات</a></li>
                    <li><a href="{{ route('about') }}" class="fur-footer-link">درباره ما</a></li>
                </ul>
            </nav>

            <nav class="col-6 col-md-4 col-xl-2" aria-label="راهنما">
                <h2 class="fur-footer-heading">راهنما</h2>
                <ul class="list-unstyled mt-4 d-flex flex-column gap-3 mb-0">
                    <li><a href="{{ route('cart.index') }}" class="fur-footer-link">سبد خرید</a></li>
                    <li><a href="{{ route('search') }}" class="fur-footer-link">جستجو</a></li>
                    <li><a href="{{ route('login') }}" class="fur-footer-link">ورود / عضویت</a></li>
                </ul>
            </nav>

            <div class="col-12 col-md-4 col-xl-4">
                <h2 class="fur-footer-heading">تماس</h2>
                <address class="mt-4 mb-0 fst-normal" style="color: var(--fur-gray)">
                    <span class="d-block">فروشگاه آنلاین لباس کودک</span>
                    <span class="d-block">پشتیبانی در تمام روزهای هفته</span>
                </address>
                <a href="{{ route('about') }}" class="fur-footer-link d-inline-block mt-3">درباره ما</a>
            </div>
        </div>

        <div class="mt-5 d-flex flex-wrap align-items-center justify-content-between gap-3 border-top py-4">
            <p class="mb-0 text-black">
                © {{ date('Y') }} {{ config('app.name', 'فروشگاه') }} — کلیه حقوق محفوظ است.
            </p>
            <nav class="d-flex align-items-center gap-3" aria-label="پاصفحه">
                <a href="{{ route('about') }}" class="fur-footer-link">درباره ما</a>
                <a href="{{ route('blog.index') }}" class="fur-footer-link">مقالات</a>
                <a href="{{ route('shop.index') }}" class="fur-footer-link">محصولات</a>
            </nav>
        </div>
    </div>
</footer>
