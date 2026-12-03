<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WisudawanQuery
{
    public function get(): Collection
    {
        $sidangTerbaru = DB::table('sidang as s')
            ->join('penilaian_sidang as ps', 'ps.id_sidang', '=', 's.id_sidang')
            ->where('s.status', 'selesai')
            ->where('ps.peran', 'ketua')
            ->where('ps.revisi', true)
            ->select('s.id_mahasiswa', DB::raw('MAX(s.id_sidang) as id_sidang'))
            ->groupBy('s.id_mahasiswa');

        $revisiTerbaru = DB::table('revisi_ta')
            ->select('id_sidang', 'id_mahasiswa', DB::raw('MAX(id_revisi_ta) as id_revisi_ta'))
            ->groupBy('id_sidang', 'id_mahasiswa');

        $pengajuanTATerbaru = DB::table('pengajuan_ta')
            ->where('status', 'approved')
            ->select('id_mahasiswa', DB::raw('MAX(id_pengajuanta) as id_pengajuanta'))
            ->groupBy('id_mahasiswa');

        return DB::table('mahasiswa as m')
            ->join('prodi as p', 'p.id_prodi', '=', 'm.id_prodi')
            ->joinSub($sidangTerbaru, 'sidang_terbaru', function ($join) {
                $join->on('sidang_terbaru.id_mahasiswa', '=', 'm.id_mahasiswa');
            })
            ->join('sidang as s', 's.id_sidang', '=', 'sidang_terbaru.id_sidang')
            ->joinSub($revisiTerbaru, 'revisi_terbaru', function ($join) {
                $join->on('revisi_terbaru.id_sidang', '=', 's.id_sidang')
                    ->on('revisi_terbaru.id_mahasiswa', '=', 's.id_mahasiswa');
            })
            ->join('revisi_ta as r', 'r.id_revisi_ta', '=', 'revisi_terbaru.id_revisi_ta')
            ->joinSub($pengajuanTATerbaru, 'pengajuan_ta_terbaru', function ($join) {
                $join->on('pengajuan_ta_terbaru.id_mahasiswa', '=', 'm.id_mahasiswa');
            })
            ->join('pengajuan_ta as ta', 'ta.id_pengajuanta', '=', 'pengajuan_ta_terbaru.id_pengajuanta')
            ->where('r.status_ketua', 'acc')
            ->where('r.status_penguji', 'acc')
            ->where('r.status_pembimbing', 'acc')
            ->select([
                'm.id_mahasiswa',
                'm.nim',
                'm.nama_mahasiswa',
                'p.nama_prodi',
                'ta.judul_laporan',
                's.id_sidang',
                's.tanggal_sidang',
                'r.id_revisi_ta',
                'r.file_lembar_pengesahan',
                'r.file_lembar_persetujuan',
            ])
            ->orderBy('p.nama_prodi')
            ->orderBy('m.nim')
            ->get();
    }
}
