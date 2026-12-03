<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\BimbinganPkl;
use App\Models\BimbinganTA;
use App\Models\KontrolBimbingan;
use App\Models\AksesBimbinganManual;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;

        if (!$dosen) {
            abort(404, 'Dosen tidak ditemukan');
        }

        // =============================
        // 🔍 Ambil akses global aktif
        // =============================
        $kontrolGlobal = KontrolBimbingan::where('status_akses', 1)->get();

        $globalProdi = $kontrolGlobal->pluck('id_prodi')->toArray();
        $globalTahun = $kontrolGlobal->pluck('tahun_masuk')->toArray();

        // =============================
        // 🔍 Ambil akses manual (khusus)
        // =============================
        $aksesManualIds = AksesBimbinganManual::pluck('id_mahasiswa')->toArray();

        // =============================
        // 👨‍🎓 Ambil mahasiswa aktif berdasarkan kontrol global atau akses manual
        // =============================
        $mahasiswaAktif = Mahasiswa::where(function ($query) use ($globalProdi, $globalTahun, $aksesManualIds) {
            $query->whereIn('id_mahasiswa', $aksesManualIds)
                ->orWhere(function ($subQuery) use ($globalProdi, $globalTahun) {
                    $subQuery->whereIn('id_prodi', $globalProdi)
                        ->whereIn('tahun_masuk', $globalTahun);
                });
        })->get();

        $jumlahMahasiswaAktif = $mahasiswaAktif->count();

        // =============================
        // 📚 Laporan PKL dan TA Selesai
        // =============================
        $jumlahLaporanPKL = BimbinganPkl::where('is_selesai_dospem', 1)->count();
        $jumlahLaporanTA = BimbinganTA::where('is_selesai_dospem', 1)->count();

        return view('content.direktur.dashboard', [
            'role' => 'direktur',
            'name' => $dosen->nama,
            'direkturLogin' => $dosen,

            // 🔢 Data untuk ditampilkan
            'jumlahMahasiswaAktif' => $jumlahMahasiswaAktif,
            'jumlahLaporanPKL' => $jumlahLaporanPKL,
            'jumlahLaporanTA' => $jumlahLaporanTA,
        ]);
    }
}
