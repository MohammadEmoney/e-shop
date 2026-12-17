<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('مدیریت کاربران')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public function authorizeAdmin(string $permission): void
    {
        if (! Auth::guard('admin')->user()?->hasPermissionTo($permission)) {
            abort(403, 'دسترسی غیرمجاز');
        }
    }

    /**
     * @return LengthAwarePaginator<int, User>
     */
    #[Computed]
    public function users(): LengthAwarePaginator
    {
        return User::query()
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($q): void {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('phone', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->withCount('orders')
            ->orderByDesc('id')
            ->paginate(15);
    }

    public function delete(int $userId): void
    {
        $this->authorizeAdmin('users.delete');

        $target = User::query()->findOrFail($userId);

        $target->delete();

        session()->flash('status', 'کاربر حذف شد.');
    }

    public function render(): string
    {
        $this->authorizeAdmin('users.view');

        return 'livewire.admin.users.index';
    }
}
