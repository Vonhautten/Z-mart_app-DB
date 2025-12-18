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
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id_orders');
            $table->unsignedBigInteger('id_users');
            $table->decimal('total_price', 12, 2);
            $table->text('alamat_pengiriman');
            $table->enum('status', ['menunggu pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan']);
            $table->timestamps();

            $table->foreign('id_users')->references('id_users')->on('tbl_users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
