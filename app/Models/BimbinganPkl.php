<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BimbinganPkl extends Model
{
    use HasFactory;

    protected $table = 'bimbingan_pkl';
    protected $primaryKey = 'id_bimbinganpkl';

    protected $fillable = [
        'id_pengajuanpkl',
        'id_mahasiswa',
        'id_dosen',
        'id_kaprodi',
        'materi',
        'file',
        'catatan',
        'tanggal_bimbingan',
        'balasan',
        'file_balasan',
        'status',
        'file_fb',
        'note',
        'balasan_fb',
        'note_fb_balasan',
        'status_fb',
        'is_selesai_dospem',
        'waktu_selesai_dospem',
        'qr_dospem',
        'qr_kaprodi',
        'waktu_selesai_kaprodi',
    ];

    // Relasi ke mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }

    // Relasi ke dosen (karena dospem = dosen)
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function pengajuan()
    {
        return $this->belongsTo(PengajuanPKL::class, 'id_pengajuanpkl');
    }

    public function riwayatpkl()
    {
        return $this->hasMany(RiwayatBimbinganPKL::class, 'id_bimbinganpkl', 'id_bimbinganpkl');
    }

    public function kaprodi()
    {
        return $this->belongsTo(Kaprodi::class, 'id_kaprodi');
    }

    public function distribusiPKL()
    {
        return $this->hasOne(DistribusiPKL::class, 'id_bimbinganpkl', 'id_bimbinganpkl');
    }
}
