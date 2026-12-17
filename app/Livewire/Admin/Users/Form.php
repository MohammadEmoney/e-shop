<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('کاربر')]
class Form extends Component
{
    public ?User $user = null;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public function mount(?User $user = null): void
    {
        $this->authorizeAdmin($user ? 'users.update' : 'users.create');

        $this->user = $user;

        if ($user) {
            $this->name = $user->name ?? '';
            $this->email = $user->email ?? '';
            $this->phone = $user->phone;
        }
    }

    public function authorizeAdmin(string $permission): void
    {
        if (! Auth::guard('admin')->user()?->hasPermissionTo($permission)) {
            abort(403, 'دسترسی غیرمجاز');
        }
    }

    public function save(): void
    {
        $this->authorizeAdmin($this->user ? 'users.update' : 'users.create');

        $data = $this->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,'.($this->user->id ?? 'NULL')],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone,'.($this->user->id ?? 'NULL')],
        ]);

        if ($this->user) {
            $this->user->update($data);
        } else {
            User::create($data);
        }

        session()->flash('status', 'کاربر ذخیره شد.');

        $this->redirectRoute('admin.users', navigate: true);
    }

    public function render(): string
    {
        return 'livewire.admin.users.form';
    }
}
