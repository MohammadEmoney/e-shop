<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="border rounded-3 bg-white p-4 p-md-5">
                    <h1 class="fs-3 fw-bold mb-1 text-center">تغییر رمز عبور</h1>
                    <p class="text-[#706f6c] text-center mb-4">برای امنیت حساب، رمز عبور جدید انتخاب کنید.</p>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form wire:submit="update" class="vstack gap-3">
                        <div>
                            <label class="form-label" for="password-current">رمز فعلی</label>
                            <input type="password" id="password-current" wire:model="current"
                                   class="form-control" placeholder="رمز فعلی">
                            @error('current') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label" for="password-new">رمز جدید</label>
                            <input type="password" id="password-new" wire:model="new"
                                   class="form-control" placeholder="رمز جدید">
                            @error('new') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label" for="password-confirm">تکرار رمز جدید</label>
                            <input type="password" id="password-confirm" wire:model="confirm"
                                   class="form-control" placeholder="تکرار رمز جدید">
                            @error('confirm') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                        <button class="btn btn-primary btn-lg" wire:loading.attr="disabled" wire:target="update">
                            <span wire:loading.remove wire:target="update">تغییر رمز</span>
                            <span wire:loading wire:target="update">در حال ذخیره...</span>
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('dashboard') }}" class="btn btn-link">بازگشت به داشبورد</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
