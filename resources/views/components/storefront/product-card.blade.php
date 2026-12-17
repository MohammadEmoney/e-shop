@props(['product'])
@php
    $hasDiscount = $product->compare_at_price && $product->compare_at_price > $product->price;
    $discountPercent = $hasDiscount ? round((1 - $product->price / $product->compare_at_price) * 100) : null;
@endphp
<article class="fur-product-card" aria-labelledby="product-{{ $product->id }}">
    <div class="position-relative">
        <a href="{{ route('products.show', $product) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ $product->image ?: asset('storage/placeholder.jpg') }}" alt="" class="fur-product-card-img" loading="lazy">
        </a>
        @if ($hasDiscount)
            <span class="fur-product-badge fur-badge-danger">
                {{ $discountPercent }}%<span class="visually-hidden"> تخفیف</span>
            </span>
        @endif
    </div>

    <div class="px-3 pt-3 pb-4 px-sm-4 pt-sm-4 pb-sm-4 flex-grow-1 d-flex flex-column">
        <h3 class="fur-product-name" id="product-{{ $product->id }}">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </h3>
        <p class="fur-product-desc flex-grow-1">{{ $product->short_description }}</p>
        <p class="fur-price">
            <span><span class="visually-hidden">قیمت: </span>تومان {{ number_format($product->price) }}</span>
            @if ($hasDiscount)
                <del><span class="visually-hidden">قیمت قبلی: </span>{{ number_format($product->compare_at_price) }}</del>
            @endif
        </p>
    </div>

    {{-- Hover/focus overlay (template ProductCard); stays visible on touch devices via CSS. --}}
    <div class="fur-product-overlay">
        <form action="{{ route('cart.add', $product) }}" method="POST" class="w-100 d-flex justify-content-center">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button class="btn btn-fur-light fw-semibold w-100" type="submit" style="max-width:12.625rem">افزودن به سبد</button>
        </form>
        <a href="{{ route('products.show', $product) }}" class="text-white fw-semibold text-decoration-none">مشاهده محصول</a>
    </div>
</article>
