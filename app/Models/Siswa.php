<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    public function peminjaman()
{
    return $this->hasMany(Peminjaman::class);
}
}
