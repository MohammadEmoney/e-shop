<div class="row g-4">
    <div class="col-lg-7">
        <div class="border rounded-3 p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fs-5 fw-bold mb-0">آدرس تحویل سفارش</h2>
                <button type="button" class="btn btn-sm btn-outline-primary"
                        wire:click="$toggle('showAddAddress')">
                    {{ $showAddAddress ? 'انصراف' : 'افزودن آدرس جدید' }}
                </button>
            </div>

            @if ($addresses->isEmpty() && ! $showAddAddress)
                <p class="text-[#706f6c] mb-0">هنوز آدرسی ثبت نکرده‌اید. برای ادامه، یک آدرس اضافه کنید.</p>
            @endif

            @if ($addresses->isNotEmpty())
                <div class="d-flex flex-column gap-3">
                    @foreach ($addresses as $address)
                        <label class="border rounded-3 p-3 d-flex gap-3 align-items-start cursor-pointer"
                               wire:key="address-{{ $address->id }}">
                            <input type="radio" class="mt-1" wire:model="addressId"
                                   value="{{ $address->id }}">
                            <span>
                                <span class="d-block fw-semibold">
                                    {{ $address->province }}، {{ $address->city }}
                                    @if ($address->is_default)
                                        <span class="badge bg-primary ms-1">پیش‌فرض</span>
                                    @endif
                                </span>
                                <span class="d-block text-[#706f6c] small">{{ $address->address_line }}</span>
                                @if ($address->postal_code)
                                    <span class="d-block text-[#706f6c] small">
                                        کد پستی: {{ $address->postal_code }}
                                    </span>
                                @endif
                                @if ($address->phone)
                                    <span class="d-block text-[#706f6c] small">تلفن: {{ $address->phone }}</span>
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('addressId')
                    <p class="text-danger small mt-2 mb-0">{{ $message }}</p>
                @enderror
            @endif

            @if ($showAddAddress)
                <form wire:submit="addAddress" class="mt-4 border-top pt-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">استان</label>
                            <input type="text" class="form-control" wire:model="province">
                            @error('province') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">شهر</label>
                            <input type="text" class="form-control" wire:model="city">
                            @error('city') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">نشانی کامل</label>
                            <input type="text" class="form-control" wire:model="addressLine">
                            @error('addressLine') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">کد پستی (اختیاری)</label>
                            <input type="text" class="form-control" wire:model="postalCode">
                            @error('postalCode') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">تلفن (اختیاری)</label>
                            <input type="text" class="form-control" wire:model="addressPhone">
                            @error('addressPhone') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3" wire:loading.attr="disabled">
                        ذخیره آدرس
                    </button>
                </form>
            @endif
        </div>

        <div class="border rounded-3 p-4 bg-white">
            <h2 class="fs-5 fw-bold mb-3">روش پرداخت</h2>

            @if ($paymentMethods === [])
                <p class="text-danger mb-0">در حال حاضر هیچ روش پرداختی فعال نیست.</p>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($paymentMethods as $key => $method)
                        <label class="border rounded-3 p-3 d-flex gap-3 align-items-center cursor-pointer"
                               wire:key="payment-{{ $key }}">
                            <input type="radio" wire:model="paymentMethod" value="{{ $key }}">
                            <span class="fw-semibold">{{ $method->label() }}</span>
                        </label>
                    @endforeach
                </div>
                @error('paymentMethod')
                    <p class="text-danger small mt-2 mb-0">{{ $message }}</p>
                @enderror
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="border rounded-3 p-4 bg-white">
            <h2 class="fs-5 fw-bold mb-3">خلاصه سفارش</h2>

            <ul class="list-unstyled mb-3">
                @foreach ($cart->items as $item)
                    <li class="d-flex justify-content-between gap-3 py-2 border-bottom"
                        wire:key="cart-item-{{ $item->id }}">
                        <span class="small">
                            {{ $item->product?->name ?? 'محصول حذف‌شده' }}
                            @if ($item->variant)
                                - {{ $item->variant->name }}
                            @endif
                            × {{ $item->quantity }}
                        </span>
                        <span class="small text-nowrap">
                            {{ number_format($item->quantity * $item->unit_price) }}
                        </span>
                    </li>
                @endforeach
            </ul>

            <div class="d-flex justify-content-between mb-2">
                <span class="text-[#706f6c]">جمع کالاها</span>
                <span>{{ number_format($subtotal) }} تومان</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-[#706f6c]">هزینه ارسال</span>
                @if ((int) $shipping === 0)
                    <span class="text-success fw-semibold">رایگان</span>
                @else
                    <span>{{ number_format($shipping) }} تومان</span>
                @endif
            </div>
            <div class="d-flex justify-content-between border-top pt-3 mb-4">
                <span class="fw-bold">مبلغ قابل پرداخت</span>
                <span class="fw-bold">{{ number_format($total) }} تومان</span>
            </div>

            <button type="button" class="btn btn-primary w-100 btn-lg"
                    wire:click="placeOrder"
                    wire:loading.attr="disabled"
                    @disabled($paymentMethods === [])>
                <span wire:loading.remove wire:target="placeOrder">ثبت سفارش و پرداخت</span>
                <span wire:loading wire:target="placeOrder">در حال ثبت سفارش...</span>
            </button>
        </div>
    </div>
</div>
