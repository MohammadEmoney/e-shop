<div class="flex flex-col gap-5">
    @if (session('status'))
        <div class="rounded-lg border border-success-light bg-success-light/50 px-4 py-3 text-sm text-success">
            {{ session('status') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-lg border border-danger-light bg-danger-light/50 px-4 py-3 text-sm text-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-dark">کاربران</h2>
        @if (auth('admin')->user()->hasPermissionTo('users.create'))
            <a href="{{ route('admin.users.create') }}"
               class="rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-dark">
                کاربر جدید
            </a>
        @endif
    </div>

    <div class="flex items-center justify-between">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="جستجوی نام، تلفن یا ایمیل..."
               class="w-full max-w-sm rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary">
    </div>

    <div class="rounded-[10px] border border-stroke bg-white shadow-1 overflow-x-auto">
        <table class="w-full table-auto">
            <thead>
                <tr class="border-b border-stroke bg-gray-4 text-left">
                    <th class="px-5 py-3 text-sm font-medium text-dark">نام</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">تلفن</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">ایمیل</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">سفارش‌ها</th>
                    <th class="px-5 py-3 text-sm font-medium text-dark">عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($this->users as $userRow)
                    <tr class="border-b border-stroke hover:bg-gray-4">
                        <td class="px-5 py-4 text-sm text-dark">{{ $userRow->name ?? '—' }}</td>
                        <td class="px-5 py-4 text-sm text-dark">{{ $userRow->phone }}</td>
                        <td class="px-5 py-4 text-sm text-dark">{{ $userRow->email ?? '—' }}</td>
                        <td class="px-5 py-4 text-sm text-dark">{{ $userRow->orders_count }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                @if (auth('admin')->user()->hasPermissionTo('users.update'))
                                    <a href="{{ route('admin.users.edit', $userRow) }}"
                                       class="rounded-lg border border-stroke px-3 py-1.5 text-sm text-primary hover:bg-primary hover:text-white">
                                        ویرایش
                                    </a>
                                @endif
                                @if (auth('admin')->user()->hasPermissionTo('users.delete'))
                                    <button type="button"
                                            wire:click="delete({{ $userRow->id }})"
                                            wire:confirm="این کاربر حذف شود؟"
                                            class="rounded-lg border border-stroke px-3 py-1.5 text-sm text-danger hover:bg-danger hover:text-white">
                                        حذف
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-[#64748B]">کاربری یافت نشد.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $this->users->links() }}
    </div>
</div>
