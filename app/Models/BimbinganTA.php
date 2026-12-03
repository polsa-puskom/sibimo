<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BimbinganTA extends Model
{
    use HasFactory;

    protected $table = 'bimbingan_ta';

    protected $primaryKey = 'id_bimbinganta';

    protected $fillable = [
        'id_mahasiswa',
        'id_dosen',
        'id_pengajuanta',
        'materi',
        'file',
        'catatan',
        'tanggal_bimbingan',
        'balasan',
        'file_balasan',
        'status',
        'is_selesai_dospem',
        'waktu_selesai_dospem',
    ];


    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }

    // Relasi ke dosen (karena dospem = dosen)
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function pengajuanTA()
    {
        return $this->belongsTo(PengajuanTA::class, 'id_pengajuanta');
    }

    public function riwayatTA()
    {
        return $this->hasMany(RiwayatBimbinganTA::class, 'id_bimbinganta', 'id_bimbinganta');
    }


}
