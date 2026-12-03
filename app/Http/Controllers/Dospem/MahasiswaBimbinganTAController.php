<?php

namespace App\Http\Controllers\Dospem;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\BimbinganTA;
use App\Models\PengajuanTA;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\KontrolBimbingan;
use App\Services\WhatsappService;
use App\Models\RiwayatBimbinganTA;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AksesBimbinganManual;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class MahasiswaBimbinganTAController extends Controller
{
    public function indexBimbingan(Request $request)
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;
        $search = $request->query('search');
        $tahunMasuk = $request->query('tahun_masuk');
        $now = Carbon::now();

        // Ambil semua ID mahasiswa yang memiliki akses bimbingan TA secara khusus
        $aksesKhusus = AksesBimbinganManual::where('jenis_bimbingan', 'ta')
            ->pluck('id_mahasiswa')
            ->toArray();

        // Ambil semua kontrol bimbingan TA
        $kontrolTA = KontrolBimbingan::where('jenis_bimbingan', 'ta')->get();

        // Jika tahun masuk tidak dipilih user, pakai tahun terbaru
        if (!$tahunMasuk) {
            $tahunMasuk = $kontrolTA->max('tahun_masuk');
        }

        // Query awal: ambil pengajuan TA disetujui untuk dosen ini
        $query = PengajuanTA::with(['mahasiswa.riwayatTADospem', 'mahasiswa.bimbinganTA'])
            ->where('id_dosen', $dosen->id_dosen)
            ->where('status', 'approved');

        // Filter akses global & khusus
        $query->where(function ($q) use ($aksesKhusus, $kontrolTA, $tahunMasuk) {
            $q->whereIn('id_mahasiswa', $aksesKhusus)
                ->orWhereHas('mahasiswa', function ($sub) use ($kontrolTA, $tahunMasuk) {
                    $sub->whereIn('id_prodi', $kontrolTA->pluck('id_prodi'))
                        ->where('tahun_masuk', $tahunMasuk);
                });
        });

        // Filter pencarian
        if ($search) {
            $query->whereHas('mahasiswa', function ($q) use ($search) {
                $q->where('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Ambil hasil
        $results = $query->get();

        // Tambah properti jumlah bimbingan & status selesai
        $results->each(function ($item) use ($dosen) {
            $riwayat = RiwayatBimbinganTA::where('id_mahasiswa', $item->id_mahasiswa)
                ->where('id_dosen', $dosen->id_dosen)
                ->orderBy('tanggal_bimbingan')
                ->get();

            $item->jumlah_bimbingan = $riwayat->count();
            $item->riwayat = $riwayat;
            $item->is_selesai_dospem = optional($item->mahasiswa->bimbinganTA)
                ->firstWhere('is_selesai_dospem', true);
            $item->aktif = optional($item->mahasiswa->bimbinganTA)
                ->firstWhere('is_selesai_dospem', false);
        });

        // Sorting: >= 8 dan belum selesai → <8 → sudah selesai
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

        return view('content.dospem.mahasiswabimTA.index', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'dosen' => $dosen,
            'bimbingan' => $paged,
            'search' => $search,
            'tahunMasuk' => $request->query('tahun_masuk') // biar input bisa kosong tapi logika tetap jalan
        ]);
    }

    public function selesaikanBimbingan($id)
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;
        $bimbinganTA = BimbinganTA::with('mahasiswa.riwayatTA')->findOrFail($id);

        $jumlahBimbingan = $bimbinganTA->mahasiswa->riwayatTA->count();

        if ($jumlahBimbingan < 8) {
            return back()->with('error', 'Mahasiswa belum mencapai minimal 8 bimbingan');
        }

        $bimbinganTA->update([
            'is_selesai_dospem' => true,
            'waktu_selesai_dospem' => now(),
        ]);
        // Kirim notifikasi WhatsApp ke mahasiswa
        $mahasiswa = $bimbinganTA->mahasiswa;

        if ($mahasiswa && $mahasiswa->no_telepon) {
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
            $nama_dosen = $dosen->nama;
            $status = $bimbinganTA->status;

            if ($bimbinganTA->is_selesai_dospem === true) {
                $pesan = "🎯 *Bimbingan TA Selesai*\n\n" .
                    "Hai *{$nama_mahasiswa}*,\n" .
                    "Bimbingan TA kamu telah *diselesaikan* oleh Dosen Pembimbing.\n\n" .
                    "Cek sistem untuk melanjutkan ke tahap berikutnya.";
            }

            WhatsappService::kirim($mahasiswa->no_telepon, $pesan);
        }

        $akademikList = DB::table('pegawai')
            ->join('auth', 'auth.id_pegawai', '=', 'pegawai.id_pegawai')
            ->where('auth.role', 'akademik')
            ->select('pegawai.nama_pegawai', 'pegawai.no_telepon')
            ->get();

        foreach ($akademikList as $akademik) {
            if ($akademik->no_telepon) {
                $nama_akademik = $akademik->nama_pegawai;
                $pesanAkademik = "📢 *Notifikasi Akademik*\n\n" .
                    "Yth. {$nama_akademik},\n" .
                    "Mahasiswa *{$mahasiswa->nama_mahasiswa}* telah menyelesaikan bimbingan TA bersama *{$dosen->nama}*.\n\n" .
                    "Silakan jadwalkan sidang TA melalui sistem.";
                WhatsappService::kirim($akademik->no_telepon, $pesanAkademik);
            }
        }
        return redirect()->back()->with('success', 'Bimbingan telah diselesaikan.');
    }
}
