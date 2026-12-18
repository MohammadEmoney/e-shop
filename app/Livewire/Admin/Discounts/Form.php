<?php

namespace App\Livewire\Admin\Discounts;

use App\Livewire\Concerns\DispatchesToasts;
use App\Models\Discount;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use IntlCalendar;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('کد تخفیف')]
class Form extends Component
{
    use DispatchesToasts;

    public ?Discount $discount = null;

    public string $code = '';

    public string $type = Discount::TYPE_PERCENTAGE;

    public string $value = '';

    /** Jalali date string (YYYY-MM-DD) as produced by the datepicker. */
    public ?string $expires_at = null;

    public string $min_cart_price = '';

    public string $max_cart_price = '';

    public string $usage_limit = '';

    public bool $is_active = true;

    public ?int $user_id = null;

    public function mount(?Discount $discount = null): void
    {
        $this->authorizeAdmin($discount ? 'discounts.edit' : 'discounts.create');

        $this->discount = $discount;

        if ($discount) {
            $this->code = $discount->code;
            $this->type = $discount->type;
            $this->value = (string) $discount->value;
            $this->expires_at = $discount->expires_at ? $this->toJalaliDate($discount->expires_at->format('Y-m-d')) : null;
            $this->min_cart_price = $discount->min_cart_price !== null ? (string) $discount->min_cart_price : '';
            $this->max_cart_price = $discount->max_cart_price !== null ? (string) $discount->max_cart_price : '';
            $this->usage_limit = $discount->usage_limit !== null ? (string) $discount->usage_limit : '';
            $this->is_active = $discount->is_active;
            $this->user_id = $discount->user_id;
        }
    }

    public function authorizeAdmin(string $permission): void
    {
        if (! Auth::guard('admin')->user()?->hasPermissionTo($permission)) {
            abort(403, 'دسترسی غیرمجاز');
        }
    }

    /**
     * Fill the code field with a random discount code.
     */
    public function generateCode(): void
    {
        $this->code = strtoupper(Str::random(8));
    }

    /**
     * Customers available to restrict a discount to.
     *
     * @return Collection<int, User>
     */
    #[Computed]
    public function users(): Collection
    {
        return User::query()
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name', 'phone']);
    }

    public function save(): void
    {
        $this->authorizeAdmin($this->discount ? 'discounts.edit' : 'discounts.create');

        $data = $this->validate([
            'code' => ['required', 'string', 'max:255', 'unique:discounts,code,'.($this->discount->id ?? 'NULL')],
            'type' => ['required', 'in:'.Discount::TYPE_PERCENTAGE.','.Discount::TYPE_FIXED],
            'value' => ['required', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'min_cart_price' => ['nullable', 'integer', 'min:0'],
            'max_cart_price' => ['nullable', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['boolean'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        // Normalize optional blank fields to null before applying business rules.
        foreach (['expires_at', 'min_cart_price', 'max_cart_price', 'usage_limit'] as $field) {
            if ($data[$field] === '' || $data[$field] === null) {
                $data[$field] = null;
            }
        }

        // For percentage discounts the value is capped at 100.
        if ($data['type'] === Discount::TYPE_PERCENTAGE && (int) $data['value'] > 100) {
            $this->addError('value', 'برای درصد تخفیف، مقدار باید حداکثر ۱۰۰ باشد.');

            return;
        }

        // The minimum cart price must be strictly less than the maximum.
        if ($data['min_cart_price'] !== null && $data['max_cart_price'] !== null && (int) $data['min_cart_price'] >= (int) $data['max_cart_price']) {
            $this->addError('min_cart_price', 'حداقل مبلغ سبد خرید باید از حداکثر آن کمتر باشد.');

            return;
        }

        // Convert the Jalali expiry date to a Gregorian datetime; it must be a future date.
        $expiresAt = $data['expires_at'] ? $this->toGregorianDate($data['expires_at']) : null;
        if ($expiresAt !== null && Carbon::parse($expiresAt)->startOfDay()->isBefore(Carbon::now()->startOfDay())) {
            $this->addError('expires_at', 'تاریخ انقضا باید در آینده باشد.');

            return;
        }

        $data['expires_at'] = $expiresAt;
        $data['value'] = (int) $data['value'];
        $data['min_cart_price'] = $data['min_cart_price'] !== null ? (int) $data['min_cart_price'] : null;
        $data['max_cart_price'] = $data['max_cart_price'] !== null ? (int) $data['max_cart_price'] : null;
        $data['usage_limit'] = $data['usage_limit'] !== null ? (int) $data['usage_limit'] : null;

        if ($this->discount) {
            $this->discount->update($data);
        } else {
            Discount::create($data);
        }

        $this->flashToast('کد تخفیف ذخیره شد.');

        $this->redirectRoute('admin.discounts', navigate: true);
    }

    /**
     * Convert a Jalali (Persian) date string (YYYY-MM-DD) to a Gregorian
     * date string (Y-m-d) suitable for storage. Uses PHP's built-in
     * IntlCalendar with the Persian calendar.
     */
    private function toGregorianDate(string $jalali): string
    {
        [$jy, $jm, $jd] = array_map('intval', explode('-', $jalali));

        $calendar = IntlCalendar::createInstance('UTC', 'en_US@calendar=persian');
        $calendar->setDate($jy, $jm - 1, $jd);

        $gregorian = IntlCalendar::createInstance('UTC', 'en_US@calendar=gregorian');
        $gregorian->setTime($calendar->getTime());

        return sprintf(
            '%04d-%02d-%02d',
            $gregorian->get(IntlCalendar::FIELD_YEAR),
            $gregorian->get(IntlCalendar::FIELD_MONTH) + 1,
            $gregorian->get(IntlCalendar::FIELD_DAY_OF_MONTH)
        );
    }

    /**
     * Convert a Gregorian date string (Y-m-d) to a Jalali (Persian) date
     * string (YYYY-MM-DD) for display in the datepicker.
     */
    private function toJalaliDate(string $gregorian): string
    {
        [$gy, $gm, $gd] = array_map('intval', explode('-', $gregorian));

        $gregorianCalendar = IntlCalendar::createInstance('UTC', 'en_US@calendar=gregorian');
        $gregorianCalendar->setDate($gy, $gm - 1, $gd);

        $calendar = IntlCalendar::createInstance('UTC', 'en_US@calendar=persian');
        $calendar->setTime($gregorianCalendar->getTime());

        return sprintf(
            '%04d-%02d-%02d',
            $calendar->get(IntlCalendar::FIELD_YEAR),
            $calendar->get(IntlCalendar::FIELD_MONTH) + 1,
            $calendar->get(IntlCalendar::FIELD_DAY_OF_MONTH)
        );
    }

    public function render(): string
    {
        return 'livewire.admin.discounts.form';
    }
}
