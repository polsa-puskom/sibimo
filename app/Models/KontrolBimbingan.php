<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontrolBimbingan extends Model
{
    protected $table = 'kontrol_bimbingan';
    protected $primaryKey = 'id_kontrol_bimbingan';

    protected $fillable = [
        'id_prodi',
        'jenis_bimbingan',
        'status_akses',
        'tahun_masuk',
        'tanggal_mulai',
        'tanggal_selesai',
    ];


    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_prodi', 'id_prodi');
    }
}
