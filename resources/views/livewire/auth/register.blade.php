<div class="max-w-md mx-auto">
    <h1 class="fs-3 fw-bold mb-3">ثبت‌نام</h1>

    @if ($step === 1)
        <form wire:submit="sendOtp" class="vstack gap-3">
            <input type="text" wire:model="name" class="form-control" placeholder="نام و نام خانوادگی">
            @error('name') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
            <input type="text" wire:model="phone" class="form-control" placeholder="شماره موبایل">
            @error('phone') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
            <button class="btn btn-primary">ارسال کد تایید</button>
        </form>
    @elseif ($step === 2)
        <p class="text-[#706f6c]">کد تایید به شماره {{ $phone }} ارسال شد.</p>
        <form wire:submit="verifyCode" class="vstack gap-3">
            <input type="text" wire:model="code" class="form-control" placeholder="کد ۶ رقمی">
            @error('code') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
            <button class="btn btn-primary">تایید کد</button>
        </form>
    @elseif ($step === 3)
        <p class="text-[#706f6c]">شماره شما تایید شد. می‌توانید رمز عبور تعیین کنید.</p>
        <form wire:submit="setPasswordAndLogin" class="vstack gap-3">
            <input type="password" wire:model="password" class="form-control" placeholder="رمز عبور (حداقل ۶ کاراکتر)">
            @error('password') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
            <button class="btn btn-primary">ثبت رمز و ورود</button>
        </form>
        <button wire:click="skipPassword" class="btn btn-link">رد کردن و ورود</button>
    @endif
</div>
