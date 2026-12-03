<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class RiwayatBimbinganPKL extends Model
{
    use HasFactory;

    protected $table = 'riwayat_bimbinganpkl';
    protected $primaryKey = 'id_riwayat_bimbinganpkl';

    protected $fillable = [
        'id_bimbinganpkl',
        'id_mahasiswa',
        'id_dosen',
        'tanggal_bimbingan',
        'materi',
        'status',
    ];

    // Relasi ke BimbinganPKL
    public function bimbinganPkl()
    {
        return $this->belongsTo(BimbinganPkl::class, 'id_bimbinganpkl', 'id_bimbinganpkl');
    }

    // Relasi ke Mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    // Relasi ke Dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id_dosen');
    }
}
