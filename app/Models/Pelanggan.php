<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'kode_pelanggan',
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
