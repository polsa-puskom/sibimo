<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilePublik extends Model
{
    protected $table = 'akademik_files';
    protected $primaryKey = 'id_akademik_file';
    protected $fillable = [
        'type',
        'file_path'
    ];
}
