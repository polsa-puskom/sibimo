<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';

    protected $primaryKey = 'id_pegawai'; // karena bukan id default

    public $timestamps = false;

    protected $fillable = [
        'nip',
        'nama_pegawai',
        'jenis_kelamin',
        'email',
        'no_telepon',
        'alamat',
    ];

    public function auth()
    {
        return $this->hasOne(Auth::class, 'id_pegawai');
    }
}
