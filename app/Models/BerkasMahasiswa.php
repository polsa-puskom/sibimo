<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class BerkasMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'berkas_mahasiswa';
    protected $primaryKey = 'id_berkas';

    protected $fillable = [
        'id_mahasiswa',
        'kk',
        'akte_kelahiran',
        'ijasah',
    ];

    // Relasi ke tabel mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }
}
