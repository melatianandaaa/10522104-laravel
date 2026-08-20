<?php

namespace Database\Factories;

use App\Models\Produk;
use App\Models\Kategori; // <-- BARIS INI YANG WAJIB ADA AGAR CONTOH MODUL BISA JALAN!
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    protected $model = Produk::class;

    public function definition(): array
    {
        return [
            'nama_produk' => fake()->firstName(), 
            'id_kategori_produk' => Kategori::inRandomOrder()->first()?->id, 
            'stok' => fake()->randomNumber(2), 
            'harga_produk' => fake()->numberBetween(10000, 100000) 
        ];
    }
}