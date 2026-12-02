<div>
    <h1 class="fs-3 fw-bold mb-3">داشبورد</h1>
    <p class="text-[#706f6c] mb-3">خوش آمدید، {{ auth('web')->user()->name }}</p>

    <nav class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary">سفارش‌ها</a>
        <a href="{{ route('profile') }}" class="btn btn-sm btn-light">پروفایل</a>
        <a href="{{ route('dashboard.password') }}" class="btn btn-sm btn-light">تغییر رمز</a>
        <button wire:click="logout" class="btn btn-sm btn-outline-danger">خروج</button>
    </nav>

    @forelse (auth('web')->user()->orders()->orderByDesc('id')->get() as $order)
        <div class="card mb-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <strong>#{{ $order->order_number }}</strong>
                    <span class="badge bg-{{ $order->status === 'paid' ? 'success' : 'warning' }} ms-2">{{ $order->status }}</span>
                    <div class="small text-[#706f6c]">{{ number_format($order->total) }} تومان — {{ $order->created_at?->format('Y/m/d') }}</div>
                </div>
                <a href="{{ route('dashboard.order', $order) }}" class="btn btn-sm btn-light">جزئیات</a>
            </div>
        </div>
    @empty
        <p class="text-[#706f6c]">هنوز سفارشی ثبت نکرده‌اید.</p>
    @endforelse
</div>
