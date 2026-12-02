<x-layouts.storefront :title="'تسویه حساب'">
    <section class="py-5">
        <div class="container" style="max-width:640px">
            <h1 class="fs-3 fw-bold mb-4">تسویه حساب</h1>
            <div class="border rounded-3 p-4 bg-white">
                <p class="fs-5 mb-2">مبلغ قابل پرداخت: <strong>{{ number_format($total) }} تومان</strong></p>
                <p class="text-[#706f6c] small mb-4">پرداخت به‌صورت درگاه پرداخت آنلاین انجام می‌شود.</p>
                <a href="{{ route('order.success') }}" class="btn btn-primary w-100">پرداخت و ثبت سفارش</a>
            </div>
        </div>
    </section>
</x-layouts.storefront>
