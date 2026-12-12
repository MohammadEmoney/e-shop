<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="border rounded-3 bg-white p-4 p-md-5">
                    <h1 class="fs-3 fw-bold mb-1 text-center">پروفایل</h1>
                    <p class="text-[#706f6c] text-center mb-4">اطلاعات حساب خود را به‌روزرسانی کنید.</p>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form wire:submit="save" class="vstack gap-3">
                        <div>
                            <label class="form-label" for="profile-name">نام</label>
                            <input type="text" id="profile-name" wire:model="name" class="form-control" placeholder="نام">
                            @error('name') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label" for="profile-phone">شماره موبایل</label>
                            <input type="text" id="profile-phone" class="form-control" dir="ltr" disabled
                                   value="{{ $phone }}" placeholder="شماره موبایل">
                        </div>
                        <button class="btn btn-primary btn-lg" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">ذخیره</span>
                            <span wire:loading wire:target="save">در حال ذخیره...</span>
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
