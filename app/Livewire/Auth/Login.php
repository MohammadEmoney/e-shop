<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront')]
#[Title('ورود')]
class Login extends Component
{
    public string $phone = '';

    public string $password = '';

    public string $code = '';

    public string $method = 'otp'; // 'otp' or 'password'

    public function switchMethod(string $method): void
    {
        $this->method = $method;
        $this->reset('password', 'code');
    }

    public function sendOtp(OtpService $otp): void
    {
        $this->validate(['phone' => ['required', 'regex:/^09[0-9]{9}$/']]);
        $otp->send($this->phone);
        session()->flash('status', 'کد تایید ارسال شد.');
    }

    public function loginWithOtp(OtpService $otp): void
    {
        $this->validate([
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
            'code' => ['required', 'digits:6'],
        ]);

        if (! $otp->verify($this->phone, $this->code)) {
            $this->addError('code', 'کد وارد شده صحیح نیست یا منقضی شده است.');

            return;
        }

        $user = User::query()->where('phone', $this->phone)->first()
            ?? User::create(['phone' => $this->phone, 'phone_verified_at' => now()]);

        auth('web')->login($user);

        // Resume the page the user was headed to (e.g. checkout), falling
        // back to the dashboard when there is no intended URL.
        $this->redirect()->intended(route('dashboard'));
    }

    public function loginWithPassword(): void
    {
        $this->validate([
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('phone', $this->phone)->first();

        if (! $user || ! $user->password || ! Hash::check($this->password, $user->password)) {
            $this->addError('phone', 'شماره یا رمز عبور صحیح نیست.');

            return;
        }

        auth('web')->login($user);

        // Resume the page the user was headed to (e.g. checkout), falling
        // back to the dashboard when there is no intended URL.
        $this->redirect()->intended(route('dashboard'));
    }

    public function render(): string
    {
        return 'livewire.auth.login';
    }
}
