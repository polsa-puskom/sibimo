<?php

namespace App\Http\Controllers\Akademik;

use App\Models\Prodi;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use App\Models\BerkasMahasiswa;
use App\Models\KontrolBimbingan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BerkasMahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        $query = Mahasiswa::with(['berkas', 'prodi']);
        $prodi = Prodi::all();

        // 🔍 Ambil tahun masuk terbaru dari KontrolBimbingan
        $tahunMasukTerbaru = KontrolBimbingan::max('tahun_masuk');

        // Tentukan tahun masuk yang dipakai: input user atau default terbaru
        $tahunMasuk = $request->filled('tahun_masuk')
            ? $request->tahun_masuk
            : $tahunMasukTerbaru;

        // Filter Tahun Masuk (pakai default kalau kosong)
        if ($tahunMasuk) {
            $query->where('tahun_masuk', $tahunMasuk);
        }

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

        // 🔃 Sort by NIM
        $order = in_array($request->order, ['asc', 'desc']) ? $request->order : 'asc';
        $query->orderBy('nim', $order);

        // 📦 Paginate
        $mahasiswa = $query->paginate(25)->withQueryString();

        return view('content.akademik.berkasmhs.index', [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
            'mahasiswa' => $mahasiswa,
            'prodi' => $prodi,
            'search' => $request->q,
            'selectedProdi' => $request->prodi,
            'tahun_masuk' => $tahunMasuk,
            'order' => $request->order
        ]);
    }


}
