<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AksesBimbinganManual extends Model
{
    use HasFactory;

    protected $table = 'kontrol_bimbingan_manual';

    protected $primaryKey ='id_akses_bimbingan_manual';
    protected $fillable = [
        'id_mahasiswa',
        'jenis_bimbingan',
    ];

    /**
     * Relasi ke model Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }
}
