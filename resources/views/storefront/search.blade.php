<x-layouts.storefront :title="$title ?? 'جستجو'">
    <section class="py-5">
        <div class="container">
            <h1 class="fs-3 fw-bold mb-3">جستجو</h1>
            <form action="{{ route('search') }}" method="GET" class="row g-2 mb-4">
                <div class="col-9 col-md-6">
                    <input type="search" name="q" value="{{ $query }}" class="form-control" placeholder="جستجوی محصول...">
                </div>
                <div class="col-auto"><button class="btn btn-primary">جستجو</button></div>
            </form>
            <div class="row g-3">
                @forelse ($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <x-storefront.product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12"><p class="text-[#706f6c]">نتیجه‌ای یافت نشد.</p></div>
                @endforelse
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </section>
</x-layouts.storefront>
