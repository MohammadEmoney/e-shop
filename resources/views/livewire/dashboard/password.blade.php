<div class="max-w-md">
    <h1 class="fs-3 fw-bold mb-3">تغییر رمز عبور</h1>

    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif

    <form wire:submit="update" class="vstack gap-3">
        <input type="password" wire:model="current" class="form-control" placeholder="رمز فعلی">
        @error('current') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
        <input type="password" wire:model="new" class="form-control" placeholder="رمز جدید">
        @error('new') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
        <input type="password" wire:model="confirm" class="form-control" placeholder="تکرار رمز جدید">
        @error('confirm') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
        <button class="btn btn-primary">تغییر رمز</button>
    </form>
</div>
