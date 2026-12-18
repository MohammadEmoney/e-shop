<div class="flex flex-col gap-5">
    @if (session('status'))
        <div class="rounded-lg border border-success-light bg-success-light/50 px-4 py-3 text-sm text-success">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-dark">تخفیف‌ها</h2>
        @if (auth('admin')->user()->hasPermissionTo('discounts.create'))
            <a href="{{ route('admin.discounts.create') }}"
               class="rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-dark">
                کد تخفیف جدید
            </a>
        @endif
    </div>

    <div class="rounded-[10px] border border-stroke bg-white shadow-1 overflow-x-auto">
        <table class="w-full table-auto">
            <thead>
                <tr class="border-b border-stroke bg-gray-4 text-left">
                    <th class="px-5 py-3 text-sm font-medium text-dark">کد</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">نوع</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">مقدار</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">انقضا</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">استفاده</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">وضعیت</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">کاربر</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($this->discounts as $discount)
                    <tr class="border-b border-stroke hover:bg-gray-4">
                        <td class="px-5 py-4 text-sm font-medium text-dark">{{ $discount->code }}</td>
                        <td class="px-5 py-4 text-sm text-[#64748B]">
                            {{ $discount->type === \App\Models\Discount::TYPE_PERCENTAGE ? 'درصدی' : 'مبلغ ثابت' }}
                        </td>
                        <td class="px-5 py-4 text-sm text-[#64748B]">
                            {{ $discount->type === \App\Models\Discount::TYPE_PERCENTAGE ? $discount->value.'٪' : number_format($discount->value).' تومان' }}
                        </td>
                        <td class="px-5 py-4 text-sm text-[#64748B]">
                            {{ $discount->expires_at ? $discount->expires_at->format('Y/m/d') : '—' }}
                        </td>
                        <td class="px-5 py-4 text-sm text-[#64748B]">
                            {{ $discount->used_count }}{{ $discount->usage_limit !== null ? ' / '.$discount->usage_limit : '' }}
                        </td>
                        <td class="px-5 py-4 text-sm">
                            @if ($discount->is_active && ($discount->usage_limit === null || $discount->used_count < $discount->usage_limit) && ($discount->expires_at === null || $discount->expires_at->isFuture()))
                                <span class="rounded-full bg-success-light px-3 py-1 text-xs font-medium text-success">فعال</span>
                            @else
                                <span class="rounded-full bg-danger-light px-3 py-1 text-xs font-medium text-danger">غیرفعال</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-sm text-[#64748B]">
                            {{ $discount->user?->name ?? '—' }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                @if (auth('admin')->user()->hasPermissionTo('discounts.edit'))
                                    <a href="{{ route('admin.discounts.edit', $discount) }}"
                                       class="rounded-lg border border-stroke px-3 py-1.5 text-sm text-primary hover:bg-primary hover:text-white">
                                        ویرایش
                                    </a>
                                    <button type="button"
                                            wire:click="toggleActive({{ $discount->id }})"
                                            class="rounded-lg border border-stroke px-3 py-1.5 text-sm {{ $discount->is_active ? 'text-danger hover:bg-danger hover:text-white' : 'text-success hover:bg-success hover:text-white' }}">
                                        {{ $discount->is_active ? 'غیرفعال‌سازی' : 'فعال‌سازی' }}
                                    </button>
                                @endif
                                @if (auth('admin')->user()->hasPermissionTo('discounts.delete'))
                                    <button type="button"
                                            wire:click="delete({{ $discount->id }})"
                                            wire:confirm="این کد تخفیف حذف شود؟"
                                            class="rounded-lg border border-stroke px-3 py-1.5 text-sm text-danger hover:bg-danger hover:text-white">
                                        حذف
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-[#64748B]">کد تخفیفی یافت نشد.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
