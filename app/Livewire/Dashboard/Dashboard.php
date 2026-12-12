<?php

namespace App\Livewire\Dashboard;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront')]
#[Title('داشبورد')]
class Dashboard extends Component
{
    public function logout(): void
    {
        auth('web')->logout();
        $this->redirectRoute('home');
    }

    public function render(): string
    {
        return 'livewire.dashboard.dashboard';
    }
}
