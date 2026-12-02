<?php

namespace App\Livewire\Dashboard;

use App\Models\Order;
use Livewire\Component;

class OrderDetail extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        abort_unless($order->user_id === auth('web')->id(), 403);
        $this->order = $order->load('items');
    }

    public function render(): string
    {
        return 'livewire.dashboard.order-detail';
    }
}
