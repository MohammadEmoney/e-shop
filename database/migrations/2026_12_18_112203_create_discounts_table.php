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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();

            // The discount code as entered by customers (e.g. FIRST_PURCHASE).
            $table->string('code')->unique();

            // Discount kind: percentage or fixed amount (in toman).
            $table->string('type');

            // The discount value (e.g. 10 for 10%, or 50000 for 50,000 toman).
            $table->integer('value');

            // Optional expiry; null means it never expires.
            $table->timestamp('expires_at')->nullable();

            // Optional cart total bounds; null means no bound.
            $table->integer('min_cart_price')->nullable();
            $table->integer('max_cart_price')->nullable();

            // Optional maximum number of times the code can be used; null = unlimited.
            $table->integer('usage_limit')->nullable();

            // Number of times the code has been used.
            $table->integer('used_count')->default(0);

            $table->boolean('is_active')->default(true);

            // Optional user restriction; null = available to all customers.
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
