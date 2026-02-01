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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid();
            $table->timestamps();
            $table->string('name');
            $table->string('full_name'); 
            $table->string('group_id')->nullable();
            $table->string('kind_id')->nullable();
            $table->string('code');
            $table->string('article');
            $table->string('unit');
            $table->string('vat_rate');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
