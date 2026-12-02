<x-layouts.storefront :title="'عدم موفقیت سفارش'">
    <section class="py-5 text-center">
        <div class="container">
            <div class="fs-1 mb-3">❌</div>
            <h1 class="fs-3 fw-bold mb-2">پرداخت ناموفق بود</h1>
            <p class="text-[#706f6c] mb-4">در پرداخت شما خطایی رخ داد. لطفاً مجدداً تلاش کنید.</p>
            <a href="{{ route('cart.index') }}" class="btn btn-primary">بازگشت به سبد خرید</a>
        </div>
    </section>
</x-layouts.storefront>
