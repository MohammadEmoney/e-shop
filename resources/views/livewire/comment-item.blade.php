<div class="rounded-[10px] border border-stroke bg-white p-4 shadow-1 {{ $depth > 0 ? 'mr-6' : '' }}">
    <div class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary/10 text-sm font-bold text-primary">
                {{ $comment->commenter?->initials() ?? '؟' }}
            </div>
            <div>
                <p class="text-sm font-semibold text-dark">
                    {{ $comment->commenter?->name ?? 'کاربر' }}
                </p>
                <p class="text-xs text-[#99A2B7]">{{ $comment->created_at?->diffForHumans() }}</p>
            </div>
        </div>

        @if (auth('admin')->check() && auth('admin')->user()->hasPermissionTo('comments.read'))
            <button type="button" wire:click="{{ $comment->isRead() ? 'markUnread' : 'markRead' }}({{ $comment->id }})"
                    class="rounded-full px-2 py-1 text-xs {{ $comment->isRead() ? 'bg-success-light text-success' : 'bg-warning-light text-warning' }}">
                {{ $comment->isRead() ? 'خوانده‌شده' : 'خوانده‌نشده' }}
            </button>
        @endif
    </div>

    <p class="mt-2 text-sm leading-6 text-[#2B2B2B]">{{ $comment->body }}</p>

    @if ($depth < 2)
        <div class="mt-2">
            @if ($replyingTo === $comment->id)
                <form wire:submit="submitReply({{ $comment->id }})" class="mt-2">
                    <textarea wire:model="replyBody" rows="2" placeholder="پاسخ..."
                              class="w-full rounded-lg border border-form-stroke bg-white px-4 py-2 text-sm outline-none focus:border-primary"></textarea>
                    @error('replyBody') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
                    <div class="mt-2 flex items-center gap-2">
                        <button type="submit" class="rounded-lg bg-primary px-3 py-1.5 text-xs text-white hover:bg-primary-dark">ثبت پاسخ</button>
                        <button type="button" wire:click="cancelReply" class="text-xs text-[#99A2B7]">انصراف</button>
                    </div>
                </form>
            @else
                <button type="button" wire:click="replyTo({{ $comment->id }})" class="text-xs font-medium text-primary">
                    پاسخ
                </button>
            @endif
        </div>
    @endif

    @if ($comment->replies->isNotEmpty())
        <div class="mt-3 flex flex-col gap-3">
            @foreach ($comment->replies as $reply)
                @include('livewire.comment-item', ['comment' => $reply, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</div>