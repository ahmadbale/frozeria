<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'kode_supplier' => 'SUP001',
                'nama_supplier' => 'PT. Maju Jaya Elektronik',
                'nama_pic_supplier' => 'Heru Budianto',
                'alamat_supplier' => 'Jl Mangga Besar No. 12',
                'telepon_supplier' => '081234567890',
                'email_supplier' => 'majujaya@gmail.com',
                'status_supplier' => 'Aktif',
            ],
            [
                'kode_supplier' => 'SUP002',
                'nama_supplier' => 'PT. Budi Berkarya',
                'nama_pic_supplier' => 'Muhammad Alif',
                'alamat_supplier' => 'Jl Bungur Asri',
                'telepon_supplier' => '082345678901',
                'email_supplier' => 'budikarya@gmail.com',
                'status_supplier' => 'Aktif',
            ],
            [
                'kode_supplier' => 'SUP003',
                'nama_supplier' => 'CV. Kuda Mas',
                'nama_pic_supplier' => 'Siti Aminah',
                'alamat_supplier' => 'Surabaya',
                'telepon_supplier' => '083456789012',
                'email_supplier' => 'kudamas12@gmail.com',
                'status_supplier' => 'Aktif',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}