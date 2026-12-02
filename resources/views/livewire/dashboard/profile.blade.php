<div class="max-w-md">
    <h1 class="fs-3 fw-bold mb-3">پروفایل</h1>

    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif

    <form wire:submit="save" class="vstack gap-3">
        <input type="text" wire:model="name" class="form-control" placeholder="نام">
        @error('name') <p class="text-danger small mb-0">{{ $message }}</p> @enderror
        <input type="text" wire:model="phone" class="form-control" disabled placeholder="شماره موبایل">
        <button class="btn btn-primary">ذخیره</button>
    </form>
</div>
