<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianSidang extends Model
{
    use HasFactory;

    protected $table = 'penilaian_sidang';

    protected $primaryKey = 'id_penilaian';

    protected $fillable = [
        'id_sidang',
        'id_dosen',
        'peran',
        'status',
        'revisi',
        'revisi_judul',
        'judul_baru',
        'rekomendasi_ujian_ulang',
        'keputusan_ujian_ulang',

        // Kriteria dosen penguji & ketua
        'sistematika',
        'penguasaan',
        'kelayakan',
        'tingkat_kesulitan',
        'penyajian',

        // Kriteria dosen pembimbing
        'kedisiplinan',
        'etika',
        'keuletan',
        'penguasaan_materi',

        // Nilai akhir
        'nilai_akhir',
        'nilai_huruf',
        'keterangan',

        //catatan ketua dan penguji
        'catatan_ketua',
        'catatan_penguji',
        'catatan_pembimbing',
        'batas_revisi',
    ];

    protected $casts = [
        'revisi' => 'boolean',
        'revisi_judul' => 'boolean',
        'rekomendasi_ujian_ulang' => 'boolean',
        'keputusan_ujian_ulang' => 'boolean',
        'nilai_akhir' => 'float',
        'batas_revisi' => 'datetime',
    ];

    // 🔗 Relasi ke tabel sidang
    public function sidang()
    {
        return $this->belongsTo(Sidang::class, 'id_sidang');
    }

    // 🔗 Relasi ke dosen penilai
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    // 🔗 (Opsional) Relasi ke mahasiswa via sidang
    public function mahasiswa()
    {
        return $this->sidang->mahasiswa(); // akses tidak langsung
    }
}
