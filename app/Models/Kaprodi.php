<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kaprodi extends Model
{
    use HasFactory;

    protected $table = 'kaprodi';
    protected $primaryKey = 'id_kaprodi';
    protected $fillable = ['id_dosen', 'id_prodi'];

    public function dosen() {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function prodi() {
        return $this->belongsTo(Prodi::class, 'id_prodi');
    }

    public function bimbinganPkl()
    {
        return $this->hasMany(BimbinganPkl::class, 'id_kaprodi');
    }
}
