<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PengajuanTA;
use App\Models\RiwayatBimbinganTA;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanTAController extends Controller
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

        // Get all mahasiswa with pengajuanTA approved
        $query = Mahasiswa::with(['pengajuanTA' => function ($q) {
            $q->where('status', 'approved');
        }, 'pengajuanTA.dosen']);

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
                return $item->pengajuanTA->where('id_dosen', $filterDosen)->count() > 0;
            });
        }

        $dosenSemua = Dosen::all();

        // Get summary by dosen
        $queryAllTA = Mahasiswa::with(['pengajuanTA' => function ($q) {
            $q->where('status', 'approved');
        }, 'pengajuanTA.dosen']);
        
        $allMahasiswa = $queryAllTA->get();
        $summary = [];
        
        foreach ($allMahasiswa as $mhs) {
            foreach ($mhs->pengajuanTA as $ta) {
                $dosenId = $ta->id_dosen;
                if (!isset($summary[$dosenId])) {
                    $summary[$dosenId] = [
                        'dosen' => $ta->dosen,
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

        return view('content.akademik.laporan-ta.index', compact('mahasiswa', 'dosenSemua', 'filterDosen', 'search', 'summary'), [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai
        ]);
    }

    public function cetakKartu($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $pengajuanTA = PengajuanTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest()
            ->first();

        if (!$pengajuanTA) {
            return back()->with('error', 'Data pengajuan TA yang disetujui tidak ditemukan.');
        }

        $riwayatTA = RiwayatBimbinganTA::with('dosen')
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->orderBy('tanggal_bimbingan', 'asc')
            ->orderBy('id_riwayat_bimbinganta')
            ->get();

        $dospem = $pengajuanTA->dosen ?? null;
        $kaprodi = optional($mahasiswa->prodi->kaprodi)->dosen;

        $data = [
            'mahasiswa' => $mahasiswa,
            'dospem' => $dospem,
            'kaprodi' => $kaprodi,
            'pengajuanTA' => $pengajuanTA,
            'riwayatTA' => $riwayatTA,
        ];

        $pdf = Pdf::loadView('content.mahasiswa.bimbinganta.cetak', $data)
            ->setPaper('f4', 'portrait');

        return $pdf->download($mahasiswa->nama_mahasiswa . ' - kartu-bimbingan-ta.pdf');
    }
}
