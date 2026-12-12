<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="border rounded-3 bg-white p-4 p-md-5">
                    <h1 class="fs-3 fw-bold mb-1 text-center">ورود</h1>
                    <p class="text-[#706f6c] text-center mb-4">به حساب کاربری خود وارد شوید.</p>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <div class="btn-group w-100 mb-4" role="group" aria-label="روش ورود">
                        <button type="button"
                                class="btn {{ $method === 'otp' ? 'btn-primary' : 'btn-outline-primary' }}"
                                wire:click="switchMethod('otp')">
                            با کد یکبارمصرف
                        </button>
                        <button type="button"
                                class="btn {{ $method === 'password' ? 'btn-primary' : 'btn-outline-primary' }}"
                                wire:click="switchMethod('password')">
                            با رمز عبور
                        </button>
                    </div>

                    <form wire:submit="loginWith{{ $method === 'otp' ? 'Otp' : 'Password' }}" class="vstack gap-3">
                        <div>
                            <label class="form-label" for="login-phone">شماره موبایل</label>
                            <input type="text" id="login-phone" inputmode="numeric" wire:model="phone"
                                   class="form-control" placeholder="09121234567">
                            @error('phone') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>

                        @if ($method === 'otp')
                            <div>
                                <label class="form-label" for="login-code">کد ۶ رقمی</label>
                                <input type="text" id="login-code" inputmode="numeric" wire:model="code"
                                       class="form-control" placeholder="------">
                                @error('code') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                            </div>
                            <button type="button" wire:click="sendOtp" class="btn btn-outline-primary btn-sm"
                                    wire:loading.attr="disabled" wire:target="sendOtp">
                                ارسال کد
                            </button>
                        @else
                            <div>
                                <label class="form-label" for="login-password">رمز عبور</label>
                                <input type="password" id="login-password" wire:model="password"
                                       class="form-control" placeholder="رمز عبور">
                                @error('password') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        <button class="btn btn-primary btn-lg" wire:loading.attr="disabled">
                            <span wire:loading.remove>ورود</span>
                            <span wire:loading>در حال ورود...</span>
                        </button>
                    </form>

                    <p class="text-center text-[#706f6c] mt-4 mb-0">
                        حساب ندارید؟
                        <a href="{{ route('register') }}" class="text-decoration-none">ثبت‌نام</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
