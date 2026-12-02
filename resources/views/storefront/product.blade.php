<x-layouts.storefront :title="$product->name" :meta_description="$product->short_description">
    <section class="py-5">
        <div class="container">
            <nav class="small mb-3"><a href="{{ route('shop.index') }}" class="text-decoration-none text-[#706f6c]">محصولات</a> / {{ $product->name }}</nav>
            <div class="row g-4">
                <div class="col-md-6">
                    <img src="{{ $product->image ?: '/storage/placeholder.jpg' }}" alt="{{ $product->name }}" class="img-fluid rounded-3 w-100" style="max-height:520px;object-fit:cover">
                </div>
                <div class="col-md-6">
                    <h1 class="fs-2 fw-bold">{{ $product->name }}</h1>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="fs-3 fw-bold text-dark">تومان {{ number_format($product->price) }}</span>
                        @if ($product->compare_at_price)
                            <span class="text-decoration-line-through text-[#706f6c]">{{ number_format($product->compare_at_price) }}</span>
                        @endif
                    </div>
                    <p class="text-[#706f6c] mb-3">{{ $product->short_description }}</p>
                    <div class="mb-4">{!! $product->description !!}</div>

                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex gap-2 align-items-center">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:90px">
                        <button class="btn btn-primary">افزودن به سبد</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="pb-5">
            <div class="container">
                <h2 class="fs-4 fw-bold mb-4">محصولات مرتبط</h2>
                <div class="row g-3">
                    @foreach ($related as $product)
                        <div class="col-6 col-md-3"><x-storefront.product-card :product="$product" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.storefront>
