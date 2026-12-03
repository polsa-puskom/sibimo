<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Sidang extends Model
{
    use HasFactory;

    protected $table = 'sidang';
    protected $primaryKey = 'id_sidang';

    protected $fillable = [
        'id_mahasiswa',
        'id_dosen_pembimbing',
        'id_dosen_ketua',
        'id_dosen_penguji',
        'tanggal_sidang',
        'id_ruang_sidang',
        'id_waktu_sidang',
        'status',
    ];

    // Relasi ke Mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }

    // Relasi ke dosen pembimbing
    public function pembimbing()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen_pembimbing');
    }

    // Relasi ke dosen ketua
    public function ketua()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen_ketua');
    }

    // Relasi ke dosen penguji
    public function penguji()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen_penguji');
    }

    // 🔗 Relasi ke ruang sidang
    public function ruang()
    {
        return $this->belongsTo(RuangSidang::class, 'id_ruang_sidang');
    }

    // 🔗 Relasi ke slot waktu sidang
    public function slotWaktu()
    {
        return $this->belongsTo(SlotWaktuSidang::class, 'id_waktu_sidang');
    }

    // 📅 Format tanggal
    public function getFormattedTanggalAttribute()
    {
        Carbon::setLocale('id');
        return Carbon::parse($this->tanggal_sidang)->translatedFormat('l, d F Y');
    }

    // 📌 Format jam sidang berdasarkan slot waktu
    public function getFormattedJamAttribute()
    {
        return $this->slotWaktu ? $this->slotWaktu->formatted_waktu : '-';
    }


    public function penilaianSidang()
    {
        return $this->hasMany(PenilaianSidang::class, 'id_sidang');
    }

    public function penilaianLulus()
    {
        return $this->hasOne(PenilaianSidang::class, 'id_sidang')
            ->where('keterangan', 'lulus')
            ->where('peran', 'ketua');
    }

    public function revisiTA()
    {
        return $this->hasMany(RevisiTA::class, 'id_sidang');
    }

}
