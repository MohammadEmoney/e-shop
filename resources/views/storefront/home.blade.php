<x-layouts.storefront :title="$title ?? config('app.name')">
    {{-- Hero (template Hero.tsx): full-width photo + cream collection card --}}
    <section class="fur-hero">
        <img src="{{ asset('front/src/assets/photos/hero.webp') }}"
             alt="صندلی حصیری و دکوراسیون اتاق نشیمن روشن"
             class="fur-hero-img" fetchpriority="high">
        <div class="fur-hero-card">
            <p class="fur-hero-eyebrow">کالکشن جدید رسیده است</p>
            <h1 class="fur-hero-title">کالکشن جدید<br>ما را کشف کنید</h1>
            <p class="mt-3 mb-0 fs-5 fw-medium text-dark">
                بهترین انتخاب‌ها برای کوچولوهای شما، با کیفیتی که می‌توانید به آن اعتماد کنید.
            </p>
            <a href="{{ route('shop.index') }}" class="btn btn-lg btn-primary mt-4 mt-lg-5">خرید کنید</a>
        </div>
    </section>

    {{-- Browse the range (template BrowseRange.tsx) --}}
    <section class="container-page pt-5" aria-labelledby="range-title" data-reveal>
        <div class="text-center">
            <h2 id="range-title" class="fur-section-title">دسته‌بندی‌ها</h2>
            <p class="fur-section-subtitle">برای هر سلیقه و هر کوچولو، یک انتخاب مناسب</p>
        </div>

        @php
            $rangeImages = [
                asset('front/src/assets/photos/range-dining.webp'),
                asset('front/src/assets/photos/range-living.webp'),
                asset('front/src/assets/photos/range-bedroom.webp'),
            ];
        @endphp

        <ul class="list-unstyled mx-auto mt-4 mb-0 row g-3 g-sm-4 justify-content-center" style="max-width:73.9375rem">
            @forelse ($categories as $category)
                <li class="col-4">
                    <a href="{{ route('category.show', $category) }}" class="fur-range-link">
                        <span class="fur-range-img-wrap">
                            <img src="{{ $category->image ?: $rangeImages[$loop->index % count($rangeImages)] }}"
                                 alt="" class="fur-range-img" loading="lazy">
                        </span>
                        <span class="fur-range-label">{{ $category->name }}</span>
                        <span class="small" style="color: var(--fur-muted)">{{ $category->products_count }} محصول</span>
                    </a>
                </li>
            @empty
                <li class="col-12"><p class="text-center mb-0" style="color: var(--fur-muted)">دسته‌ای یافت نشد.</p></li>
            @endforelse
        </ul>
    </section>

    {{-- Our products (template OurProducts.tsx) --}}
    <section id="products" class="container-page pt-5" aria-labelledby="products-title" data-reveal>
        <h2 id="products-title" class="fur-section-title">جدیدترین محصولات</h2>

        <div class="row g-3 g-sm-4 mt-3 mx-auto" style="max-width:77.25rem">
            @forelse ($featured as $product)
                <div class="col-6 col-lg-3 d-flex">
                    <x-storefront.product-card :product="$product" />
                </div>
            @empty
                <div class="col-12"><p class="text-center mb-0" style="color: var(--fur-muted)">محصولی یافت نشد.</p></div>
            @endforelse
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-primary fw-semibold" style="width:15.3125rem">مشاهده همه</a>
        </div>
    </section>

    {{-- Rooms inspiration (template Rooms.tsx; slider ported as a scroll-snap row) --}}
    <section id="rooms" class="fur-rooms mt-5 py-5" aria-labelledby="rooms-title" data-reveal>
        <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-4 gap-lg-5">
            <div class="flex-shrink-0" style="max-width:26.375rem;margin-inline-start:max(1.25rem,calc(50% - 38.75rem));margin-inline-end:0;width:auto;padding-inline:1.25rem 0">
                <h2 id="rooms-title" class="fur-section-title text-start">بیش از ۵۰ اتاق زیبا برای الهام گرفتن</h2>
                <p class="mt-2 mb-0 fw-medium" style="color:#616161;max-width:23rem">
                    طراحان ما نمونه‌های زیبای زیادی از اتاق‌ها آماده کرده‌اند تا از آن‌ها ایده بگیرید.
                </p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary mt-4 fw-semibold px-0" style="width:11rem">بیشتر ببینید</a>
            </div>

            @php
                $rooms = [
                    ['image' => asset('front/src/assets/photos/room-inner-peace.webp'), 'room' => 'اتاق خواب', 'title' => 'آرامش درونی'],
                    ['image' => asset('front/src/assets/photos/room-bright-dining.webp'), 'room' => 'ناهارخوری', 'title' => 'صبح‌های روشن'],
                    ['image' => asset('front/src/assets/photos/room-soft-retreat.webp'), 'room' => 'اتاق خواب', 'title' => 'خلوت نرم'],
                    ['image' => asset('front/src/assets/photos/room-family-table.webp'), 'room' => 'ناهارخوری', 'title' => 'میز خانواده'],
                ];
            @endphp

            <div class="fur-rooms-track" role="region" aria-label="الهام از اتاق‌ها">
                @foreach ($rooms as $index => $room)
                    <article class="fur-room-slide">
                        <img src="{{ $room['image'] }}" alt="" loading="lazy">
                        <div class="fur-room-caption">
                            <p class="fur-room-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}<span>{{ $room['room'] }}</span></p>
                            <h3 class="fur-room-title">{{ $room['title'] }}</h3>
                        </div>
                        <a href="{{ route('shop.index') }}" class="fur-room-link" aria-label="مشاهده {{ $room['title'] }}">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Gallery collage (template Gallery.tsx) --}}
    @php
        $galleryImages = [
            asset('front/src/assets/photos/gallery-desk.webp'),
            asset('front/src/assets/photos/gallery-armchair.webp'),
            asset('front/src/assets/photos/gallery-stools.webp'),
            asset('front/src/assets/photos/gallery-dining.webp'),
            asset('front/src/assets/photos/gallery-bedroom.webp'),
            asset('front/src/assets/photos/gallery-brick.webp'),
            asset('front/src/assets/photos/gallery-frame.webp'),
            asset('front/src/assets/photos/gallery-kitchen.webp'),
        ];
    @endphp
    <section class="overflow-hidden mt-5 pb-5" aria-labelledby="gallery-title" data-reveal>
        <div class="px-4 text-center">
            <p class="mb-0 fs-5 fw-semibold" style="color:#616161">چیدمان خود را با ما به اشتراک بگذارید</p>
            <h2 id="gallery-title" class="fur-section-title">#{{ config('app.name', 'فروشگاه') }}</h2>
        </div>

        <ul class="fur-gallery-cols list-unstyled mt-4 mb-0 px-4">
            @foreach ($galleryImages as $image)
                <li><img src="{{ $image }}" alt="" loading="lazy"></li>
            @endforeach
        </ul>
    </section>
</x-layouts.storefront>
