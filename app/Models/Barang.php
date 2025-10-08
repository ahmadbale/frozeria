<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'supplier_id',
        'jenis_barang',
        'jumlah_stok',
        'harga',
        'tanggal_masuk',
        'gambar', 
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'harga' => 'decimal:2',
    ];

    //Function untuk merelasikan tabel barang dengan supplier
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
