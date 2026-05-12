<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Elektronik', 'deskripsi' => 'Barang elektronik dan perangkat'],
            ['nama_kategori' => 'Furniture', 'deskripsi' => 'Furnitur dan perlengkapan rumah tangga'],
            ['nama_kategori' => 'Pakaian', 'deskripsi' => 'Pakaian dan fashion'],
            ['nama_kategori' => 'Makanan', 'deskripsi' => 'Produk makanan'],
            ['nama_kategori' => 'Minuman', 'deskripsi' => 'Produk minuman'],
            ['nama_kategori' => 'Alat Tulis', 'deskripsi' => 'Perlengkapan alat tulis'],
            ['nama_kategori' => 'Lainnya', 'deskripsi' => 'Kategori lainnya'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
