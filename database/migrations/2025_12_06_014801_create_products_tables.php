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
            $table->id();
            $table->bigInteger('product_category_id');
            $table->bigInteger('product_unit_id');
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->string('code');
            $table->string('desc')->nullable();
            $table->boolean('is_sale')->default(0);
            $table->boolean('allow_negative_stock')->default(0);
            $table->bigInteger('min_stock')->default(0)->nullable();
            $table->bigInteger('base_price')->default(0);
            $table->bigInteger('capital_price')->default(0)->nullable();
            $table->text('image')->nullable();
            $table->timestamps();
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
