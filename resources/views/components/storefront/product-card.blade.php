@props(['product'])
<div class="card border rounded-3 h-100 shadow-sm">
    <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
        <img src="{{ $product->image ?: '/storage/placeholder.jpg' }}" alt="{{ $product->name }}" class="card-img-top" style="height:220px;object-fit:cover" loading="lazy">
    </a>
    <div class="card-body d-flex flex-column">
        <h3 class="fs-6 fw-semibold mb-1">{{ $product->name }}</h3>
        <p class="text-[#706f6c] small mb-2 flex-grow-1">{{ $product->short_description }}</p>
        <div class="d-flex align-items-center justify-content-between">
            <span class="fw-bold text-dark">تومان {{ number_format($product->price) }}</span>
            @if ($product->compare_at_price)
                <span class="text-decoration-line-through text-[#706f6c] small">{{ number_format($product->compare_at_price) }}</span>
            @endif
        </div>
        <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-3">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button class="btn btn-primary w-100 btn-sm" type="submit">افزودن به سبد</button>
        </form>
    </div>
</div>
