<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable()->index(); // jika review berhubungan ke produk
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->tinyInteger('rating')->default(5)->unsigned(); // 1..5
            $table->string('author_name')->nullable();
            $table->string('author_email')->nullable();
            $table->text('body');
            $table->timestamps();

            // jika ada table users & products uncomment foreign keys:
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            // $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
