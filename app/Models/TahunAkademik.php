<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TahunAkademik extends Model
{
    protected $table = 'tahun_akademik';

    protected $primaryKey = 'id_tahun_akademik';

    protected $fillable = [
        'id_feeder',
        'nama_tahun_ajaran',
        'feeder_aktif',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'feeder_aktif' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }
}
