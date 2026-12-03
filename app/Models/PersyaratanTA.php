<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersyaratanTA extends Model
{
    use HasFactory;

    protected $table = 'persyaratan_ta';

    protected $primaryKey = 'id_syarat_ta';

    protected $fillable = [
        'id_mahasiswa',
        'krs',
        'form_distribusi',
        'lembar_bimbingan_pkl',
        'lembar_persetujuan_pkl',
        'pengesahan_pkl',
    ];

    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }
}
