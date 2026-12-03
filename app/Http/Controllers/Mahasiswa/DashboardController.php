<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\BimbinganTA;
use App\Models\BimbinganPkl;
use App\Models\FilePublik;
use App\Models\RiwayatBimbinganPKL;
use App\Models\RiwayatBimbinganTA;

class DashboardController extends Controller
{
    public function index(): View
    {
        $auth = Auth::user(); // Ambil dari tabel auth
        $mahasiswa = $auth->mahasiswa; // Relasi ke mahasiswa

        // Cek apakah mahasiswa ditemukan
        if (!$mahasiswa) {
            abort(404, 'Mahasiswa tidak ditemukan');
        }

        // Ambil data bimbingan PKL & TA (data terakhir)
        $bimbinganPKL = BimbinganPkl::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->latest('tanggal_bimbingan')->first();
        $bimbinganTA = BimbinganTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->latest('tanggal_bimbingan')->first();

        // Jumlah riwayat
        $totalBimbinganPKL = RiwayatBimbinganPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->count();
        $totalBimbinganTA = RiwayatBimbinganTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->count();

        // Cek is_selesai_dospem
        $selesaiPKL = $bimbinganPKL?->is_selesai_dospem;
        $selesaiTA = $bimbinganTA?->is_selesai_dospem;

        // Hitung progress PKL
        $baseProgressPKL = min(8, $totalBimbinganPKL) / 8 * 80;
        $progressPKL = $selesaiPKL ? 100 : round($baseProgressPKL);

        // Hitung progress TA
        $baseProgressTA = min(8, $totalBimbinganTA) / 8 * 80;
        $progressTA = $selesaiTA ? 100 : round($baseProgressTA);

        // Ambil data sidang (relasi hasOne)
        $sidang = $mahasiswa->sidang;

        $informasi = FilePublik::where('type', 'informasi')->latest()->first();

        // Ambil satu data bimbinganTA terakhir yang sudah selesai dospem
        $bimbinganSelesai = $mahasiswa->bimbinganTA()
            ->where('is_selesai_dospem', true)
            ->latest()
            ->first();

        return view('content.mahasiswa.dashboard', [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
            'mahasiswa' => $mahasiswa,
            'informasi' => $informasi,
            'sidang' => $sidang,
            'bimbinganSelesai' => $bimbinganSelesai,
            'bimbinganPKL' => $bimbinganPKL,
            'bimbinganTA' => $bimbinganTA,
            'progressPKL' => $progressPKL,
            'progressTA' => $progressTA,
        ]);
    }

}
