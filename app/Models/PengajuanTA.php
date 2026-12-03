<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanTA extends Model
{
    protected $table = 'pengajuan_ta';

    protected $primaryKey = 'id_pengajuanta';

    protected $fillable = [
        'id_mahasiswa',
        'id_dosen',
        'judul_laporan',
        'status',
        'alasan_reject',
        'surat_tugas_sent_at',
        'surat_tugas_nomor',
    ];

    protected $casts = [
        'surat_tugas_sent_at' => 'datetime',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa','id_mahasiswa');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function bimbinganTA()
    {
        return $this->hasMany(\App\Models\BimbinganTA::class, 'id_pengajuanta');
    }
}
