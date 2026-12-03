<?php

namespace App\Http\Controllers\Dospem;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\PengajuanPKL;
use App\Models\PengajuanTA;
use App\Models\Sidang;
use App\Models\Mahasiswa;
use App\Models\KontrolBimbingan;
use App\Models\AksesBimbinganManual;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;

        if (!$dosen) {
            abort(404, 'Dosen tidak ditemukan');
        }

        $now = Carbon::now();

        // Ambil mahasiswa manual
        $mahasiswaManualPKL = AksesBimbinganManual::where('jenis_bimbingan', 'pkl')->pluck('id_mahasiswa')->toArray();
        $mahasiswaManualTA = AksesBimbinganManual::where('jenis_bimbingan', 'ta')->pluck('id_mahasiswa')->toArray();

        // Ambil tahun_masuk dari akses global aktif
        $tahunGlobalPKL = KontrolBimbingan::where('jenis_bimbingan', 'pkl')
            ->where('status_akses', true)
            ->whereDate('tanggal_mulai', '<=', $now)
            ->whereDate('tanggal_selesai', '>=', $now)
            ->pluck('tahun_masuk')->toArray();

        $tahunGlobalTA = KontrolBimbingan::where('jenis_bimbingan', 'ta')
            ->where('status_akses', true)
            ->whereDate('tanggal_mulai', '<=', $now)
            ->whereDate('tanggal_selesai', '>=', $now)
            ->pluck('tahun_masuk')->toArray();

        // Ambil jumlah mahasiswa PKL yang cocok dengan akses global atau manual
        $jumlahPKL = PengajuanPKL::where('id_dosen', $dosen->id_dosen)
            ->where('status', 'approved')
            ->where(function ($q) use ($mahasiswaManualPKL, $tahunGlobalPKL) {
                $q->whereIn('id_mahasiswa', $mahasiswaManualPKL)
                    ->orWhereHas('mahasiswa', function ($sub) use ($tahunGlobalPKL) {
                        $sub->whereIn('tahun_masuk', $tahunGlobalPKL);
                    });
            })
            ->count();

        $jumlahTA = PengajuanTA::where('id_dosen', $dosen->id_dosen)
            ->where('status', 'approved')
            ->where(function ($q) use ($mahasiswaManualTA, $tahunGlobalTA) {
                $q->whereIn('id_mahasiswa', $mahasiswaManualTA)
                    ->orWhereHas('mahasiswa', function ($sub) use ($tahunGlobalTA) {
                        $sub->whereIn('tahun_masuk', $tahunGlobalTA);
                    });
            })
            ->count();


        // Jadwal sidang terdekat yang dosennya sebagai pembimbing
        $jadwalSidang = Sidang::where(function ($query) use ($dosen) {
            $query->where('id_dosen_pembimbing', $dosen->id_dosen)
                ->orWhere('id_dosen_ketua', $dosen->id_dosen)
                ->orWhere('id_dosen_penguji', $dosen->id_dosen);
        })
            ->where('status', '!=', 'selesai') // 🛠️ Tambahkan baris ini
            ->whereDate('tanggal_sidang', '>=', now())
            ->orderBy('tanggal_sidang')
            ->first();


        $belumBimbinganPKL = PengajuanPKL::with('mahasiswa')
            ->where('id_dosen', $dosen->id_dosen)
            ->where('status', 'approved')
            ->where('akses_bimbingan', true)
            ->whereDoesntHave('bimbinganPkl')
            ->get();

        $belumBimbinganTA = PengajuanTA::with('mahasiswa')
            ->where('id_dosen', $dosen->id_dosen)
            ->where('status', 'approved')
            ->where('akses_bimbingan', true)
            ->whereDoesntHave('bimbinganTA')
            ->get();


        return view('content.dospem.dashboard', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'dosen' => $dosen, // Menambahkan data dosen ke view
            'jumlahPKL' => $jumlahPKL,
            'jumlahTA' => $jumlahTA,
            'jadwalSidang' => $jadwalSidang,
            'belumBimbinganPKL' => $belumBimbinganPKL,
            'belumBimbinganTA' => $belumBimbinganTA
        ]);
    }
}
