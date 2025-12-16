<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'nama' => 'Admin Toko',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'usertype' => 'admin',
        ]);

        // Create Kasir User
        User::create([
            'nama' => 'Kasir 1',
            'email' => 'kasir@gmail.com',
            'password' => Hash::make('kasir123'),
            'usertype' => 'kasir',
        ]);

        // Create Kategori
        $kategoris = ['Minuman', 'Makanan', 'Snack', 'Es Krim', 'Roti'];
        foreach ($kategoris as $kategori) {
            Kategori::create(['kategori' => $kategori]);
        }

        // Create Produk
        $produks = [
            ['nama_produk' => 'Aqua 600ml', 'kategori_id' => 1, 'stok' => 100, 'harga' => 3000],
            ['nama_produk' => 'Teh Botol', 'kategori_id' => 1, 'stok' => 80, 'harga' => 4000],
            ['nama_produk' => 'Pocari Sweat', 'kategori_id' => 1, 'stok' => 50, 'harga' => 7000],
            ['nama_produk' => 'Nasi Goreng', 'kategori_id' => 2, 'stok' => 30, 'harga' => 15000],
            ['nama_produk' => 'Mie Goreng', 'kategori_id' => 2, 'stok' => 25, 'harga' => 12000],
            ['nama_produk' => 'Chitato', 'kategori_id' => 3, 'stok' => 60, 'harga' => 10000],
            ['nama_produk' => 'Taro', 'kategori_id' => 3, 'stok' => 55, 'harga' => 8000],
            ['nama_produk' => 'Oreo', 'kategori_id' => 3, 'stok' => 70, 'harga' => 5000],
            ['nama_produk' => 'Paddle Pop', 'kategori_id' => 4, 'stok' => 40, 'harga' => 5000],
            ['nama_produk' => 'Magnum', 'kategori_id' => 4, 'stok' => 35, 'harga' => 12000],
            ['nama_produk' => 'Roti Tawar', 'kategori_id' => 5, 'stok' => 20, 'harga' => 12000],
            ['nama_produk' => 'Roti Sisir', 'kategori_id' => 5, 'stok' => 18, 'harga' => 8000],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}