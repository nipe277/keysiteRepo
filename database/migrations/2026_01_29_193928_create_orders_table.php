<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\ForeignIdColumnDefinition;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('store_id')->nullable();
            $table->decimal('total_price', 10, 2);
            $table->foreignId('status_id');
            $table->enum('payment_method', ['credit_card', 'money', 'bank_transfer']);
            $table->enum('delivery_method', ['mail', 'pickup']);
            $table->foreignId('promotion_id')->nullable();
            $table->json('products');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
