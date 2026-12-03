<?php

namespace App\Http\Controllers\Perpustakaan;

use App\Http\Controllers\Controller;
use App\Models\DistribusiPKL;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistribusiPKLController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        // Relasi: mahasiswa + prodi
        $query = DistribusiPKL::with(['mahasiswa.prodi']);

        // 🔍 Search by NIM or Name
        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('mahasiswa', function ($subQuery) use ($q) {
                $subQuery->where('nim', 'like', "%$q%")
                    ->orWhere('nama_mahasiswa', 'like', "%$q%");
            });
        }

        // 🎓 Filter by Prodi
        if ($request->filled('prodi')) {
            $query->whereHas('mahasiswa', function ($subQuery) use ($request) {
                $subQuery->where('id_prodi', $request->prodi);
            });
        }

        // 📆 Filter by Tahun Masuk
        if ($request->filled('tahun_masuk')) {
            $query->whereHas('mahasiswa', function ($subQuery) use ($request) {
                $subQuery->where('tahun_masuk', $request->tahun_masuk);
            });
        }

        // 🔃 Sort by NIM (via mahasiswa)
        $order = in_array($request->order, ['asc', 'desc']) ? $request->order : 'asc';
        $query->join('mahasiswa', 'distribusi_pkl.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->select('distribusi_pkl.*')
            ->orderBy('mahasiswa.nim', $order);

        // 📦 Paginate
        $data = $query->paginate(25)->withQueryString();
        $prodiList = Prodi::all();

        return view('content.perpustakaan.distribusipkl.index', compact('data', 'prodiList'), [
            'role' => 'perpustakaan',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
        ]);
    }
}
