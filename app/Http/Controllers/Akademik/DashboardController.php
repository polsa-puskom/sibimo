<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\KontrolBimbingan;
use App\Models\AksesBimbinganManual;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Sidang;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index(): View
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        if (!$pegawai) {
            abort(404, 'Pegawai tidak ditemukan');
        }

        // Hitung jumlah mahasiswa aktif dari hasil final
        $jumlahMahasiswa = Mahasiswa::count();

        // Dosen: total semua
        $jumlahDosen = Dosen::count();

        // Jadwal sidang yang berstatus 'dijadwalkan'
        $jumlahSidangDijadwalkan = Sidang::where('status', 'dijadwalkan')->count();

        return view('content.akademik.dashboard', [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
            'jumlahMahasiswa' => $jumlahMahasiswa,
            'jumlahDosen' => $jumlahDosen,
            'jumlahSidangDijadwalkan' => $jumlahSidangDijadwalkan,
        ]);
    }

}
