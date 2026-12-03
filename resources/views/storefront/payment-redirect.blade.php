<x-layouts.storefront :title="'انتقال به درگاه پرداخت'">
    <section class="py-5">
        <div class="container" style="max-width:520px">
            <div class="border rounded-3 p-4 bg-white text-center">
                <h1 class="fs-4 fw-bold mb-2">در حال انتقال به درگاه پرداخت</h1>
                <p class="text-[#706f6c] mb-4">
                    سفارش {{ $order->order_number }} به مبلغ
                    {{ number_format($order->total) }} تومان
                </p>

                <form id="payment-redirect-form" method="{{ $form->getMethod() }}"
                      action="{{ $form->getAction() }}">
                    @foreach ($form->getInputs() as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach

                    <button type="submit" class="btn btn-primary w-100">
                        ادامه پرداخت
                    </button>
                </form>

                <p class="text-[#706f6c] small mt-3 mb-0">
                    اگر به‌صورت خودکار منتقل نشدید، دکمه بالا را بزنید.
                </p>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.getElementById('payment-redirect-form')?.submit();
        </script>
    @endpush
</x-layouts.storefront>
