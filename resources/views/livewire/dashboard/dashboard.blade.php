<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="fs-3 fw-bold mb-1">داشبورد</h1>
                <p class="text-[#706f6c] mb-0">خوش آمدید، {{ auth('web')->user()->name }}</p>
            </div>
            <nav class="d-flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary">سفارش‌ها</a>
                <a href="{{ route('profile') }}" class="btn btn-sm btn-light">پروفایل</a>
                <a href="{{ route('dashboard.password') }}" class="btn btn-sm btn-light">تغییر رمز</a>
                <button wire:click="logout" class="btn btn-sm btn-outline-danger" wire:loading.attr="disabled">
                    خروج
                </button>
            </nav>
        </div>

        <h2 class="fs-5 fw-bold mb-3">سفارش‌های من</h2>

        @forelse (auth('web')->user()->orders()->orderByDesc('id')->get() as $order)
            <div class="border rounded-3 bg-white p-3 mb-2 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="fw-semibold">#{{ $order->order_number }}</span>
                    <span class="badge bg-{{ $order->status === 'paid' ? 'success' : 'warning' }} ms-2">
                        {{ $order->status }}
                    </span>
                    <div class="small text-[#706f6c] mt-1">
                        {{ number_format($order->total) }} تومان — {{ $order->created_at?->format('Y/m/d') }}
                    </div>
                </div>
                <a href="{{ route('dashboard.order', $order) }}" class="btn btn-sm btn-light">جزئیات سفارش</a>
            </div>
        @empty
            <div class="border rounded-3 bg-white p-4 text-center">
                <p class="text-[#706f6c] mb-3">هنوز سفارشی ثبت نکرده‌اید.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">مشاهده محصولات</a>
            </div>
        @endforelse
    </div>
</section>
