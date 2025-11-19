<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id()->startingValue(10000001);
            $table->string('order_user');
            $table->integer('order_status')->default('1');
            $table->string('order_price');
            $table->string('order_first_name');
            $table->string('order_last_name');
            $table->string('order_address_1');
            $table->string('order_address_2')->nullable();
            $table->string('order_city');
            $table->string('order_state');
            $table->string('order_zipcode');
            $table->string('order_email');
            $table->string('order_phone');
            $table->string('order_payment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
