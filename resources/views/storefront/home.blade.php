<x-layouts.storefront :title="$title ?? config('app.name')">
    @php
        $banners = ['banner-image1.jpg', 'banner-image2.jpg', 'banner-image3.jpg', 'banner-image5.jpg', 'banner-image6.jpg', 'banner-image7.jpg'];
    @endphp

    {{-- Hero carousel banner --}}
    <section class="bg-white">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner" style="max-height:480px">
                @foreach ($banners as $i => $banner)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        <img src="/img/banners/{{ $banner }}" class="d-block w-100" alt="بنر فروشگاه" style="height:480px;object-fit:cover" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                        <div class="carousel-caption d-none d-md-block">
                            <h1 class="display-6 fw-bold">{{ config('app.name', 'فروشگاه') }}</h1>
                            <p class="fs-5">بهترین انتخاب‌ها برای کوچولوهای شما</p>
                        </div>
                    </div>
                @endforeach
            </div>
            @if (count($banners) > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            @endif
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="fs-4 fw-bold mb-0">دسته‌بندی‌ها</h2>
                <a href="{{ route('shop.index') }}" class="text-primary text-decoration-none">مشاهده همه</a>
            </div>
            <div class="row g-3">
                @forelse ($categories as $category)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('category.show', $category) }}" class="d-block text-decoration-none text-dark">
                            <div class="border rounded-3 p-4 text-center h-100">
                                <div class="fs-5 fw-semibold">{{ $category->name }}</div>
                                <div class="text-[#706f6c] small">{{ $category->products_count }} محصول</div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12"><p class="text-[#706f6c]">دسته‌ای یافت نشد.</p></div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <h2 class="fs-4 fw-bold mb-4">جدیدترین محصولات</h2>
            <div class="row g-3">
                @forelse ($featured as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <x-storefront.product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12"><p class="text-[#706f6c]">محصولی یافت نشد.</p></div>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.storefront>
