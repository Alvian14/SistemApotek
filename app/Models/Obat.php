<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'gambar_obat',
        'jenis_obat',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'tanggal_kadaluarsa',
        'supplier_id',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
