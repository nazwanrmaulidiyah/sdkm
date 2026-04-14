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
        Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('custom_order_id')->nullable()->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->string('email');
        $table->string('phone');
        $table->decimal('amount', 12, 2);
        $table->string('payment_method');
        $table->string('proof')->nullable();
        $table->enum('status', ['pending','paid','failed'])->default('pending');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
