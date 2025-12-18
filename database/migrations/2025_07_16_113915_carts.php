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
        Schema::create('carts', function (Blueprint $table) {
            $table->bigIncrements('id_carts');
            $table->unsignedBigInteger('id_users');
            $table->unsignedBigInteger('id_products');
            $table->integer('quantity');
            $table->timestamps();

            $table->foreign('id_users')->references('id_users')->on('tbl_users')->onDelete('cascade');
            $table->foreign('id_products')->references('id_products')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
