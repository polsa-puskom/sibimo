<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SlotWaktuSidang extends Model
{
    use HasFactory;

    protected $table = 'slot_waktu_sidang';
    protected $primaryKey = 'id_waktu_sidang';

    protected $fillable = [
        'jam_mulai',
        'jam_selesai',
    ];

    // Relasi ke sidang
    public function sidang()
    {
        return $this->hasMany(Sidang::class, 'id_waktu_sidang');
    }

    // Format jam mulai - jam selesai
    public function getFormattedWaktuAttribute()
    {
        return Carbon::parse($this->jam_mulai)->format('H:i') . ' - ' .
            Carbon::parse($this->jam_selesai)->format('H:i');
    }
}
