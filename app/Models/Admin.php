<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admin';

    protected $primaryKey = 'id_admin'; // karena bukan id default

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'alamat',
        'no_hp',
    ];

    public function auth()
    {
        return $this->hasOne(Auth::class, 'id_admin');
    }
}
