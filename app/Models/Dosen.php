<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosen';

    protected $primaryKey = 'id_dosen'; // karena bukan id default

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'nuptk',
        'pembimbing_akademik',
        'jenis_kelamin',
        'no_telepon',
        'agama',
        'tgl_lahir',
        'tempat_lahir',
        'email'
    ];

    public function auth()
    {
        return $this->hasOne(Auth::class, 'id_dosen','id_dosen');
    }

    public function roles()
    {
        return $this->hasMany(DosenRole::class, 'id_dosen','id_dosen');
    }

    public function kaprodi()
    {
        return $this->hasOne(Kaprodi::class, 'id_dosen','id_dosen');
    }

    public function pengajuanPkl()
    {
        return $this->hasMany(PengajuanPKL::class, 'id_dosen', 'id_dosen');
    }
    public function pengajuanTA()
    {
        return $this->hasMany(PengajuanTA::class, 'id_dosen', 'id_dosen');
    }
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_prodi', 'id_prodi');
    }

    public function mahasiswaBimbingan()
    {
        return $this->hasMany(PengajuanPKL::class, 'id_dosen', 'id_dosen')->where('status', 'approved');
    }
    public function mahasiswaBimbinganTA()
    {
        return $this->hasMany(PengajuanTA::class, 'id_dosen', 'id_dosen')->where('status', 'approved');
    }
    
    public function bimbinganPkl()
    {
        return $this->hasMany(BimbinganPkl::class, 'id_dosen');
    }
    public function bimbinganTA()
    {
        return $this->hasMany(BimbinganTA::class, 'id_dosen');
    }

    public function riwayatpkl()
    {
        return $this->hasMany(RiwayatBimbinganPKL::class, 'id_dosen', 'id_dosen');
    }

    public function riwayatTA()
    {
        return $this->hasMany(RiwayatBimbinganTA::class, 'id_dosen', 'id_dosen');
    }

    public function Pembimbing()
    {
        return $this->hasMany(Sidang::class, 'id_dosen_pembimbing');
    }

    public function Ketua()
    {
        return $this->hasMany(Sidang::class, 'id_dosen_ketua');
    }

    public function Penguji()
    {
        return $this->hasMany(Sidang::class, 'id_dosen_penguji');
    }

    public function penilaianSidang()
    {
        return $this->hasMany(PenilaianSidang::class, 'id_dosen');
    }

}
