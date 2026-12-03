<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sidang;
use App\Models\PenilaianSidang;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Prodi;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class RekapUjianController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        $search = $request->q;
        $prodiFilter = $request->prodi;
        $tahunMasuk = $request->tahun_masuk;
        $order = in_array($request->order, ['asc', 'desc']) ? $request->order : 'asc';

        // Base query
        $query = PenilaianSidang::with(['sidang.mahasiswa.prodi', 'sidang.ketua', 'sidang.penguji'])
            ->where('peran', 'ketua')
            ->whereHas('sidang.mahasiswa', function ($q) use ($search, $prodiFilter, $tahunMasuk) {
                if ($search) {
                    $q->where(function ($q2) use ($search) {
                        $q2->where('nama_mahasiswa', 'like', '%' . $search . '%')
                            ->orWhere('nim', 'like', '%' . $search . '%');
                    });
                }

                if ($prodiFilter) {
                    $q->where('id_prodi', $prodiFilter);
                }

                if ($tahunMasuk) {
                    $q->where('tahun_masuk', $tahunMasuk);
                }
            });

        // Paginate first (tanpa sorting nim karena itu nested)
        $rawPenilaian = $query->paginate(25)->withQueryString();

        // Manual sort by mahasiswa.nim
        $sorted = $rawPenilaian->getCollection()
            ->sortBy(function ($item) {
                return $item->sidang->mahasiswa->nim ?? '';
            }, SORT_REGULAR, $order == 'desc')
            ->values();

        // Bungkus ulang sebagai paginator
        $penilaian = new LengthAwarePaginator(
            $sorted,
            $rawPenilaian->total(),
            $rawPenilaian->perPage(),
            $rawPenilaian->currentPage(),
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $prodiList = Prodi::all();

        return view('content.akademik.hasilujian.index', [
            'penilaianList' => $penilaian,
            'prodiList' => $prodiList,
            'search' => $search,
            'selectedProdi' => $prodiFilter,
            'tahun_masuk' => $tahunMasuk,
            'order' => $order,
            'pegawaiLogin' => $pegawai,
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
        ]);
    }

    public function downloadBeritaAcara($id)
    {
        $sidang = Sidang::with([
            'mahasiswa.prodi',
            'mahasiswa.pengajuanTA',
            'ruang',
            'slotWaktu',
            'penilaianSidang.dosen',
        ])->findOrFail($id);

        // Filter hanya 3 peran yang diperlukan
        $penilaians = $sidang->penilaianSidang->filter(function ($item) {
            return in_array($item->peran, ['ketua', 'penguji', 'pembimbing']);
        });

        // Perhitungan total bobot nilai akan dilakukan di view atau bisa di sini juga
        $pdf = PDF::loadView('content.akademik.hasilujian.berita_acara_download', compact('sidang', 'penilaians'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('berita-acara-' . $sidang->mahasiswa->nim . '.pdf');
    }

    public function downloadLaporanNilaiKetua($id)
    {
        return $this->generateLaporanPeran($id, 'ketua');
    }

    public function downloadLaporanNilaiPenguji($id)
    {
        return $this->generateLaporanPeran($id, 'penguji');
    }

    public function downloadLaporanNilaiPembimbing($id)
    {
        return $this->generateLaporanPeran($id, 'pembimbing');
    }

    private function generateLaporanPeran($id, $peran)
    {
        $sidang = Sidang::with('mahasiswa.prodi')->findOrFail($id);

        $penilaians = PenilaianSidang::with('dosen')
            ->where('id_sidang', $id)
            ->where('peran', $peran)
            ->first();

        $data = [
            'sidang' => $sidang,
            'penilaians' => $penilaians,
            'peran' => $peran
        ];

        $pdf = Pdf::loadView('content.akademik.hasilujian.laporan-nilai-' . $peran, $data);
        return $pdf->stream("laporan-nilai-$peran-" . $sidang->mahasiswa->nim . ".pdf");
    }
}
