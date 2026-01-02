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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // INV-2024-089
            $table->date('transaction_date');
            $table->time('transaction_time');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('tax', 15, 2)->default(0); // PPN
            $table->decimal('total', 15, 2);
            $table->enum('payment_method', ['tunai', 'transfer', 'ewallet']);
            $table->enum('status', ['pending', 'selesai', 'dibatalkan'])->default('pending');
            $table->string('customer_name')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
