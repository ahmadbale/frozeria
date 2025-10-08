<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'kode_supplier',
        'nama_supplier',
        'nama_pic_supplier',
        'alamat_supplier',
        'telepon_supplier',
        'email_supplier',
        'status_supplier',
    ];

    //Relasi ke Barang
    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
