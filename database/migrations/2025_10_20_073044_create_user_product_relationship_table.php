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
        Schema::create('user_product_relationship', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->enum('relation', ['purchased', 'wishlisted', 'subscribed'])->index();
            $table->timestamp('occurred_at')->nullable()->index();
            $table->unique([ 'user_id','product_id','relation' ]);
            $table->index([ 'user_id','relation' ]);
            $table->index([ 'product_id','relation' ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_product_relationship');
    }
};
