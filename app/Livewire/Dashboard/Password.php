<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront')]
#[Title('تغییر رمز عبور')]
class Password extends Component
{
    public string $current = '';

    public string $new = '';

    public string $confirm = '';

    public function update(): void
    {
        $this->validate([
            'current' => ['required', 'string'],
            'new' => ['required', 'string', 'min:6'],
            'confirm' => ['required', 'same:new'],
        ]);

        $user = auth('web')->user();

        if ($user->password && ! Hash::check($this->current, $user->password)) {
            $this->addError('current', 'رمز فعلی صحیح نیست.');

            return;
        }

        $user->forceFill(['password' => $this->new])->save();
        session()->flash('status', 'رمز عبور تغییر کرد.');
        $this->reset('current', 'new', 'confirm');
    }

    public function render(): string
    {
        return 'livewire.dashboard.password';
    }
}
