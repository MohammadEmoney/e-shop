<?php

namespace App\Livewire\Admin;

use App\Services\SettingService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('تنظیمات پرداخت')]
class PaymentSettings extends Component
{
    public bool $online = true;

    public bool $cardToCard = true;

    public bool $cod = true;

    public string $defaultOnlineBank = 'zarinpal';

    /** @var array<int, string> */
    public array $onlineBanks = [
        'zarinpal', 'zibal', 'parsian', 'sadad', 'saman', 'sep', 'sepehr', 'pasargad', 'nextpay', 'idpay',
    ];

    public function mount(SettingService $settings): void
    {
        $methods = $settings->getArray('payment_methods', ['online', 'card_to_card', 'cod']);
        $this->online = in_array('online', $methods, true);
        $this->cardToCard = in_array('card_to_card', $methods, true);
        $this->cod = in_array('cod', $methods, true);
        $this->defaultOnlineBank = $settings->get('default_online_bank', 'zarinpal');
    }

    public function save(SettingService $settings): void
    {
        $methods = [];
        if ($this->online) {
            $methods[] = 'online';
        }
        if ($this->cardToCard) {
            $methods[] = 'card_to_card';
        }
        if ($this->cod) {
            $methods[] = 'cod';
        }

        $settings->set('payment_methods', json_encode($methods));
        $settings->set('default_online_bank', $this->defaultOnlineBank);

        session()->flash('status', 'تنظیمات پرداخت ذخیره شد.');
    }

    public function render(): string
    {
        return 'livewire.admin.payment-settings';
    }
}
