<x-layouts.storefront :title="$product->name" :meta_description="$product->short_description">
    {{-- Breadcrumb bar (template Breadcrumbs.tsx) --}}
    <nav class="fur-breadcrumb" aria-label="مسیر صفحه">
        <ol class="container-page mb-0 d-flex flex-wrap align-items-center gap-3 py-4 ps-0 list-unstyled">
            <li class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="fur-breadcrumb-link">خانه</a>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
            </li>
            <li class="d-flex align-items-center gap-3">
                <a href="{{ route('shop.index') }}" class="fur-breadcrumb-link">محصولات</a>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
            </li>
            <li class="d-flex align-items-center gap-4">
                <span class="fur-breadcrumb-divider" aria-hidden="true"></span>
                <span aria-current="page" class="text-black">{{ $product->name }}</span>
            </li>
        </ol>
    </nav>

    <section class="container-page py-4 py-lg-5" aria-labelledby="product-title">
        <div class="row g-4 g-lg-5">
            {{-- Product Gallery --}}
            <div class="col-md-6" data-product-gallery>
                @php
                    $galleryImages = $galleryImages ?? [];
                    if ($galleryImages === [] && $product->image) {
                        $galleryImages = [['src' => $product->image, 'thumb' => $product->image]];
                    }
                    if ($galleryImages === []) {
                        $galleryImages = [['src' => '/storage/placeholder.jpg', 'thumb' => '/storage/placeholder.jpg']];
                    }
                    $galleryDiscountPercent = ($product->compare_at_price > $product->price)
                        ? round((1 - $product->price / $product->compare_at_price) * 100)
                        : null;
                @endphp

                <div class="d-flex flex-column-reverse flex-sm-row align-items-center align-items-sm-start gap-3 gap-sm-4">
                    @if (count($galleryImages) > 1)
                        <div class="product-gallery__thumbs flex-sm-column" role="group" aria-label="تصاویر محصول">
                            @foreach ($galleryImages as $index => $image)
                                <button type="button"
                                        class="product-gallery__thumb{{ $index === 0 ? ' is-active' : '' }}"
                                        data-gallery-thumb data-index="{{ $index }}"
                                        data-src="{{ $image['src'] }}"
                                        aria-label="نمایش تصویر {{ $index + 1 }}"
                                        aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                                    <img src="{{ $image['thumb'] }}" alt="" loading="lazy" draggable="false">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="product-gallery__stage fur-gallery-stage flex-grow-1"
                         data-gallery-stage tabindex="0"
                         aria-label="تصویر محصول — برای بزرگ‌نمایی کلیک کنید، با کلیدهای جهت‌دار بین تصاویر جابه‌جا شوید">
                        <img src="{{ $galleryImages[0]['src'] }}"
                             alt="{{ $product->name }}"
                             class="product-gallery__image"
                             id="main-image-display" fetchpriority="high">

                        @if ($galleryDiscountPercent)
                            <span class="fur-discount-badge position-absolute" style="top:1.25rem;inset-inline-end:1.25rem">-{{ $galleryDiscountPercent }}%</span>
                        @endif

                        @if (count($galleryImages) > 1)
                            <button type="button" class="product-gallery__nav product-gallery__nav--prev"
                                    data-gallery-prev aria-label="تصویر قبلی">
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                            </button>
                            <button type="button" class="product-gallery__nav product-gallery__nav--next"
                                    data-gallery-next aria-label="تصویر بعدی">
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
                            </button>
                        @endif

                        <span class="product-gallery__badge product-gallery__badge--counter" data-gallery-counter>
                            {{ count($galleryImages) > 1 ? '1 / ' . count($galleryImages) : '' }}
                        </span>
                        <span class="product-gallery__badge product-gallery__badge--hint" data-gallery-hint>
                            برای بزرگ‌نمایی کلیک کنید
                        </span>
                    </div>
                </div>
            </div>

            {{-- Product Details --}}
            <div class="col-md-6">
                <h1 class="fur-product-title" id="product-title">{{ $product->name }}</h1>

                {{-- Price with discount --}}
                <p class="fur-product-price-row mt-2" id="product-price-wrapper">
                    <span id="product-price">تومان {{ number_format($product->price) }}</span>
                    @if ($product->compare_at_price > $product->price)
                        <del id="product-compare-price">{{ number_format($product->compare_at_price) }}</del>
                        <span class="fur-discount-badge" id="product-discount">
                            {{ round((1 - $product->price / $product->compare_at_price) * 100) }}% تخفیف
                        </span>
                    @endif
                </p>

                <p class="mt-3 mb-0 text-dark" style="max-width:26.5rem">{{ $product->short_description }}</p>

                {{-- Variant selection --}}
                @if ($product->variants->isNotEmpty() && $options->isNotEmpty())
                    @php
                        // Default-selected option value per option dimension.
                        $selectedByOption = $defaultVariant?->optionValues->keyBy('product_option_id') ?? collect();

                        $variantData = $product->variants->map(fn ($v) => [
                            'id' => $v->id,
                            'slug' => $v->slug,
                            'name' => $v->name,
                            'price' => $v->price,
                            'compareAtPrice' => $v->compare_at_price,
                            'stock' => $v->stock,
                            'optionValueIds' => $v->optionValues->pluck('id')->values()->all(),
                        ])->values()->all();

                        $initialStock = $defaultVariant?->stock ?? 0;

                        $colorSwatches = [
                            'سفید' => '#ffffff', 'سفید استخوانی' => '#f5f2e8', 'مشکی' => '#111111',
                            'مشکی تیره' => '#050505', 'خاکستری' => '#808080', 'طوسی' => '#9e9e9e',
                            'دودی' => '#5a5a5a', 'نقره‌ای' => '#c0c0c0', 'طلایی' => '#d4af37',
                            'کرم' => '#f2e3c6', 'بژ' => '#d9c7a7', 'قهوه‌ای' => '#6f4e37',
                            'قهوه‌ای روشن' => '#a67b5b', 'کاکائویی' => '#7b3f00', 'بلوطی' => '#5c3317',
                            'کاراملی' => '#c68e17', 'آبی' => '#2c6fbb', 'سبز' => '#2e8b57',
                            'قرمز' => '#d03030', 'صورتی' => '#f08ba8', 'زرد' => '#f2c94c',
                            'نارنجی' => '#f2994a', 'بنفش' => '#7b4fb5',
                        ];
                    @endphp

                    <script type="application/json" id="product-variants-data">@json(['productSlug' => $product->slug, 'variants' => $variantData])</script>

                    <div id="variant-selector" class="mt-4">
                        @foreach ($options as $option)
                            <div class="mb-3" data-option-group="option-{{ $option->id }}">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fur-option-label">{{ $option->name }}: <span class="text-dark" data-option-selected-for="{{ $option->id }}">{{ $option->values->firstWhere('id', $selectedByOption->get($option->id)?->id)->value ?? $option->values->first()->value }}</span></span>
                                </div>

                                @if ($option->type === \App\Models\ProductOption::TYPE_SELECT)
                                    <select class="form-select fur-select" data-option-id="{{ $option->id }}" data-option-name="{{ $option->name }}">
                                        @foreach ($option->values as $value)
                                            <option value="{{ $value->id }}"
                                                    data-value-slug="{{ $value->slug ?: \Illuminate\Support\Str::slug($value->value) }}"
                                                    @selected($value->id === $selectedByOption->get($option->id)?->id)>
                                                {{ $value->value }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach ($option->values as $value)
                                            @php
                                                $swatch = $colorSwatches[$value->value] ?? null;
                                                $isSelected = $value->id === $selectedByOption->get($option->id)?->id;
                                            @endphp
                                            <button type="button"
                                                    class="btn fur-variant-btn variant-option d-inline-flex align-items-center gap-2{{ $isSelected ? ' btn-secondary' : '' }}"
                                                    data-option-id="{{ $option->id }}"
                                                    data-value-id="{{ $value->id }}"
                                                    data-value-slug="{{ $value->slug ?: \Illuminate\Support\Str::slug($value->value) }}"
                                                    data-label="{{ $value->value }}"
                                                    title="{{ $value->value }}">
                                                @if ($swatch)
                                                    <span class="fur-swatch border" style="background:{{ $swatch }}"></span>
                                                @endif
                                                {{ $value->value }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        <p id="variant-stock" class="small mb-0 fw-semibold {{ $initialStock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $initialStock > 0 ? 'موجود در انبار (' . number_format($initialStock) . ' عدد)' : 'ناموجود' }}
                        </p>
                    </div>
                @endif

                <form action="{{ route('cart.add', $product) }}" method="POST" id="add-to-cart-form" class="mt-4">
                    @csrf
                    <input type="hidden" name="variant" id="selected-variant" value="{{ $defaultVariant?->id ?? '' }}">

                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        {{-- Quantity stepper --}}
                        <div class="fur-qty">
                            <button type="button" class="fur-qty-btn" id="quantity-minus" aria-label="کاهش">−</button>
                            <input type="number"
                                   name="quantity"
                                   id="quantity-input"
                                   value="1"
                                   min="1"
                                   max="{{ max(1, $defaultVariant?->stock ?? $product->stock) }}"
                                   class="fur-qty-input">
                            <button type="button" class="fur-qty-btn" id="quantity-plus" aria-label="افزایش">+</button>
                        </div>

                        <button class="btn btn-fur-outline-dark flex-grow-1 px-4" id="add-to-cart-button" style="max-width:16rem">افزودن به سبد</button>
                    </div>

                    @error('quantity')
                        <p class="small text-danger mb-2 mt-2">{{ $message }}</p>
                    @enderror
                    @error('variant')
                        <p class="small text-danger mb-2 mt-2">{{ $message }}</p>
                    @enderror
                    <p class="small text-danger mb-2 mt-2 d-none" id="quantity-stock-error"></p>
                </form>

                {{-- Template perks + meta (ProductHero.tsx) --}}
                <ul class="list-unstyled d-flex flex-wrap gap-3 mt-4 mb-0 small" style="color:var(--fur-subtle)">
                    <li class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width:.5rem;height:.5rem;background:var(--fur-info)" aria-hidden="true"></span>
                        آماده ارسال
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="color:var(--fur-primary)"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18h-5"/><path d="M15 8h4l3 5v4a1 1 0 0 1-1 1h-2"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
                        ارسال سریع به سراسر کشور
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="color:var(--fur-primary)"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        امکان بازگشت کالا
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="color:var(--fur-primary)"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1 1 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                        ضمانت اصالت کالا
                    </li>
                </ul>

                <dl class="fur-meta d-grid mt-4 pt-4 border-top" style="grid-template-columns:auto auto 1fr;gap:.75rem 1rem">
                    @if ($product->sku)
                        <dt>کالا</dt><span aria-hidden="true">:</span><dd class="mb-0">{{ $product->sku }}</dd>
                    @endif
                    @if ($product->category)
                        <dt>دسته‌بندی</dt><span aria-hidden="true">:</span>
                        <dd class="mb-0"><a href="{{ route('category.show', $product->category) }}">{{ $product->category->name }}</a></dd>
                    @endif
                    @foreach ($attributes as $attribute)
                        <dt>{{ $attribute->name }}</dt><span aria-hidden="true">:</span>
                        <dd class="mb-0">
                            {{ $attribute->values->implode('value', '، ') }}
                        </dd>
                    @endforeach
                    <dt>اشتراک‌گذاری</dt><span aria-hidden="true">:</span>
                    <dd class="mb-0 d-flex align-items-center gap-3">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="اشتراک در فیس‌بوک">
                            <span class="fur-share-icon rounded-full"><svg width="11" height="11" viewBox="0 0 320 512" aria-hidden="true"><path fill="currentColor" d="M80 299.3l0 212.7 116 0 0-212.7 86.5 0 18-97.8-104.5 0 0-34.6c0-51.7 20.3-71.5 72.7-71.5 16.3 0 29.4 .4 37 1.2l0-88.7-58.2 0c-57.4 0-91.9 29.9-91.9 91.7l0 42.1-60.1 0z"/></svg></span>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="اشتراک در لینکدین">
                            <span class="fur-share-icon rounded-sm"><svg width="11" height="11" viewBox="0 0 448 512" aria-hidden="true"><path fill="currentColor" d="M100.3 448l-92.9 0 0-299.1 92.9 0 0 299.1zM53.8 108.1C24.1 108.1 0 83.5 0 53.8 0 39.5 5.7 25.9 15.8 15.8s23.8-15.8 38-15.8 27.9 5.7 38 15.8 15.8 23.8 15.8 38c0 29.7-24.1 54.3-53.8 54.3zM447.9 448l-92.7 0 0-145.6c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7l0 148.1-92.8 0 0-299.1 89.1 0 0 40.8 1.3 0c12.4-23.5 42.7-48.1 42.7-48.1z"/></svg></span>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="اشتراک در توییتر">
                            <span class="fur-share-icon rounded-full"><svg width="10" height="10" viewBox="0 0 512 512" aria-hidden="true"><path fill="currentColor" d="M459.4 151.7c.3 4.5 .3 9.1 .3 13.6l0 42.1-46.2 0c-3.8-13.7-23.5-44.9-62.2-44.9-35.2 0-63.7 26.9-63.7 61.8 0 13 2.9 24.5 6.9 35.9-51.3-2.7-97.2-27-128.4-64.5-5.4 9.2-8.5 19.8-8.5 31.1 0 21.4 10.8 40.3 27.2 51.3-10-0.3-19.5-3.1-27.7-7.7l0 0.8c0 30 21.3 55 49.6 60.7-5.2 1.4-10.6 2.2-16.3 2.2-4 0-7.8-0.4-11.6-1.1 7.8 24.4 30.6 42.2 57.5 42.7-21.1 16.5-47.6 26.3-76.5 26.3-5 0-9.9-0.3-14.7-0.9 27.2 17.5 59.6 27.7 94.4 27.7 113.2 0 175.1-93.8 175.1-175.1l0-8c12-8.7 22.4-19.6 30.7-32.1-11 4.9-22.9 8.2-35.3 9.6 12.7-7.6 22.4-19.6 27-34-11.9 7-25.1 12.2-39.1 15z"/></svg></span>
                        </a>
                    </dd>
                </dl>
            </div>
        </div>
    </section>

    {{-- Description (template ProductTabs: description block) --}}
    <section class="border-top" aria-labelledby="description-title">
        <div class="container-page py-5">
            <h2 id="description-title" class="text-center fs-4 fw-medium text-black mb-4">توضیحات محصول</h2>
            <div class="fur-description">{!! $product->description !!}</div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-top" aria-labelledby="related-title">
            <div class="container-page py-5">
                <h2 id="related-title" class="text-center fs-3 fw-medium text-black mb-4">محصولات مرتبط</h2>
                <div class="row g-3 g-sm-4 mx-auto" style="max-width:77.25rem">
                    @foreach ($related as $relatedProduct)
                        <div class="col-6 col-lg-3 d-flex"><x-storefront.product-card :product="$relatedProduct" /></div>
                    @endforeach
                </div>
                <div class="text-center mt-4">
                    <a href="{{ $product->category ? route('category.show', $product->category) : route('shop.index') }}" class="btn btn-outline-primary fw-semibold" style="width:15.3125rem">مشاهده همه</a>
                </div>
            </div>
        </section>
    @endif

    {{-- Comments (template ProductTabs: reviews block; Livewire component unchanged) --}}
    <section class="border-top" aria-labelledby="comments-title">
        <div class="container-page py-5">
            <h2 id="comments-title" class="fs-4 fw-bold mb-4">نظرات مشتریان</h2>
            <livewire:comments :commentable="$product" />
        </div>
    </section>

    @push('styles')
        <style>
            .product-gallery__stage {
                cursor: zoom-in;
                touch-action: pan-y;
            }

            .product-gallery__stage.is-zoomed {
                cursor: zoom-out;
                touch-action: none;
            }

            .product-gallery__stage:focus-visible {
                outline: 2px solid var(--bs-primary);
                outline-offset: 2px;
            }

            .product-gallery__image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .25s ease, opacity .15s ease;
                user-select: none;
                -webkit-user-drag: none;
            }

            .product-gallery__image.is-panning {
                transition: none;
            }

            .product-gallery__image.is-switching {
                opacity: 0;
            }

            .product-gallery__nav {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                z-index: 2;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.5rem;
                height: 2.5rem;
                border: 0;
                border-radius: 50%;
                background: rgba(255, 255, 255, .9);
                color: #212529;
                box-shadow: 0 2px 8px rgba(0, 0, 0, .18);
            }

            .product-gallery__nav:hover,
            .product-gallery__nav:focus-visible {
                background: #fff;
            }

            .product-gallery__nav--prev { inset-inline-start: .75rem; }
            .product-gallery__nav--next { inset-inline-end: .75rem; }

            .product-gallery__badge {
                position: absolute;
                bottom: .75rem;
                z-index: 2;
                padding: .25rem .6rem;
                border-radius: 999px;
                background: rgba(0, 0, 0, .55);
                color: #fff;
                font-size: .75rem;
                pointer-events: none;
            }

            .product-gallery__badge--counter {
                inset-inline-start: .75rem;
                font-variant-numeric: tabular-nums;
            }

            .product-gallery__badge--counter:empty {
                display: none;
            }

            .product-gallery__badge--hint {
                inset-inline-end: .75rem;
            }

            .product-gallery__stage.is-zoomed .product-gallery__badge--hint {
                display: none;
            }

            .product-gallery__thumbs {
                display: flex;
                gap: .5rem;
                overflow-x: auto;
                padding-bottom: .25rem;
            }

            @media (min-width: 576px) {
                .product-gallery__thumbs {
                    overflow: visible;
                    padding-bottom: 0;
                }
            }

            .product-gallery__thumb {
                flex: 0 0 auto;
                width: 4.75rem;
                height: 5rem;
                padding: 0;
                border: 0;
                border-radius: .625rem;
                overflow: hidden;
                background: var(--fur-highlight, #f9f1e7);
                opacity: .6;
                transition: opacity .15s ease, box-shadow .15s ease;
            }

            .product-gallery__thumb img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .product-gallery__thumb:hover {
                opacity: .85;
            }

            .product-gallery__thumb:focus-visible {
                outline: 2px solid var(--bs-primary);
                outline-offset: 2px;
                opacity: 1;
            }

            .product-gallery__thumb.is-active {
                box-shadow: 0 0 0 2px var(--bs-primary);
                opacity: 1;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('add-to-cart-form');
                const variantInput = document.getElementById('selected-variant');
                const priceEl = document.getElementById('product-price');
                const compareEl = document.getElementById('product-compare-price');
                const discountEl = document.getElementById('product-discount');
                const stockEl = document.getElementById('variant-stock');
                const quantityInput = document.getElementById('quantity-input');
                const stockError = document.getElementById('quantity-stock-error');
                const submitButton = document.getElementById('add-to-cart-button');
                const format = (number) => new Intl.NumberFormat('fa-IR').format(number);

                let currentStock = Number(quantityInput.getAttribute('max'));

                /* ---------- Gallery ---------- */
                const gallery = document.querySelector('[data-product-gallery]');
                const stage = gallery?.querySelector('[data-gallery-stage]');
                const mainImage = document.getElementById('main-image-display');
                const thumbs = Array.from(gallery?.querySelectorAll('[data-gallery-thumb]') ?? []);
                const counter = gallery?.querySelector('[data-gallery-counter]');

                if (stage && mainImage) {
                    const MAX_ZOOM = 4;
                    const pointers = new Map();
                    let currentIndex = 0;
                    let scale = 1;
                    let pinned = false;
                    let moved = false;
                    let downPosition = null;
                    let pinchStartDistance = 0;
                    let pinchStartScale = 1;

                    const clampScale = (value) => Math.min(MAX_ZOOM, Math.max(1, value));

                    function applyZoom(origin) {
                        if (origin) {
                            mainImage.style.transformOrigin = origin.x + '% ' + origin.y + '%';
                        }

                        mainImage.style.transform = scale > 1 ? 'scale(' + scale + ')' : '';
                        stage.classList.toggle('is-zoomed', scale > 1);

                        if (scale <= 1) {
                            pinned = false;
                            mainImage.classList.remove('is-panning');
                        }
                    }

                    function setZoom(nextScale, origin) {
                        scale = clampScale(nextScale);
                        applyZoom(origin);
                    }

                    function resetZoom() {
                        setZoom(1);
                    }

                    function originAt(clientX, clientY) {
                        const rect = stage.getBoundingClientRect();

                        return {
                            x: Math.min(100, Math.max(0, (clientX - rect.left) / rect.width * 100)),
                            y: Math.min(100, Math.max(0, (clientY - rect.top) / rect.height * 100)),
                        };
                    }

                    function selectImage(index, scrollThumb = true) {
                        if (thumbs.length === 0) {
                            return;
                        }

                        currentIndex = ((index % thumbs.length) + thumbs.length) % thumbs.length;
                        resetZoom();

                        const src = thumbs[currentIndex].dataset.src;

                        if (mainImage.getAttribute('src') !== src) {
                            mainImage.classList.add('is-switching');

                            const preloaded = new Image();
                            preloaded.onload = function () {
                                mainImage.src = preloaded.src;
                                mainImage.classList.remove('is-switching');
                            };
                            preloaded.onerror = function () {
                                mainImage.classList.remove('is-switching');
                            };
                            preloaded.src = src;
                        }

                        thumbs.forEach(function (thumb, i) {
                            const active = i === currentIndex;
                            thumb.classList.toggle('is-active', active);
                            thumb.setAttribute('aria-pressed', String(active));
                        });

                        if (counter) {
                            counter.textContent = format(currentIndex + 1) + ' / ' + format(thumbs.length);
                        }

                        if (scrollThumb) {
                            thumbs[currentIndex].scrollIntoView({ block: 'nearest', inline: 'nearest' });
                        }
                    }

                    thumbs.forEach(function (thumb, i) {
                        thumb.addEventListener('click', function () { selectImage(i); });
                    });

                    gallery.querySelector('[data-gallery-prev]')?.addEventListener('click', function (event) {
                        event.stopPropagation();
                        selectImage(currentIndex - 1);
                    });

                    gallery.querySelector('[data-gallery-next]')?.addEventListener('click', function (event) {
                        event.stopPropagation();
                        selectImage(currentIndex + 1);
                    });

                    if (thumbs.length > 1) {
                        selectImage(0, false);

                        const preloadAll = function () {
                            thumbs.forEach(function (thumb) {
                                const img = new Image();
                                img.src = thumb.dataset.src;
                            });
                        };

                        if ('requestIdleCallback' in window) {
                            requestIdleCallback(preloadAll, { timeout: 2000 });
                        } else {
                            setTimeout(preloadAll, 500);
                        }
                    }

                    const isNavButton = (event) => event.target.closest('[data-gallery-prev], [data-gallery-next]');

                    stage.addEventListener('pointerdown', function (event) {
                        if (isNavButton(event)) {
                            return;
                        }

                        pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });
                        downPosition = { x: event.clientX, y: event.clientY };
                        moved = false;
                        stage.setPointerCapture?.(event.pointerId);

                        if (pointers.size === 2) {
                            const [a, b] = Array.from(pointers.values());
                            pinchStartDistance = Math.hypot(a.x - b.x, a.y - b.y);
                            pinchStartScale = scale;
                        }
                    });

                    stage.addEventListener('pointermove', function (event) {
                        if (isNavButton(event)) {
                            return;
                        }

                        if (pointers.has(event.pointerId)) {
                            pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });

                            if (downPosition && Math.hypot(event.clientX - downPosition.x, event.clientY - downPosition.y) > 6) {
                                moved = true;
                            }

                            mainImage.classList.add('is-panning');

                            if (pointers.size === 2 && pinchStartDistance > 0) {
                                const [a, b] = Array.from(pointers.values());
                                const distance = Math.hypot(a.x - b.x, a.y - b.y);
                                setZoom(pinchStartScale * distance / pinchStartDistance,
                                    originAt((a.x + b.x) / 2, (a.y + b.y) / 2));

                                return;
                            }

                            if (scale > 1) {
                                applyZoom(originAt(event.clientX, event.clientY));
                            }

                            return;
                        }

                        if (event.pointerType === 'mouse' && !pinned) {
                            mainImage.classList.add('is-panning');
                            setZoom(2, originAt(event.clientX, event.clientY));
                        }
                    });

                    function endPointer(event) {
                        pointers.delete(event.pointerId);

                        if (pointers.size === 0) {
                            mainImage.classList.remove('is-panning');
                        }
                    }

                    stage.addEventListener('pointerup', endPointer);
                    stage.addEventListener('pointercancel', endPointer);

                    stage.addEventListener('pointerleave', function () {
                        if (!pinned) {
                            resetZoom();
                        }
                    });

                    stage.addEventListener('click', function (event) {
                        if (isNavButton(event)) {
                            return;
                        }

                        if (moved) {
                            moved = false;

                            return;
                        }

                        if (pinned) {
                            resetZoom();
                        } else {
                            pinned = true;
                            setZoom(Math.max(scale, 2), originAt(event.clientX, event.clientY));
                        }
                    });

                    stage.addEventListener('wheel', function (event) {
                        if (scale <= 1) {
                            return;
                        }

                        event.preventDefault();
                        setZoom(scale * (event.deltaY < 0 ? 1.15 : 1 / 1.15), originAt(event.clientX, event.clientY));
                    }, { passive: false });

                    stage.addEventListener('keydown', function (event) {
                        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                            const isRtl = document.documentElement.dir === 'rtl';
                            const delta = (event.key === 'ArrowLeft' ? 1 : -1) * (isRtl ? 1 : -1);
                            selectImage(currentIndex + delta);
                        } else if (event.key === '+' || event.key === '=') {
                            setZoom(scale * 1.25, { x: 50, y: 50 });
                        } else if (event.key === '-' || event.key === '_') {
                            setZoom(scale / 1.25, { x: 50, y: 50 });
                        } else if (event.key === '0' || event.key === 'Escape') {
                            resetZoom();
                        } else {
                            return;
                        }

                        event.preventDefault();
                    });
                }

                /* ---------- Quantity ---------- */
                const variantsData = document.getElementById('product-variants-data');
                const hasVariants = Boolean(variantsData && variantInput);

                function validateQuantity() {
                    const quantity = Number(quantityInput.value);

                    if (!Number.isInteger(quantity) || quantity < 1 || quantity > currentStock) {
                        stockError.textContent = currentStock > 0
                            ? 'تعداد باید بین ۱ تا ' + format(currentStock) + ' باشد.'
                            : 'این محصول ناموجود است.';
                        stockError.classList.remove('d-none');

                        return false;
                    }

                    stockError.classList.add('d-none');

                    return true;
                }

                function stepQuantity(delta) {
                    const current = Number(quantityInput.value) || 1;
                    quantityInput.value = Math.min(currentStock, Math.max(1, current + delta));
                    validateQuantity();
                }

                document.getElementById('quantity-minus')?.addEventListener('click', function () { stepQuantity(-1); });
                document.getElementById('quantity-plus')?.addEventListener('click', function () { stepQuantity(1); });
                quantityInput.addEventListener('input', validateQuantity);

                form.addEventListener('submit', function (event) {
                    if ((hasVariants && !variantInput.value) || !validateQuantity()) {
                        event.preventDefault();
                    }
                });

                /* ---------- Variants ---------- */
                if (!hasVariants) {
                    return;
                }

                const data = JSON.parse(variantsData.textContent);
                const variants = data.variants;
                const productSlug = data.productSlug;

                // The option groups in their selector (dimension) order.
                const optionGroups = Array.from(document.querySelectorAll('#variant-selector [data-option-group]'));

                // Collect the selected option-value slugs in dimension order so the
                // built slug matches the variant slug stored with the product.
                function selectedValueSlugs() {
                    return optionGroups.map(function (group) {
                        const select = group.querySelector('select[data-option-id]');

                        if (select) {
                            return select.selectedOptions[0] ? select.selectedOptions[0].dataset.valueSlug : null;
                        }

                        const selected = group.querySelector('.variant-option.btn-secondary');

                        return selected ? selected.dataset.valueSlug : null;
                    });
                }

                function findVariant() {
                    const slugs = selectedValueSlugs();

                    if (slugs.some(function (slug) { return !slug; })) {
                        return null;
                    }

                    return variants.find(function (variant) {
                        return variant.slug === slugs.join('-') + '-' + productSlug;
                    }) || null;
                }

                function render() {
                    const variant = findVariant();

                    if (!variant) {
                        variantInput.value = '';
                        submitButton.disabled = true;
                        stockEl.textContent = 'ترکیب انتخابی موجود نیست';
                        stockEl.className = 'small mb-0 fw-semibold text-danger';

                        return;
                    }

                    variantInput.value = variant.id;

                    priceEl.textContent = 'تومان ' + format(variant.price);

                    const hasDiscount = variant.compareAtPrice && variant.compareAtPrice > variant.price;

                    if (compareEl) {
                        compareEl.textContent = hasDiscount ? format(variant.compareAtPrice) : '';
                        compareEl.classList.toggle('d-none', !hasDiscount);
                    }

                    if (discountEl) {
                        discountEl.textContent = hasDiscount
                            ? Math.round((1 - variant.price / variant.compareAtPrice) * 100) + '% تخفیف'
                            : '';
                        discountEl.classList.toggle('d-none', !hasDiscount);
                    }

                    const inStock = variant.stock > 0;

                    currentStock = Math.max(0, variant.stock);
                    quantityInput.max = String(Math.max(1, currentStock));
                    quantityInput.disabled = !inStock;
                    submitButton.disabled = !inStock;
                    stockEl.textContent = inStock ? 'موجود در انبار (' + format(variant.stock) + ' عدد)' : 'ناموجود';
                    stockEl.className = 'small mb-0 fw-semibold ' + (inStock ? 'text-success' : 'text-danger');

                    validateQuantity();
                }

                document.querySelectorAll('select[data-option-id]').forEach(function (select) {
                    select.addEventListener('change', render);
                });

                document.querySelectorAll('.variant-option').forEach(function (button) {
                    button.addEventListener('click', function () {
                        const optionId = button.dataset.optionId;

                        document.querySelectorAll('.variant-option[data-option-id="' + optionId + '"]').forEach(function (other) {
                            other.classList.toggle('btn-secondary', other === button);
                        });

                        const label = document.querySelector('[data-option-selected-for="' + optionId + '"]');
                        label && (label.textContent = button.dataset.label);

                        render();
                    });
                });

                render();
            });
        </script>
    @endpush
</x-layouts.storefront>
