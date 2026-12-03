<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatBimbinganTA extends Model
{
    use HasFactory;

    protected $table = 'riwayat_bimbinganta';
    protected $primaryKey = 'id_riwayat_bimbinganta';

    protected $fillable = [
        'id_bimbinganta',
        'id_mahasiswa',
        'id_dosen',
        'tanggal_bimbingan',
        'materi',
        'balasan',
        'status',
    ];

    // Relasi ke BimbinganPKL
    public function bimbinganTA()
    {
        return $this->belongsTo(BimbinganTA::class, 'id_bimbinganta', 'id_bimbinganta');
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
