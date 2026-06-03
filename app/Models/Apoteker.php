<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apoteker extends Model
{
    protected $table = 'apoteker';

    protected $fillable = [
        'kode_apoteker',
        'nama',
        'alamat',
        'no_telepon',
        'kota',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
