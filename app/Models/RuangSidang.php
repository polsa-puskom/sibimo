<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuangSidang extends Model
{
    use HasFactory;

    protected $table = 'ruang_sidang';
    protected $primaryKey = 'id_ruang_sidang';

    protected $fillable = [
        'nama_ruang',
    ];

    // Relasi ke sidang
    public function sidang()
    {
        return $this->hasMany(Sidang::class, 'id_ruang_sidang');
    }
}
