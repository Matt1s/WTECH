<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->double('price');
            $table->foreignId('product_details_id')->constrained('product_details');
            $table->foreignId('material_id')->constrained('materials');
            $table->double('size');
            $table->integer('state');
            $table->foreignId('gallery_id')->constrained('galleries');
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
