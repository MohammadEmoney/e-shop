<?php

namespace App\Livewire\Dashboard;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront')]
#[Title('پروفایل')]
class Profile extends Component
{
    public string $name = '';

    public string $phone = '';

    public function mount(): void
    {
        $user = auth('web')->user();
        $this->name = $user->name ?? '';
        $this->phone = $user->phone;
    }

    public function save(): void
    {
        $this->validate(['name' => ['required', 'string', 'max:255']]);

        auth('web')->user()->forceFill(['name' => $this->name])->save();
        session()->flash('status', 'پروفایل به‌روزرسانی شد.');
    }

    public function render(): string
    {
        return 'livewire.dashboard.profile';
    }
}
