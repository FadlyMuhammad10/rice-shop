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
        Schema::create('stock_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // sale, purchase, adjustment, transfer, etc
            $table->decimal('old_stock', 16, 6);
            $table->decimal('new_stock',16, 6);
            $table->decimal('difference', 16, 6);
            
            // polymorphic reference
            $table->nullableMorphs('reference'); 
            // akan membuat reference_type VARCHAR & reference_id BIGINT

            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};
