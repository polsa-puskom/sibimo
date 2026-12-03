<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosenRole extends Model
{
    use HasFactory;

    protected $table = 'dosen_role';

    protected $primarykey = 'id_dosenrole';

    public $timestamps = false;

    protected $fillable = ['id_dosen', 'role'];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }
}
