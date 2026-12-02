<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Polymorphic comments usable on any model (products, blogs, ...).
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // The model the comment belongs to (Product, Blog, ...).
            $table->morphs('commentable');
            $table->index(['commentable_type', 'commentable_id'], 'comments_commentable_index');

            // The writer (User or Admin) - polymorphic because both are auth models.
            $table->morphs('commenter');
            $table->index(['commenter_type', 'commenter_id'], 'comments_commenter_index');

            // For replies: a comment can be a child of another comment.
            $table->foreignId('parent_id')->nullable()->constrained('comments')->nullOnDelete();

            $table->text('body');

            // Marks a comment as read/seen by its recipient (e.g. the author).
            $table->timestamp('read_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
