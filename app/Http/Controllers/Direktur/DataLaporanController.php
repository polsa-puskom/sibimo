<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PengajuanPKL;
use App\Models\PengajuanTA;
use App\Models\Prodi;
use App\Models\PenilaianSidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DataLaporanController extends Controller
{
    public function index(Request $request)
    {

        $auth = Auth::user();
        $dosen = $auth->dosen;
        $query = Mahasiswa::query()
            ->leftJoin('pengajuan_pkl', 'mahasiswa.id_mahasiswa', '=', 'pengajuan_pkl.id_mahasiswa')
            ->leftJoin('pengajuan_ta', 'mahasiswa.id_mahasiswa', '=', 'pengajuan_ta.id_mahasiswa')
            ->leftJoin('sidang', 'mahasiswa.id_mahasiswa', '=', 'sidang.id_mahasiswa')
            ->leftJoin('penilaian_sidang', function ($join) {
                $join->on('sidang.id_sidang', '=', 'penilaian_sidang.id_sidang')
                    ->where('penilaian_sidang.peran', '=', 'ketua');
            })

            ->select(
                'mahasiswa.nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.kelas',
                'mahasiswa.tahun_masuk',
                'mahasiswa.id_prodi',
                'pengajuan_pkl.judul_laporan as judul_pkl',
                'pengajuan_ta.judul_laporan as judul_ta',
                'penilaian_sidang.nilai_akhir'
            );

        // 🔍 Search by NIM or Name
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('nim', 'like', "%$q%")
                    ->orWhere('nama_mahasiswa', 'like', "%$q%");
            });
        }

        // 🎓 Filter by Prodi
        if ($request->filled('prodi')) {
            $query->where('id_prodi', $request->prodi);
        }

        // 📆 Filter by Tahun Masuk
        if ($request->filled('tahun_masuk')) {
            $query->where('tahun_masuk', $request->tahun_masuk);
        }

        // 🔃 Sort by NIM order ASC/DESC
        $order = in_array($request->order, ['asc', 'desc']) ? $request->order : 'asc';
        $query->orderBy('nim', $order);

        // Paginate (10 per page)
        $data = $query->paginate(25);
        $listProdi = Prodi::all();

        return view('content.direktur.laporanmahasiswa.index', compact('data', 'listProdi'), [
            'role' => 'direktur',
            'name' => $dosen->nama,
            'direkturLogin' => $dosen,
        ]);
    }

}
