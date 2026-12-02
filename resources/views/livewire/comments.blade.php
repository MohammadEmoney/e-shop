<div class="flex flex-col gap-5">
    <h3 class="text-lg font-semibold text-dark">نظرات ({{ $commentable->comments()->count() }})</h3>

    {{-- Add comment form --}}
    <div class="rounded-[10px] border border-stroke bg-white p-5 shadow-1">
        <form wire:submit="addComment">
            <textarea wire:model="body" rows="3" placeholder="دیدگاه خود را بنویسید..."
                      class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm outline-none focus:border-primary"></textarea>
            @error('body') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
            <div class="mt-3 flex justify-end">
                <button type="submit"
                        class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-white hover:bg-primary-dark">
                    ثبت نظر
                </button>
            </div>
        </form>
    </div>

    {{-- Comments list --}}
    <div class="flex flex-col gap-4">
        @forelse ($this->rootComments as $comment)
            @include('livewire.comment-item', ['comment' => $comment, 'depth' => 0])
        @empty
            <p class="text-sm text-[#99A2B7]">هنوز نظری ثبت نشده است.</p>
        @endforelse
    </div>
</div>