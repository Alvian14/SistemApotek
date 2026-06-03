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
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('nota');
            $table->dateTime('tanggal_nota');
            $table->unsignedInteger('diskon');
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('total_harga');
            $table->timestamps();

            $table->foreignId('pelanggan_id')->constrained('pelanggan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
