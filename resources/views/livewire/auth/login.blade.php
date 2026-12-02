<div class="max-w-md mx-auto">
    <h1 class="fs-3 fw-bold mb-3">ورود</h1>

    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif

    <div class="btn-group mb-3 w-100">
        <button class="btn btn-{{ $method === 'otp' ? 'primary' : 'light' }}" wire:click="switchMethod('otp')">با کد یکبارمصرف</button>
        <button class="btn btn-{{ $method === 'password' ? 'primary' : 'light' }}" wire:click="switchMethod('password')">با رمز عبور</button>
    </div>

    <form wire:submit="loginWith{{ $method === 'otp' ? 'Otp' : 'Password' }}" class="vstack gap-3">
        <input type="text" wire:model="phone" class="form-control" placeholder="شماره موبایل">
        @error('phone') <p class="text-danger small mb-0">{{ $message }}</p> @enderror

        @if ($method === 'otp')
            <input type="text" wire:model="code" class="form-control" placeholder="کد ۶ رقمی">
            @error('code') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
            <button type="button" wire:click="sendOtp" class="btn btn-outline-primary btn-sm">ارسال کد</button>
        @else
            <input type="password" wire:model="password" class="form-control" placeholder="رمز عبور">
            @error('password') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
        @endif

        <button class="btn btn-primary">ورود</button>
    </form>

    <p class="mt-3 mb-0 text-[#706f6c]">حساب ندارید؟ <a href="{{ route('register') }}">ثبت‌نام</a></p>
</div>
