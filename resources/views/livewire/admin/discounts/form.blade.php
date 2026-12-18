<div class="flex flex-col gap-5">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-dark">{{ $discount ? 'ویرایش کد تخفیف' : 'کد تخفیف جدید' }}</h2>
        <a href="{{ route('admin.discounts') }}" class="text-sm font-medium text-primary">بازگشت</a>
    </div>

    <form wire:submit="save" class="rounded-[10px] border border-stroke bg-white p-6 shadow-1">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label class="mb-2.5 block text-sm font-medium text-dark">کد تخفیف</label>
                <div class="flex gap-3">
                    <input type="text" wire:model="code" placeholder="مثلاً FIRST_PURCHASE"
                           class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary">
                    <button type="button" wire:click="generateCode"
                            class="shrink-0 rounded-lg border border-stroke px-4 py-3 text-sm font-medium text-primary hover:bg-primary hover:text-white">
                        تولید خودکار
                    </button>
                </div>
                @error('code') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2.5 block text-sm font-medium text-dark">نوع تخفیف</label>
                <select wire:model="type"
                        class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary">
                    <option value="{{ \App\Models\Discount::TYPE_PERCENTAGE }}">درصدی</option>
                    <option value="{{ \App\Models\Discount::TYPE_FIXED }}">مبلغ ثابت (تومان)</option>
                </select>
                @error('type') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2.5 block text-sm font-medium text-dark">
                    مقدار ({{ $type === \App\Models\Discount::TYPE_PERCENTAGE ? 'درصد' : 'تومان' }})
                </label>
                <input type="number" min="1" step="1" wire:model="value"
                       placeholder="{{ $type === \App\Models\Discount::TYPE_PERCENTAGE ? 'مثلاً ۱۰' : 'مثلاً ۵۰۰۰۰' }}"
                       class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary">
                @if ($type === \App\Models\Discount::TYPE_PERCENTAGE)
                    <p class="mt-1 text-xs text-[#64748B]">برای تخفیف درصدی، مقدار باید بین ۱ تا ۱۰۰ باشد.</p>
                @endif
                @error('value') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <x-datepicker
                    :model="'expires_at'"
                    label="تاریخ انقضا (شمسی) — اختیاری"
                    format="YYYY-MM-DD"
                />
                <p class="mt-1 text-xs text-[#64748B]">خالی به معنای بدون انقضا است. تاریخ باید در آینده باشد.</p>
                @error('expires_at') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2.5 block text-sm font-medium text-dark">حداقل مبلغ سبد خرید (تومان) — اختیاری</label>
                <input type="number" min="0" step="1000" wire:model="min_cart_price"
                       class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary">
                @error('min_cart_price') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2.5 block text-sm font-medium text-dark">حداکثر مبلغ سبد خرید (تومان) — اختیاری</label>
                <input type="number" min="0" step="1000" wire:model="max_cart_price"
                       class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary">
                @error('max_cart_price') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2.5 block text-sm font-medium text-dark">سقف تعداد استفاده — اختیاری</label>
                <input type="number" min="1" step="1" wire:model="usage_limit"
                       class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary">
                <p class="mt-1 text-xs text-[#64748B]">خالی به معنای بدون محدودیت است.</p>
                @error('usage_limit') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <x-select2
                    :model="'user_id'"
                    label="کاربر (اختیاری)"
                    placeholder="همه کاربران"
                    allowClear="true"
                >
                    @foreach ($this->users as $user)
                        <option value="{{ $user->id }}" @selected((string) $user_id === (string) $user->id)>
                            {{ $user->name ?? '—' }} ({{ $user->phone }})
                        </option>
                    @endforeach
                </x-select2>
                <p class="mt-1 text-xs text-[#64748B]">در صورت انتخاب، فقط همین کاربر می‌تواند از کد استفاده کند.</p>
                @error('user_id') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-5 flex items-center gap-3">
            <label class="flex cursor-pointer items-center gap-2 text-sm font-medium text-dark">
                <input type="checkbox" wire:model="is_active" class="h-4 w-4">
                فعال
            </label>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <button type="submit"
                    class="rounded-lg bg-primary px-6 py-3 text-sm font-medium text-white hover:bg-primary-dark">
                ذخیره
            </button>
        </div>
    </form>
</div>
