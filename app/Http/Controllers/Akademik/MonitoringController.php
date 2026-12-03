<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\RiwayatBimbinganPKL;
use App\Models\RiwayatBimbinganTA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        if (!$pegawai) {
            abort(403, 'Pegawai tidak ditemukan');
        }

        $tipe = $request->query('tipe', 'all'); // all, pkl, atau ta
        $search = $request->query('search');

        $queryPKL = RiwayatBimbinganPKL::with(['mahasiswa', 'dosen']);
        $queryTA = RiwayatBimbinganTA::with(['mahasiswa', 'dosen']);

        if ($search) {
            $queryPKL->where(function ($q) use ($search) {
                $q->whereHas('mahasiswa', function ($q2) use ($search) {
                    $q2->where('nama_mahasiswa', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                })
                ->orWhereHas('dosen', function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%");
                });
            });

            $queryTA->where(function ($q) use ($search) {
                $q->whereHas('mahasiswa', function ($q2) use ($search) {
                    $q2->where('nama_mahasiswa', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                })
                ->orWhereHas('dosen', function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%");
                });
            });
        }

        if ($tipe === 'pkl') {
            $monitoring = $queryPKL->orderBy('tanggal_bimbingan', 'desc')->get()->map(function ($item) {
                $item->jenis = 'PKL';
                return $item;
            });
        } elseif ($tipe === 'ta') {
            $monitoring = $queryTA->orderBy('tanggal_bimbingan', 'desc')->get()->map(function ($item) {
                $item->jenis = 'TA';
                return $item;
            });
        } else {
            // Gabungkan PKL dan TA
            $pklData = $queryPKL->get()->map(function ($item) {
                $item->jenis = 'PKL';
                return $item;
            });
            $taData = $queryTA->get()->map(function ($item) {
                $item->jenis = 'TA';
                return $item;
            });

            $monitoring = $pklData->concat($taData)->sortByDesc('tanggal_bimbingan');
        }

        // Group by mahasiswa
        $grouped = collect($monitoring)->groupBy('id_mahasiswa')->map(function ($items) {
            return [
                'mahasiswa' => $items->first()->mahasiswa,
                'dosen' => $items->first()->dosen,
                'jenis' => $items->first()->jenis ?? null,
                'tanggal_terakhir' => $items->first()->tanggal_bimbingan,
                'total_bimbingan' => $items->count(),
                'items' => $items
            ];
        })->values();

        // Paginate
        $page = request()->get('page', 1);
        $perPage = 20;
        $monitoring = new \Illuminate\Pagination\LengthAwarePaginator(
            $grouped->forPage($page, $perPage),
            $grouped->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'pageName' => 'page']
        );
        $monitoring->appends(request()->query());

        return view('content.akademik.monitoring.index', compact('monitoring', 'tipe', 'search'), [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai
        ]);
    }
}
