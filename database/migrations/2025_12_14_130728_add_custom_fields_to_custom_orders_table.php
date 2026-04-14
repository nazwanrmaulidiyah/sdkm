<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up()
    {
        Schema::table('custom_orders', function (Blueprint $table) {
            $table->string('artist')->nullable()->after('product_id');
            $table->string('payment_proof')->nullable()->after('payment_method');
            $table->string('whatsapp')->nullable()->after('phone');
        });
    }

    public function down()
    {
        Schema::table('custom_orders', function (Blueprint $table) {
            $table->dropColumn(['artist','payment_proof','whatsapp']);
        });
    }
};
