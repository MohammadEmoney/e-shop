<div>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light mb-3">&larr; بازگشت به سفارش‌ها</a>
    <h1 class="fs-3 fw-bold mb-3">سفارش #{{ $order->order_number }}</h1>

    <p class="mb-3">
        <span class="badge bg-{{ $order->status === 'paid' ? 'success' : 'warning' }}">{{ $order->status }}</span>
        <span class="text-[#706f6c] ms-2">{{ $order->created_at?->format('Y/m/d H:i') }}</span>
    </p>

    <h2 class="fs-5 fw-semibold mb-2">اقلام سفارش</h2>
    <table class="table">
        <thead><tr><th>محصول</th><th>قیمت</th><th>تعداد</th><th>جمع</th></tr></thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }} {{ $item->variant_name ? ' - '.$item->variant_name : '' }}</td>
                    <td>{{ number_format($item->unit_price) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->total_price) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="fs-5 fw-bold mt-3">جمع کل: {{ number_format($order->total) }} تومان</div>
</div>
