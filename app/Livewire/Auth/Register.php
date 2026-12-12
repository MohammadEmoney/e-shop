<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\OtpService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront')]
#[Title('ثبت‌نام')]
class Register extends Component
{
    public string $name = '';

    public string $phone = '';

    public string $code = '';

    public string $password = '';

    public int $step = 1; // 1 name+phone, 2 otp, 3 password

    public function sendOtp(OtpService $otp): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
        ]);

        $otp->send($this->phone);
        $this->step = 2;
    }

    public function verifyCode(OtpService $otp): void
    {
        $this->validate(['code' => ['required', 'digits:6']]);

        if (! $otp->verify($this->phone, $this->code)) {
            $this->addError('code', 'کد وارد شده صحیح نیست یا منقضی شده است.');

            return;
        }

        $user = User::query()->firstOrCreate(
            ['phone' => $this->phone],
            ['name' => $this->name],
        );
        if (! $user->phone_verified_at) {
            $user->forceFill(['phone_verified_at' => now()])->save();
        }

        $this->step = 3;
    }

    public function setPasswordAndLogin(): void
    {
        $this->validate(['password' => ['required', 'string', 'min:6']]);

        $user = User::query()->where('phone', $this->phone)->firstOrFail();
        $user->forceFill(['password' => $this->password])->save();

        auth('web')->login($user);

        $this->redirectRoute('dashboard');
    }

    public function skipPassword(): void
    {
        $user = User::query()->where('phone', $this->phone)->firstOrFail();
        auth('web')->login($user);

        $this->redirectRoute('dashboard');
    }

    public function render(): string
    {
        return 'livewire.auth.register';
    }
}
