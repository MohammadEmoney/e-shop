<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="border rounded-3 bg-white p-4 p-md-5">
                    <h1 class="fs-3 fw-bold mb-1 text-center">ثبت‌نام</h1>
                    <p class="text-[#706f6c] text-center mb-4">برای ساخت حساب، مراحل زیر را تکمیل کنید.</p>

                    <div class="d-flex justify-content-center gap-2 mb-4" aria-label="مراحل ثبت‌نام">
                        @foreach ([1, 2, 3] as $stepNumber)
                            <span class="badge rounded-pill {{ $step >= $stepNumber ? 'bg-primary' : 'bg-light text-dark border' }}">
                                {{ $stepNumber }}
                            </span>
                        @endforeach
                    </div>

                    @if ($step === 1)
                        <form wire:submit="sendOtp" class="vstack gap-3">
                            <div>
                                <label class="form-label" for="register-name">نام و نام خانوادگی</label>
                                <input type="text" id="register-name" wire:model="name"
                                       class="form-control" placeholder="نام و نام خانوادگی">
                                @error('name') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="form-label" for="register-phone">شماره موبایل</label>
                                <input type="text" id="register-phone" inputmode="numeric" wire:model="phone"
                                       class="form-control" placeholder="09121234567">
                                @error('phone') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                            </div>
                            <button class="btn btn-primary btn-lg" wire:loading.attr="disabled" wire:target="sendOtp">
                                <span wire:loading.remove wire:target="sendOtp">ارسال کد تایید</span>
                                <span wire:loading wire:target="sendOtp">در حال ارسال...</span>
                            </button>
                        </form>
                    @elseif ($step === 2)
                        <p class="text-[#706f6c] text-center">
                            کد تایید به شماره
                            <span class="fw-semibold" dir="ltr">{{ $phone }}</span>
                            ارسال شد.
                        </p>
                        <form wire:submit="verifyCode" class="vstack gap-3">
                            <div>
                                <label class="form-label" for="register-code">کد ۶ رقمی</label>
                                <input type="text" id="register-code" inputmode="numeric" wire:model="code"
                                       class="form-control" placeholder="------">
                                @error('code') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                            </div>
                            <button class="btn btn-primary btn-lg" wire:loading.attr="disabled" wire:target="verifyCode">
                                <span wire:loading.remove wire:target="verifyCode">تایید کد</span>
                                <span wire:loading wire:target="verifyCode">در حال بررسی...</span>
                            </button>
                        </form>
                    @elseif ($step === 3)
                        <p class="text-[#706f6c] text-center">شماره شما تایید شد. می‌توانید رمز عبور تعیین کنید.</p>
                        <form wire:submit="setPasswordAndLogin" class="vstack gap-3">
                            <div>
                                <label class="form-label" for="register-password">رمز عبور</label>
                                <input type="password" id="register-password" wire:model="password"
                                       class="form-control" placeholder="حداقل ۶ کاراکتر">
                                @error('password') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                            </div>
                            <button class="btn btn-primary btn-lg" wire:loading.attr="disabled" wire:target="setPasswordAndLogin">
                                <span wire:loading.remove wire:target="setPasswordAndLogin">ثبت رمز و ورود</span>
                                <span wire:loading wire:target="setPasswordAndLogin">در حال ورود...</span>
                            </button>
                        </form>
                        <button wire:click="skipPassword" class="btn btn-link w-100 mt-2" wire:loading.attr="disabled">
                            رد کردن و ورود
                        </button>
                    @endif

                    <p class="text-center text-[#706f6c] mt-4 mb-0">
                        حساب دارید؟
                        <a href="{{ route('login') }}" class="text-decoration-none">ورود</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
