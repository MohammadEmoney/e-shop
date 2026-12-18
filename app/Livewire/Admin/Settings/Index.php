<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('تنظیمات سایت')]
class Index extends Component
{
    public string $site_name = '';

    public string $contact_phone = '';

    public string $contact_email = '';

    public string $address = '';

    // Financials
    public string $free_shipping_threshold = '0';

    public string $shipping_cost = '';

    public function mount(): void
    {
        $this->authorizeAdmin('settings.view');

        $this->site_name = Setting::where('key', 'site_name')->value('value') ?? '';
        $this->contact_phone = Setting::where('key', 'contact_phone')->value('value') ?? '';
        $this->contact_email = Setting::where('key', 'contact_email')->value('value') ?? '';
        $this->address = Setting::where('key', 'address')->value('value') ?? '';
        $this->free_shipping_threshold = Setting::where('key', 'free_shipping_threshold')->value('value') ?? '0';
        $this->shipping_cost = Setting::where('key', 'shipping_cost')->value('value') ?? '';
    }

    public function authorizeAdmin(string $permission): void
    {
        if (! Auth::guard('admin')->user()?->hasPermissionTo($permission)) {
            abort(403, 'دسترسی غیرمجاز');
        }
    }

    public function save(): void
    {
        $this->authorizeAdmin('settings.update');

        $data = $this->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'free_shipping_threshold' => ['nullable', 'integer', 'min:0'],
            'shipping_cost' => ['nullable', 'integer', 'min:0'],
        ]);

        $this->setSetting('site_name', $data['site_name']);
        $this->setSetting('contact_phone', $data['contact_phone']);
        $this->setSetting('contact_email', $data['contact_email']);
        $this->setSetting('address', $data['address']);
        $this->setSetting('free_shipping_threshold', $data['free_shipping_threshold'] ?: '0');
        $this->setSetting('shipping_cost', $data['shipping_cost'] ?: null, 'shipping');

        session()->flash('status', 'تنظیمات ذخیره شد.');
    }

    protected function setSetting(string $key, ?string $value, string $group = 'general'): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
    }

    public function render(): string
    {
        return 'livewire.admin.settings.index';
    }
}
