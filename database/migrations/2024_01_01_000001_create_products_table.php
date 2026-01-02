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
            $table->string('sku')->unique(); // SKU produk seperti PA-24-001
            $table->string('name');
            $table->string('category');
            $table->decimal('price', 15, 2); // Harga jual
            $table->decimal('cost', 15, 2); // Harga beli
            $table->integer('stock')->default(0);
            $table->decimal('margin', 5, 2)->default(0); // Margin dalam persen
            $table->integer('min_stock')->default(10);
            $table->date('last_restock')->nullable();
            $table->string('image')->nullable();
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
