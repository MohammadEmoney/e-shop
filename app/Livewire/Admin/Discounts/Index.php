<?php

namespace App\Livewire\Admin\Discounts;

use App\Livewire\Concerns\DispatchesToasts;
use App\Models\Discount;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('مدیریت تخفیف‌ها')]
class Index extends Component
{
    use DispatchesToasts;

    public function authorizeAdmin(string $permission): void
    {
        if (! auth('admin')->user()?->hasPermissionTo($permission)) {
            abort(403, 'دسترسی غیرمجاز');
        }
    }

    /**
     * @return Collection<int, Discount>
     */
    #[Computed]
    public function discounts(): Collection
    {
        return Discount::query()
            ->with('user')
            ->orderByDesc('id')
            ->get();
    }

    public function delete(int $discountId): void
    {
        $this->authorizeAdmin('discounts.delete');

        Discount::query()->findOrFail($discountId)->delete();

        $this->flashToast('کد تخفیف حذف شد.');
    }

    public function toggleActive(int $discountId): void
    {
        $this->authorizeAdmin('discounts.edit');

        $discount = Discount::query()->findOrFail($discountId);

        $discount->is_active = ! $discount->is_active;
        $discount->save();

        $this->flashToast($discount->is_active ? 'کد تخفیف فعال شد.' : 'کد تخفیف غیرفعال شد.');
    }

    public function render(): string
    {
        $this->authorizeAdmin('discounts.view');

        return 'livewire.admin.discounts.index';
    }
}
