<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkalaNilaiSidang extends Model
{
    protected $table = 'skala_nilai_sidang';

    protected $fillable = [
        'nilai_min',
        'nilai_huruf',
        'keterangan',
    ];

    protected $casts = [
        'nilai_min' => 'decimal:2',
    ];

    public static function untukNilai(float $nilai): ?self
    {
        return static::query()
            ->where('nilai_min', '<=', $nilai)
            ->orderByDesc('nilai_min')
            ->first();
    }
}
