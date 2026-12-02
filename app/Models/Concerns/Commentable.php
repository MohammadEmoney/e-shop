<?php

namespace App\Models\Concerns;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Adds a polymorphic one-to-many "comments" relation to a model.
 * Use on any commentable model (Product, Blog, ...).
 */
trait Commentable
{
    /**
     * Get all comments attached to this model.
     *
     * @return MorphMany<Comment, $this>
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')->orderBy('created_at');
    }

    /**
     * The top-level (non-reply) comments on this model.
     *
     * @return MorphMany<Comment, $this>
     */
    public function rootComments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')
            ->whereNull('parent_id')
            ->orderBy('created_at');
    }
}
