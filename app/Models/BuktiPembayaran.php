<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiPembayaran extends Model
{
    protected $table = 'bukti_pembayaran';

    protected $primaryKey = 'id_bukti_pembayaran';

    protected $fillable = [
        'id_mahasiswa',
        'jenis',
        'file_path',
    ];
}
