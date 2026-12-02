<x-layouts.storefront :title="'ثبت سفارش موفق'">
    <section class="py-5 text-center">
        <div class="container">
            <div class="fs-1 mb-3">✅</div>
            <h1 class="fs-3 fw-bold mb-2">سفارش شما با موفقیت ثبت شد</h1>
            <p class="text-[#706f6c] mb-4">از خرید شما سپاسگزاریم. جزئیات سفارش از طریق پیامک ارسال خواهد شد.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">ادامه خرید</a>
        </div>
    </section>
</x-layouts.storefront>
