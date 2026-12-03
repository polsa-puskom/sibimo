<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Auth extends Authenticatable
{
    protected $table = 'auth';

    protected $primaryKey = 'id_auth';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'id_mahasiswa',
        'id_dosen',
        'id_pegawai',
        'password',
        'role',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }
}
