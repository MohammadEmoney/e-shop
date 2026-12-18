<x-layouts.storefront :title="'سبد خرید'">
    <section class="py-5">
        <div class="container">
            <h1 class="fs-3 fw-bold mb-4">سبد خرید</h1>

            {{-- Mobile-only free-shipping progress indicator. --}}
            <x-free-shipping-progress :subtotal="$total" :threshold="$freeShippingThreshold" />

            @if ($cart->items->isEmpty())
                <p class="text-[#706f6c]">سبد خرید شما خالی است.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">مشاهده محصولات</a>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>محصول</th><th>قیمت</th><th>تعداد</th><th>جمع</th></tr></thead>
                        <tbody>
                            @foreach ($cart->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }} {{ $item->variant?->name ? ' - '.$item->variant->name : '' }}</td>
                                    <td>{{ number_format($item->unit_price) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->quantity * $item->unit_price) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <span class="fs-4 fw-bold">جمع کل: {{ number_format($total) }} تومان</span>
                    <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg">تسویه حساب</a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.storefront>
