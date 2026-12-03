<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $primaryKey = 'id_mahasiswa'; // karena bukan id default

    public $timestamps = false;

    protected $fillable = [
        'nama_mahasiswa',
        'id_prodi',
        'jenis_kelamin',
        'agama',
        'rt',
        'rw',
        'dusun',
        'kelurahan',
        'kode_pos',
        'alamat_lengkap',
        'nisn',
        'asal_slta',
        'jurusan_slta',
        'alamat_slta',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'nim',
        'tahun_masuk',
        'no_telepon',
        'kelas',
        'nama_ayah',
        'tanggal_lahir_ayah',
        'nik_ayah',
        'pekerjaan_ayah',
        'id_jenjang_pendidikan_ayah',
        'nama_ibu_kandung',
        'tanggal_lahir_ibu',
        'nik_ibu',
        'pekerjaan_ibu',
        'id_jenjang_pendidikan_ibu',
    ];


    protected static function booted()
    {
        static::observe(\App\Observers\MahasiswaObserver::class);
    }

    public function auth()
    {
        return $this->hasOne(Auth::class, 'id_mahasiswa');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_prodi','id_prodi');
    }

    public function berkas()
    {
        return $this->hasOne(BerkasMahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function pengajuanPkl()
    {
        return $this->hasMany(PengajuanPKL::class, 'id_mahasiswa', 'id_mahasiswa');
    }
    public function pengajuanTA()
    {
        return $this->hasMany(PengajuanTA::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function bimbinganPkl()
    {
        return $this->hasMany(BimbinganPkl::class, 'id_mahasiswa');
    }

    public function bimbinganTA()
    {
        return $this->hasMany(BimbinganTA::class, 'id_mahasiswa','id_mahasiswa');
    }

    public function riwayatpkl()
    {
        return $this->hasMany(RiwayatBimbinganPKL::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function riwayatTA()
    {
        return $this->hasMany(RiwayatBimbinganTA::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function riwayatpklDospem()
    {
        return $this->hasMany(RiwayatBimbinganPKL::class, 'id_mahasiswa', 'id_mahasiswa')
            ->where('id_dosen', auth()->user()->id_dosen);
    }

    public function riwayatTADospem()
    {
        return $this->hasMany(RiwayatBimbinganTA::class, 'id_mahasiswa', 'id_mahasiswa')
            ->where('id_dosen', auth()->user()->id_dosen);
    }

    public function distribusiPkl()
    {
        return $this->hasOne(DistribusiPKL::class, 'id_mahasiswa','id_mahasiswa');
    }

    public function sidang()
    {
        return $this->hasOne(Sidang::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function revisiTA()
    {
        return $this->hasMany(RevisiTA::class, 'id_mahasiswa');
    }

    public function aksesManual()
    {
        return $this->hasMany(AksesBimbinganManual::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function missingProfileFieldsForPklCard(): array
    {
        $fields = [
            'nama_mahasiswa' => 'Nama',
            'nim' => 'NIM',
            'id_prodi' => 'Program Studi',
            'jenis_kelamin' => 'Jenis Kelamin',
            'agama' => 'Agama',
            'email' => 'Email',
            'no_telepon' => 'No Telepon',
            'kelas' => 'Kelas',
            'nisn' => 'NISN',
            'asal_slta' => 'Asal SLTA',
            'jurusan_slta' => 'Jurusan SLTA',
            'alamat_slta' => 'Alamat SLTA',
            'nik' => 'NIK',
            'rt' => 'RT',
            'rw' => 'RW',
            'dusun' => 'Dusun',
            'kelurahan' => 'Kelurahan',
            'kode_pos' => 'Kode Pos',
            'alamat_lengkap' => 'Alamat Lengkap',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'nama_ayah' => 'Nama Ayah',
            'tanggal_lahir_ayah' => 'Tanggal Lahir Ayah',
            'nik_ayah' => 'NIK Ayah',
            'pekerjaan_ayah' => 'Pekerjaan Ayah',
            'nama_ibu_kandung' => 'Nama Ibu Kandung',
            'tanggal_lahir_ibu' => 'Tanggal Lahir Ibu',
            'nik_ibu' => 'NIK Ibu',
            'pekerjaan_ibu' => 'Pekerjaan Ibu',
        ];

        return array_values(array_filter(
            $fields,
            fn ($label, $field) => blank($this->getAttribute($field)),
            ARRAY_FILTER_USE_BOTH
        ));
    }

}
