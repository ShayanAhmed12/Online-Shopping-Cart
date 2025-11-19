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
        Schema::create('products', function (Blueprint $table) {
            $table->id()->startingValue(1000001);;
            $table->string('p_name');
            $table->string('stock');
            $table->string('p_desc_short');
            $table->string('p_desc_long', 2000);
            $table->string('p_price_regular');
            $table->string('p_price_sale')->nullable();
            $table->string('cat_id');
            $table->string('image');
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
        Schema::dropIfExists('products');
    }
};
