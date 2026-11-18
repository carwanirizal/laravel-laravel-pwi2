<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('id_product');                    // primary key
            $table->string('name_product');
            $table->integer('stock_product');
            $table->integer('price_product');
            $table->text('desc_product')->nullable();
            $table->unsignedBigInteger('id_category');   // merujuk ke tabel category_product
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};