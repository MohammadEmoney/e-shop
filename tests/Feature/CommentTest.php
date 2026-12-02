<?php

use App\Livewire\Comments;
use App\Models\Admin;
use App\Models\Blog;
use App\Models\Comment;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed([
        AdminSeeder::class,
        RolesAndPermissionsSeeder::class,
    ]);
});

it('attaches comments polymorphically to products and blogs', function () {
    $product = Product::factory()->create();
    $blog = Blog::factory()->create();
    $user = User::factory()->create();

    $productComment = Comment::factory()->commentable($product)->commenter($user)->create(['body' => 'محصول خوبی است']);
    $blogComment = Comment::factory()->commentable($blog)->commenter($user)->create(['body' => 'مقاله مفیدی بود']);

    expect($product->comments()->count())->toBe(1)
        ->and($product->comments->first()->body)->toBe('محصول خوبی است')
        ->and($blog->comments()->count())->toBe(1)
        ->and($blog->comments->first()->body)->toBe('مقاله مفیدی بود')
        ->and($productComment->commentable->is($product))->toBeTrue()
        ->and($blogComment->commentable->is($blog))->toBeTrue();
});

it('supports replies to a comment', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create();

    $root = Comment::factory()->commentable($product)->commenter($user)->create(['body' => 'نظر اصلی']);
    $reply = Comment::factory()->reply($root)->commenter($user)->create(['body' => 'پاسخ به نظر']);

    expect($root->replies()->count())->toBe(1)
        ->and($root->replies->first()->body)->toBe('پاسخ به نظر')
        ->and($reply->isReply())->toBeTrue()
        ->and($reply->parent->is($root))->toBeTrue()
        ->and($product->rootComments()->count())->toBe(1);
});

it('marks a comment as read via read_at', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create();

    $comment = Comment::factory()->commentable($product)->commenter($user)->create();

    expect($comment->isRead())->toBeFalse()
        ->and($comment->read_at)->toBeNull();

    $comment->markAsRead();
    $comment->refresh();

    expect($comment->isRead())->toBeTrue()
        ->and($comment->read_at)->not->toBeNull();
});

it('allows a customer to add a comment and a reply through the comments component', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create();

    Livewire::actingAs($user, 'web')
        ->test(Comments::class, ['commentable' => $product])
        ->set('body', 'نظر آزمایشی')
        ->call('addComment')
        ->assertHasNoErrors();

    $root = $product->comments()->whereNull('parent_id')->first();
    expect($root)->not->toBeNull()
        ->and($root->body)->toBe('نظر آزمایشی');

    // Reply to the root comment.
    Livewire::actingAs($user, 'web')
        ->test(Comments::class, ['commentable' => $product])
        ->set('replyingTo', $root->id)
        ->set('replyBody', 'پاسخ')
        ->call('submitReply', $root->id)
        ->assertHasNoErrors();

    expect($root->replies()->count())->toBe(1)
        ->and($root->replies->first()->body)->toBe('پاسخ');
});

it('lets an admin mark a comment as read', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create();

    $comment = Comment::factory()->commentable($product)->commenter($user)->create();

    $admin = Admin::query()->where('username', 'admin')->firstOrFail();

    Livewire::actingAs($admin, 'admin')
        ->test(Comments::class, ['commentable' => $product])
        ->call('markRead', $comment->id)
        ->assertHasNoErrors();

    expect($comment->fresh()->read_at)->not->toBeNull();
});
