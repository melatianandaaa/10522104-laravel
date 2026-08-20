<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan; // <--- Jangan sampai ketinggalan import ini ya!

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 50 data pelanggan acak
        Pelanggan::factory(50)->create();
    }
}