<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanPKL extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_pkl';

    protected $primaryKey = 'id_pengajuanpkl';
    protected $fillable = [
        'id_mahasiswa',
        'id_dosen',
        'judul_laporan',
        'tempat_pkl',
        'alamat_pkl',
        'status',
        'alasan_reject',
        'surat_tugas_sent_at',
        'surat_tugas_nomor',
    ];

    protected $casts = [
        'surat_tugas_sent_at' => 'datetime',
    ];

    // Relasi ke mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa','id_mahasiswa');
    }

    // Relasi ke dosen (sebagai dospem)
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function bimbinganPkl()
    {
        return $this->hasMany(\App\Models\BimbinganPkl::class, 'id_pengajuanpkl');
    }


}
