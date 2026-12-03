<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PengajuanPKL;
use App\Models\RiwayatBimbinganPKL;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanPKLController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        if (!$pegawai) {
            abort(403, 'Pegawai tidak ditemukan');
        }

        $filterDosen = $request->query('filter_dosen');
        $search = $request->query('search');

        // Get all mahasiswa with pengajuanPkl approved
        $query = Mahasiswa::with(['pengajuanPkl' => function ($q) {
            $q->where('status', 'approved');
        }, 'pengajuanPkl.dosen']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $mahasiswa = $query->paginate(20)->withQueryString();

        // Filter by dosen if specified
        if ($filterDosen) {
            $mahasiswa = $mahasiswa->filter(function ($item) use ($filterDosen) {
                return $item->pengajuanPkl->where('id_dosen', $filterDosen)->count() > 0;
            });
        }

        $dosenSemua = Dosen::all();

        // Get summary by dosen
        $queryAllPKL = Mahasiswa::with(['pengajuanPkl' => function ($q) {
            $q->where('status', 'approved');
        }, 'pengajuanPkl.dosen']);
        
        $allMahasiswa = $queryAllPKL->get();
        $summary = [];
        
        foreach ($allMahasiswa as $mhs) {
            foreach ($mhs->pengajuanPkl as $pkl) {
                $dosenId = $pkl->id_dosen;
                if (!isset($summary[$dosenId])) {
                    $summary[$dosenId] = [
                        'dosen' => $pkl->dosen,
                        'count' => 0
                    ];
                }
                $summary[$dosenId]['count']++;
            }
        }
        
        // Sort by dosen name
        uasort($summary, function ($a, $b) {
            return strcmp($a['dosen']->nama, $b['dosen']->nama);
        });

        return view('content.akademik.laporan-pkl.index', compact('mahasiswa', 'dosenSemua', 'filterDosen', 'search', 'summary'), [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai
        ]);
    }

    public function cetakKartu($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $pengajuan = PengajuanPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest()
            ->first();

        if (!$pengajuan) {
            return back()->with('error', 'Data pengajuan PKL yang disetujui tidak ditemukan.');
        }

        $missingProfileFields = $mahasiswa->missingProfileFieldsForPklCard();
        if ($missingProfileFields) {
            return back()->with(
                'error',
                'Kartu bimbingan PKL belum dapat diunduh. Lengkapi profil mahasiswa terlebih dahulu: ' .
                    implode(', ', $missingProfileFields) . '.'
            );
        }

        $bimbingan = $mahasiswa->bimbinganPkl()->orderBy('tanggal_bimbingan')->get();
        $fullbab = $mahasiswa->bimbinganPkl()
            ->whereNotNull('file_fb')
            ->where('status_fb', 'setujui')
            ->latest()
            ->first();

        $riwayat = RiwayatBimbinganPKL::with('dosen')
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->orderBy('tanggal_bimbingan', 'asc')
            ->get();

        $dospem = $pengajuan->dosen ?? null;
        $kaprodi = optional($mahasiswa->prodi->kaprodi)->dosen;

        $data = [
            'mahasiswa' => $mahasiswa,
            'bimbingan' => $bimbingan,
            'fullbab' => $fullbab,
            'dospem' => $dospem,
            'kaprodi' => $kaprodi,
            'pengajuan' => $pengajuan,
            'riwayat' => $riwayat,
        ];

        $pdf = Pdf::loadView('content.mahasiswa.bimbinganpkl.cetak', $data)
            ->setPaper('f4', 'portrait');

        return $pdf->download($mahasiswa->nama_mahasiswa . ' - kartu-bimbingan-pkl.pdf');
    }
}
