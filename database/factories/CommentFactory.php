<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'commentable_type' => Blog::class,
            'commentable_id' => Blog::factory(),
            'commenter_type' => User::class,
            'commenter_id' => User::factory(),
            'parent_id' => null,
            'body' => fake()->paragraph(),
            'read_at' => null,
        ];
    }

    /**
     * Attach the comment to a specific commentable model.
     *
     * @param  Model  $commentable
     */
    public function commentable($commentable): static
    {
        return $this->state(fn () => [
            'commentable_type' => $commentable->getMorphClass(),
            'commentable_id' => $commentable->getKey(),
        ]);
    }

    /**
     * Set the writer (commenter) of the comment.
     *
     * @param  Model  $commenter
     */
    public function commenter($commenter): static
    {
        return $this->state(fn () => [
            'commenter_type' => $commenter->getMorphClass(),
            'commenter_id' => $commenter->getKey(),
        ]);
    }

    /**
     * Make the comment a reply to another comment.
     */
    public function reply(Comment $parent): static
    {
        return $this->state(fn () => [
            'commentable_type' => $parent->commentable_type,
            'commentable_id' => $parent->commentable_id,
            'parent_id' => $parent->id,
        ]);
    }

    /**
     * Mark the comment as read.
     */
    public function read(): static
    {
        return $this->state(fn () => ['read_at' => now()]);
    }
}
