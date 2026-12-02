<?php

namespace App\Livewire;

use App\Livewire\Concerns\AuthorizesAdmin;
use App\Livewire\Concerns\DispatchesToasts;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Reusable polymorphic comment thread. Mount on any commentable model:
 *
 *     <livewire:comments :commentable="$product" />
 *
 * Supports replying to comments and (admin) marking comments as read/unread.
 */
class Comments extends Component
{
    use AuthorizesAdmin;
    use DispatchesToasts;

    public Model $commentable;

    public string $body = '';

    public ?int $replyingTo = null;

    public string $replyBody = '';

    /** @var array<int, bool> Tracks which replies are expanded. */
    public array $openReplies = [];

    public function mount(Model $commentable): void
    {
        $this->commentable = $commentable;
    }

    public function addComment(): void
    {
        $this->validate(['body' => ['required', 'string', 'max:2000']]);

        /** @phpstan-ignore-next-line polymorphic commentable */
        $this->commentable->comments()->create([
            'commenter_type' => $this->commenter()->getMorphClass(),
            'commenter_id' => $this->commenter()->getKey(),
            'parent_id' => null,
            'body' => $this->body,
        ]);

        $this->body = '';

        $this->flashToast('نظر شما ثبت شد.');
    }

    public function replyTo(int $commentId): void
    {
        $this->replyingTo = $commentId;
        $this->replyBody = '';
    }

    public function cancelReply(): void
    {
        $this->replyingTo = null;
        $this->replyBody = '';
    }

    public function submitReply(int $commentId): void
    {
        $this->validate(['replyBody' => ['required', 'string', 'max:2000']]);

        $parent = Comment::query()->findOrFail($commentId);

        /** @phpstan-ignore-next-line polymorphic commentable */
        $this->commentable->comments()->create([
            'commenter_type' => $this->commenter()->getMorphClass(),
            'commenter_id' => $this->commenter()->getKey(),
            'parent_id' => $parent->id,
            'body' => $this->replyBody,
        ]);

        $this->replyingTo = null;
        $this->replyBody = '';

        $this->flashToast('پاسخ ثبت شد.');
    }

    public function markRead(int $commentId): void
    {
        $this->authorizeAdmin('comments.read');

        Comment::query()->findOrFail($commentId)->markAsRead();

        $this->flashToast('نظر به‌عنوان خوانده‌شده علامت‌گذاری شد.');
    }

    public function markUnread(int $commentId): void
    {
        $this->authorizeAdmin('comments.read');

        Comment::query()->whereKey($commentId)->update(['read_at' => null]);

        $this->flashToast('علامت خوانده‌شده برداشته شد.');
    }

    /**
     * The top-level comments on this commentable, with replies eager-loaded.
     *
     * @return Collection<int, Comment>
     */
    public function getRootCommentsProperty(): Collection
    {
        return $this->commentable
            /** @phpstan-ignore-next-line polymorphic commentable */
            ->comments()
            ->with(['commenter', 'replies.commenter'])
            ->whereNull('parent_id')
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * The model/guard that may currently leave a comment (User or Admin).
     */
    protected function commenter(): Model
    {
        if (Auth::guard('admin')->check()) {
            return Auth::guard('admin')->user();
        }

        return Auth::guard('web')->user() ?? new User;
    }

    public function render(): string
    {
        return 'livewire.comments';
    }
}
