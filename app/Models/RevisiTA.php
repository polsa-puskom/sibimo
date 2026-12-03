<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevisiTA extends Model
{
    use HasFactory;

    protected $table = 'revisi_ta';

    protected $primaryKey = 'id_revisi_ta';
        
    protected $fillable = [
        'id_sidang',
        'id_mahasiswa',
        'file_revisi',
        'file_revisi_ketua',
        'file_revisi_penguji',
        'file_revisi_pembimbing',
        'status_ketua',
        'status_penguji',
        'status_pembimbing',
        'catatan_ketua',
        'catatan_penguji',
        'catatan_pembimbing',
        'file_lembar_pengesahan',
        'file_lembar_persetujuan',
    ];

    // Relasi ke mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }

    // Relasi ke sidang
    public function sidang()
    {
        return $this->belongsTo(Sidang::class, 'id_sidang');
    }

    // Jika ingin mengambil pembimbing, ketua, penguji dari penilaian_sidang
    public function penilaianSidang()
    {
        return $this->hasMany(PenilaianSidang::class, 'id_sidang', 'id_sidang');
    }

    // Ambil penilaian dengan peran tertentu
    public function penilaianKetua()
    {
        return $this->hasOne(PenilaianSidang::class, 'id_sidang', 'id_sidang')
                    ->where('peran', 'ketua');
    }

    public function penilaianPenguji()
    {
        return $this->hasOne(PenilaianSidang::class, 'id_sidang', 'id_sidang')
                    ->where('peran', 'penguji');
    }

    public function penilaianPembimbing()
    {
        return $this->hasOne(PenilaianSidang::class, 'id_sidang', 'id_sidang')
                    ->where('peran', 'pembimbing');
    }
}
