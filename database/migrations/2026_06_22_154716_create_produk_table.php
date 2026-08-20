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
        Schema::create('produk', function (Blueprint $table) {
            $table->id();

            // GANTI BARIS INI
            $table->unsignedBigInteger('id_kategori_produk');

            $table->string('nama_produk');
            $table->integer('stok');
            $table->decimal('harga_produk', 10, 2);
            $table->string('foto_produk')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};