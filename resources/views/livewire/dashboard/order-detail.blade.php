<section class="py-5">
    <div class="container">
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light mb-3">&larr; بازگشت به سفارش‌ها</a>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h1 class="fs-3 fw-bold mb-0">سفارش #{{ $order->order_number }}</h1>
            <div>
                <span class="badge bg-{{ $order->status === 'paid' ? 'success' : 'warning' }}">{{ $order->status }}</span>
                <span class="text-[#706f6c] small ms-2">{{ $order->created_at?->format('Y/m/d H:i') }}</span>
            </div>
        </div>

        <div class="border rounded-3 bg-white p-4">
            <h2 class="fs-5 fw-bold mb-3">اقلام سفارش</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>محصول</th>
                            <th>قیمت</th>
                            <th>تعداد</th>
                            <th>جمع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    {{ $item->product_name }}
                                    {{ $item->variant_name ? ' - '.$item->variant_name : '' }}
                                </td>
                                <td>{{ number_format($item->unit_price) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->total_price) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="border rounded-3 bg-white p-4 mt-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold">جمع کل</span>
            <span class="fs-5 fw-bold">{{ number_format($order->total) }} تومان</span>
        </div>
    </div>
</section>
