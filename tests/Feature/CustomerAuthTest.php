<?php

use App\Livewire\Auth\Register;
use App\Models\OtpCode;
use App\Models\User;
use App\Services\OtpService;
use Livewire\Livewire;

it('renders the login and register pages for guests', function () {
    $this->get(route('login'))->assertOk()->assertSee('ورود');
    $this->get(route('register'))->assertOk()->assertSee('ثبت‌نام');
});

it('renders the customer dashboard for authenticated users', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertOk();
});

it('sends an otp and advances to the code step', function () {
    Livewire::test(Register::class)
        ->set('name', 'علی رضایی')
        ->set('phone', '09121234567')
        ->call('sendOtp')
        ->assertSet('step', 2);

    expect(OtpCode::query()->where('phone', '09121234567')->latest('id')->value('code'))->not->toBeNull();
});

it('rejects an invalid otp and creates the user on a valid one', function () {
    // Capture the plaintext code by sending directly through OtpService (returns it).
    $plain = app(OtpService::class)->send('09121234567');

    // Wrong code is rejected.
    Livewire::test(Register::class)
        ->set('name', 'علی رضایی')
        ->set('phone', '09121234567')
        ->set('code', '000000')
        ->call('verifyCode')
        ->assertHasErrors('code');

    // Correct code creates the user and advances.
    Livewire::test(Register::class)
        ->set('name', 'علی رضایی')
        ->set('phone', '09121234567')
        ->set('code', $plain)
        ->call('verifyCode')
        ->assertSet('step', 3);

    expect(User::query()->where('phone', '09121234567')->value('phone_verified_at'))->not->toBeNull();
});
