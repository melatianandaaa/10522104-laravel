<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create([
            'id' => 700,
            'nama_kategori' => 'Baju'
        ]);

        Kategori::create([
            'id' => 701,
            'nama_kategori' => 'Sepatu'
        ]);

        Kategori::create([
            'id' => 702,
            'nama_kategori' => 'Celana'
        ]);

        Kategori::create([
            'id' => 703,
            'nama_kategori' => 'Jaket'
        ]);
    }
}