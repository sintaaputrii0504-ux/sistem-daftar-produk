<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       DB::table('produks')->insert([
        [
            'nama_produk' => 'ASUS TUF Gaming A15',
            'harga' => 11199000,
            'stok' => 5,
        ],
[
    'nama_produk' => 'Lenovo LOQ 15',
    'harga' => 12799000,
    'stok' => 8
],
[
    'nama_produk' => 'HP Victus 15',
    'harga' => 11699000,
    'stok' => 6
]
]);

    }
}
