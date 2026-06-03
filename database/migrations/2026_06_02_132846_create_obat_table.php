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
        Schema::create('obat', function (Blueprint $table) {
            $table->id();
            $table->string('kode_obat')->unique();
            $table->string('nama_obat');
            $table->string('gambar_obat')->nullable();
            $table->string('jenis_obat');
            $table->string('satuan');
            $table->unsignedInteger('harga_beli');
            $table->unsignedInteger('harga_jual');
            $table->Integer('stok');
            $table->date('tanggal_kadaluarsa');

            $table->foreignId('supplier_id')->constrained('supplier')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};
