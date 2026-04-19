<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans'; // <-- WAJIB TAMBAH INI

    protected $fillable = [
        'alat_id',
        'guru_id',
        'siswa_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];
    
public function alat()
{
    return $this->belongsTo(\App\Models\Alat::class);
}


public function guru()
{
    return $this->belongsTo(Guru::class);
    }
public function siswa()
    {
    return $this->belongsTo(Siswa::class);
    }

}
