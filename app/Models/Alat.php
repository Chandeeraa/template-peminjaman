<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'stok',
        'kondisi'
    ];

    public function peminjaman()
{
    return $this->hasMany(\App\Models\Peminjaman::class);
}
}
