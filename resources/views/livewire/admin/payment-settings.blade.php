<div class="flex flex-col gap-5">
    @if (session('status'))
        <div class="rounded-lg border border-success-light bg-success-light/50 px-4 py-3 text-sm text-success">
            {{ session('status') }}
        </div>
    @endif

    <div>
        <h2 class="text-xl font-bold text-dark">تنظیمات پرداخت</h2>
    </div>

    <form wire:submit="save" class="rounded-[10px] border border-stroke bg-white p-6 shadow-1">
        <h3 class="text-base font-semibold text-dark mb-3">روش‌های پرداخت</h3>

        <label class="flex cursor-pointer items-center gap-2 text-sm text-dark mb-2">
            <input type="checkbox" wire:model="online" class="h-4 w-4"> پرداخت آنلاین
        </label>
        <label class="flex cursor-pointer items-center gap-2 text-sm text-dark mb-2">
            <input type="checkbox" wire:model="cardToCard" class="h-4 w-4"> کارت به کارت
        </label>
        <label class="flex cursor-pointer items-center gap-2 text-sm text-dark mb-4">
            <input type="checkbox" wire:model="cod" class="h-4 w-4"> پرداخت در محل
        </label>

        <h3 class="text-base font-semibold text-dark mb-3">درگاه آنلاین پیش‌فرض</h3>
        <select wire:model="defaultOnlineBank"
                class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary">
            @foreach ($onlineBanks as $bank)
                <option value="{{ $bank }}">{{ $bank }}</option>
            @endforeach
        </select>

        <div class="mt-6 flex justify-end gap-3">
            <button type="submit" class="rounded-lg bg-primary px-6 py-3 text-sm font-medium text-white hover:bg-primary-dark">
                ذخیره
            </button>
        </div>
    </form>
</div>
