<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodi';
    protected $primaryKey = 'id_prodi';
    protected $fillable = ['nama_prodi','kd_prodi'];

    public $timestamps = true;

    public function kaprodi()
    {
        return $this->hasOne(Kaprodi::class, 'id_prodi', 'id_prodi');
    }
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'id_prodi', 'id_prodi');
    }

    public function kontrolBimbingan()
    {
        return $this->hasMany(KontrolBimbingan::class, 'id_prodi', 'id_prodi');
    }


}
