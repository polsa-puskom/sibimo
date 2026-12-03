<?php

namespace App\Http\Controllers\Dospem;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\BimbinganPkl;
use App\Models\PengajuanPKL;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\KontrolBimbingan;
use App\Services\WhatsappService;
use App\Models\RiwayatBimbinganPKL;
use App\Http\Controllers\Controller;
use App\Models\AksesBimbinganManual;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;


class MahasiswaBimbinganController extends Controller
{
    public function indexBimbingan(Request $request)
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;
        $search = $request->query('search');
        $tahunMasuk = $request->query('tahun_masuk');

        // Ambil tahun masuk terbaru dari KontrolBimbingan PKL
        $tahunTerbaru = KontrolBimbingan::where('jenis_bimbingan', 'pkl')
            ->max('tahun_masuk');

        // Query semua pengajuan PKL yang di-approve ke dosen ini
        $query = PengajuanPKL::with(['mahasiswa.riwayatpklDospem', 'mahasiswa.bimbinganPkl'])
            ->where('id_dosen', $dosen->id_dosen)
            ->where('status', 'approved')
            ->when($tahunMasuk, function ($q) use ($tahunMasuk) {
                $q->whereHas('mahasiswa', function ($q2) use ($tahunMasuk) {
                    $q2->where('tahun_masuk', $tahunMasuk);
                });
            });

        // Filter pencarian
        if ($search) {
            $query->whereHas('mahasiswa', function ($q) use ($search) {
                $q->where('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Ambil semua hasil
        $results = $query->get();

        // Hitung hanya bimbingan yang telah direspons untuk dosen dan pengajuan ini.
        $results->each(function ($item) use ($dosen) {
            $bimbinganPkl = $item->mahasiswa->bimbinganPkl
                ->where('id_dosen', $dosen->id_dosen)
                ->where('id_pengajuanpkl', $item->id_pengajuanpkl)
                ->sortBy('id_bimbinganpkl');
            $riwayat = $bimbinganPkl->whereIn('status', ['acc', 'revisi']);
            $bimbinganTerakhir = $riwayat->sortByDesc('id_bimbinganpkl')->first();
            $sudahSelesai = $bimbinganPkl->contains(
                fn ($bimbingan) => (bool) $bimbingan->is_selesai_dospem
            );

            $item->jumlah_bimbingan = $riwayat->count();
            $item->riwayat = $riwayat->values();
            $item->is_selesai_dospem = $sudahSelesai;
            $item->status_bimbingan_terakhir = $bimbinganTerakhir?->status;
            $item->aktif = $sudahSelesai || $bimbinganTerakhir?->status !== 'acc'
                ? null
                : $bimbinganTerakhir;
        });

        // Sorting (tetap seperti sebelumnya)
        $sorted = $results->sortByDesc(function ($item) {
            $sudahSelesai = $item->is_selesai_dospem ? 0 : 1;
            $cukup = $item->jumlah_bimbingan >= 8 ? 2 : 1;
            return $cukup * 10 + $sudahSelesai;
        });

        // Manual pagination
        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $paged = new LengthAwarePaginator(
            $sorted->slice(($page - 1) * $perPage, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('content.dospem.mahasiswabim.index', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'dosen' => $dosen,
            'bimbingan' => $paged,
            'search' => $search,
            'tahunMasuk' => $tahunMasuk,
            'tahunTerbaru' => $tahunTerbaru
        ]);
    }

    public function selesaikanBimbingan($id)
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;
        if (!$dosen) {
            abort(403, 'Data dosen tidak ditemukan.');
        }

        $bimbingan = BimbinganPkl::with('mahasiswa')
            ->where('id_dosen', $dosen->id_dosen)
            ->whereHas('pengajuan', function ($query) use ($dosen) {
                $query->where('id_dosen', $dosen->id_dosen)
                    ->where('status', 'approved');
            })
            ->findOrFail($id);

        if ($bimbingan->status !== 'acc') {
            return back()->with('error', 'Bimbingan terakhir harus mendapat ACC sebelum dapat diselesaikan.');
        }

        $pengajuanBimbingan = BimbinganPkl::where('id_pengajuanpkl', $bimbingan->id_pengajuanpkl)
            ->where('id_mahasiswa', $bimbingan->id_mahasiswa)
            ->where('id_dosen', $dosen->id_dosen);

        $bimbinganTerakhir = (clone $pengajuanBimbingan)
            ->whereIn('status', ['acc', 'revisi'])
            ->latest('id_bimbinganpkl')
            ->first();

        if (!$bimbinganTerakhir || $bimbinganTerakhir->id_bimbinganpkl != $bimbingan->id_bimbinganpkl) {
            return back()->with('error', 'Selesaikan bimbingan terakhir yang telah direspons.');
        }

        if ((clone $pengajuanBimbingan)->where('is_selesai_dospem', true)->exists()) {
            return back()->with('error', 'Bimbingan PKL untuk pengajuan ini sudah diselesaikan.');
        }

        $jumlahBimbingan = (clone $pengajuanBimbingan)
            ->whereIn('status', ['acc', 'revisi'])
            ->count();

        if ($jumlahBimbingan < 8) {
            return back()->with(
                'error',
                "Bimbingan belum dapat diselesaikan. Baru {$jumlahBimbingan} dari minimal 8 bimbingan yang sudah direspons."
            );
        }

        $bimbingan->update([
            'is_selesai_dospem' => true,
            'waktu_selesai_dospem' => now(),
        ]);

        // Kirim notifikasi WhatsApp ke mahasiswa
        $mahasiswa = $bimbingan->mahasiswa;

        if ($mahasiswa && $mahasiswa->no_telepon) {
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
            $pesan = "🎯 *Bimbingan PKL Selesai*\n\n" .
                "Hai *{$nama_mahasiswa}*,\n" .
                "Bimbingan PKL kamu telah *diselesaikan* oleh Dosen Pembimbing.\n\n" .
                "Cek sistem untuk melanjutkan ke tahap berikutnya.";

            WhatsappService::kirim($mahasiswa->no_telepon, $pesan);
        }
        return redirect()->back()->with('success', 'Bimbingan telah diselesaikan.');
    }


}
