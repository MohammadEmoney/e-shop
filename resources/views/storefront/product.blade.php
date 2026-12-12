<x-layouts.storefront :title="$product->name" :meta_description="$product->short_description">
    <section class="py-5">
        <div class="container">
            <nav class="small mb-3"><a href="{{ route('shop.index') }}" class="text-decoration-none text-[#706f6c]">محصولات</a> / {{ $product->name }}</nav>

            <div class="row g-4">
                {{-- Product Gallery --}}
                <div class="col-md-6" data-product-gallery>
                    <div class="product-gallery__stage ratio ratio-16x10 rounded-3 overflow-hidden mb-3 shadow-sm bg-white position-relative"
                         data-gallery-stage tabindex="0"
                         aria-label="تصویر محصول — برای بزرگ‌نمایی کلیک کنید، با کلیدهای جهت‌دار بین تصاویر جابه‌جا شوید">
                        {{-- Construct gallery images from product image --}}
                        @php
                            $galleryImages = [];
                            if ($product->image) {
                                $galleryImages[] = [
                                    'src' => $product->image,
                                    'thumb' => $product->image,
                                ];
                            }
                        @endphp>
                        <img src="http://127.0.0.1:8000{{ $galleryImages[0]['src'] }}"
                             alt="{{ $product->name }}"
                             class="product-gallery__image"
                             id="main-image-display" fetchpriority="high">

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

                    @if (count($galleryImages) > 1)
                        <div class="product-gallery__thumbs" role="group" aria-label="تصاویر محصول">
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
                </div>

                {{-- Product Details --}}
                <div class="col-md-6">
                    <h1 class="fs-2 fw-bold mb-3">{{ $product->name }}</h1>

                    {{-- Price with discount --}}
                    <div class="mb-3 d-flex align-items-baseline gap-2" id="product-price-wrapper">
                        @if ($product->compare_at_price > $product->price)
                            <span class="fs-5 text-decoration-line-through text-muted" id="product-compare-price">{{ number_format($product->compare_at_price) }}</span>
                        @endif
                        <span class="fs-3 fw-bold text-dark" id="product-price">تومان {{ number_format($product->price) }}</span>
                        @if ($product->compare_at_price > $product->price)
                            <span class="badge bg-danger" id="product-discount">
                                {{ round((1 - $product->price / $product->compare_at_price) * 100) }}% تخفیف
                            </span>
                        @endif
                    </div>

                    {{-- Variant selection --}}
                    @if ($product->variants->isNotEmpty())
                        @php
                            $optionValues = $product->variants->flatMap->optionValues->unique('id');

                            $optionGroups = $optionValues->groupBy('option.name');

                            $variantData = $product->variants->map(fn ($v) => [
                                'id' => $v->id,
                                'name' => $v->name,
                                'price' => $v->price,
                                'compareAtPrice' => $v->compare_at_price,
                                'stock' => $v->stock,
                                'optionValueIds' => $v->optionValues->pluck('id')->values()->all(),
                            ])->values()->all();

                            $initialStock = $product->variants->first()->stock;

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

                        <script type="application/json" id="product-variants-data">@json($variantData)</script>

                        <div id="variant-selector" class="mb-4">
                            @foreach ($optionGroups as $optionName => $values)
                                @php $optionType = $values->first()->option->type; @endphp
                                <div class="mb-3" data-option-group="option-{{ $values->first()->option->id }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="form-label fw-semibold mb-0">{{ $optionName }}: <span class="fw-normal text-muted" data-option-selected-for="{{ $values->first()->option->id }}">{{ $values->first()->value }}</span></span>
                                    </div>

                                    @if ($optionType === \App\Models\ProductOption::TYPE_SELECT)
                                        <select class="form-select" data-option-id="{{ $values->first()->option->id }}" data-option-name="{{ $optionName }}">
                                            @foreach ($values as $value)
                                                <option value="{{ $value->id }}">{{ $value->value }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($values as $value)
                                                @php $swatch = $colorSwatches[$value->value] ?? null; @endphp
                                                <button type="button"
                                                        class="btn btn-outline-secondary btn-sm variant-option d-inline-flex align-items-center gap-2"
                                                        data-option-id="{{ $value->option->id }}"
                                                        data-value-id="{{ $value->id }}"
                                                        data-label="{{ $value->value }}"
                                                        title="{{ $value->value }}">
                                                    @if ($swatch)
                                                        <span class="d-inline-block rounded-circle border" style="width:16px;height:16px;background:{{ $swatch }}"></span>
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

                    <p class="text-muted mb-3">{{ $product->short_description }}</p>
                    <div class="mb-4">{!! $product->description !!}</div>

                    <form action="{{ route('cart.add', $product) }}" method="POST" id="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="variant" id="selected-variant" value="{{ $product->variants->first()?->id ?? '' }}">

                        <div class="d-flex gap-2 align-items-center mb-2">
                            {{-- Quantity stepper --}}
                            <div class="input-group" style="width:130px">
                                <button type="button" class="btn btn-outline-secondary" id="quantity-minus" aria-label="کاهش">−</button>
                                <input type="number"
                                       name="quantity"
                                       id="quantity-input"
                                       value="1"
                                       min="1"
                                       max="{{ max(1, $product->variants->first()?->stock ?? $product->stock) }}"
                                       class="form-control text-center">
                                <button type="button" class="btn btn-outline-secondary" id="quantity-plus" aria-label="افزایش">+</button>
                            </div>

                            <button class="btn btn-primary px-4" id="add-to-cart-button">افزودن به سبد</button>
                        </div>

                        @error('quantity')
                            <p class="small text-danger mb-2">{{ $message }}</p>
                        @enderror
                        @error('variant')
                            <p class="small text-danger mb-2">{{ $message }}</p>
                        @enderror
                        <p class="small text-danger mb-2 d-none" id="quantity-stock-error"></p>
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
                    @foreach ($related as $relatedProduct)
                        <div class="col-6 col-md-3"><x-storefront.product-card :product="$relatedProduct" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Comments --}}
    <section class="pb-5">
        <div class="container">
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
                object-fit: contain;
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

            .product-gallery__thumb {
                flex: 0 0 auto;
                width: 4.5rem;
                height: 4.5rem;
                padding: 0;
                border: 2px solid transparent;
                border-radius: .5rem;
                overflow: hidden;
                background: #fff;
                opacity: .6;
                transition: opacity .15s ease, border-color .15s ease;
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
                border-color: var(--bs-primary);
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

                const variants = JSON.parse(variantsData.textContent);
                const selected = {};

                function findVariant() {
                    return variants.find(function (variant) {
                        return Object.values(selected).every(function (valueId) {
                            return variant.optionValueIds.includes(valueId);
                        }) && Object.keys(selected).length === variant.optionValueIds.length;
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
                    selected[select.dataset.optionId] = Number(select.value);
                    select.addEventListener('change', function () {
                        selected[select.dataset.optionId] = Number(select.value);
                        render();
                    });
                });

                document.querySelectorAll('.variant-option').forEach(function (button) {
                    const optionId = button.dataset.optionId;

                    selected[optionId] = selected[optionId] ?? Number(button.dataset.valueId);
                    button.classList.toggle('btn-secondary', Number(button.dataset.valueId) === selected[optionId]);

                    button.addEventListener('click', function () {
                        selected[optionId] = Number(button.dataset.valueId);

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
