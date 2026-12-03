<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistribusiPKL extends Model
{
    protected $table = 'distribusi_pkl';
    protected $primaryKey = 'id_distribusipkl';

    protected $fillable = [
        'id_mahasiswa',
        'id_bimbinganpkl',
        'file_fullbab',
        'nim',
        'nama_mahasiswa',
        'prodi',
        'tanggal_distribusi',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }

    public function bimbinganPkl()
    {
        return $this->belongsTo(BimbinganPkl::class, 'id_bimbinganpkl');
    }
}
