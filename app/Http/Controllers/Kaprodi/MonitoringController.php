<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\Kaprodi;
use App\Models\RiwayatBimbinganPKL;
use App\Models\RiwayatBimbinganTA;
use App\Models\PengajuanPKL;
use App\Models\PengajuanTA;
use App\Models\BimbinganPkl;
use App\Models\BimbinganTA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;

        if (!$dosen) {
            abort(403, 'Dosen tidak ditemukan');
        }

        $kaprodi = Kaprodi::where('id_dosen', $dosen->id_dosen)->first();

        if (!$kaprodi) {
            abort(403, 'Anda bukan kaprodi');
        }

        $id_prodi = $kaprodi->id_prodi;
        $tipe = $request->query('tipe', 'pkl'); // pkl atau ta
        $search = $request->query('search');

        if ($tipe === 'ta') {
            // Get TA monitoring data
            $query = RiwayatBimbinganTA::with(['mahasiswa', 'dosen'])
                ->whereHas('mahasiswa', function ($q) use ($id_prodi) {
                    $q->where('id_prodi', $id_prodi);
                });

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('mahasiswa', function ($q2) use ($search) {
                        $q2->where('nama_mahasiswa', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%");
                    })
                    ->orWhereHas('dosen', function ($q2) use ($search) {
                        $q2->where('nama', 'like', "%{$search}%");
                    });
                });
            }

            $riwayatData = $query->orderBy('tanggal_bimbingan', 'desc')->get();

            $fallback = PengajuanTA::with(['mahasiswa', 'dosen'])
                ->where('status', 'approved')
                ->whereHas('mahasiswa', function ($q) use ($id_prodi) {
                    $q->where('id_prodi', $id_prodi);
                })
                ->when($search, function ($q) use ($search) {
                    $q->where(function ($q2) use ($search) {
                        $q2->whereHas('mahasiswa', function ($q3) use ($search) {
                            $q3->where('nama_mahasiswa', 'like', "%{$search}%")
                                ->orWhere('nim', 'like', "%{$search}%");
                        })
                        ->orWhereHas('dosen', function ($q3) use ($search) {
                            $q3->where('nama', 'like', "%{$search}%");
                        });
                    });
                })
                ->whereNotIn('id_mahasiswa', $riwayatData->pluck('id_mahasiswa')->unique())
                ->get()
                ->map(function ($item) {
                    $latest = BimbinganTA::where('id_mahasiswa', $item->id_mahasiswa)
                        ->where('id_dosen', $item->id_dosen)
                        ->latest('tanggal_bimbingan')
                        ->first();

                    return (object) [
                        'id_mahasiswa' => $item->id_mahasiswa,
                        'mahasiswa' => $item->mahasiswa,
                        'dosen' => $item->dosen,
                        'jenis' => 'TA',
                        'tanggal_bimbingan' => $latest?->tanggal_bimbingan,
                        'total_bimbingan' => 0,
                        'items' => collect()
                    ];
                });

            $monitoring = $riwayatData->concat($fallback)->sortByDesc('tanggal_bimbingan');
        } else {
            // Get PKL monitoring data (default)
            $query = RiwayatBimbinganPKL::with(['mahasiswa', 'dosen'])
                ->whereHas('mahasiswa', function ($q) use ($id_prodi) {
                    $q->where('id_prodi', $id_prodi);
                });

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('mahasiswa', function ($q2) use ($search) {
                        $q2->where('nama_mahasiswa', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%");
                    })
                    ->orWhereHas('dosen', function ($q2) use ($search) {
                        $q2->where('nama', 'like', "%{$search}%");
                    });
                });
            }

            $riwayatData = $query->orderBy('tanggal_bimbingan', 'desc')->get();

            $fallback = PengajuanPKL::with(['mahasiswa', 'dosen'])
                ->where('status', 'approved')
                ->whereHas('mahasiswa', function ($q) use ($id_prodi) {
                    $q->where('id_prodi', $id_prodi);
                })
                ->when($search, function ($q) use ($search) {
                    $q->where(function ($q2) use ($search) {
                        $q2->whereHas('mahasiswa', function ($q3) use ($search) {
                            $q3->where('nama_mahasiswa', 'like', "%{$search}%")
                                ->orWhere('nim', 'like', "%{$search}%");
                        })
                        ->orWhereHas('dosen', function ($q3) use ($search) {
                            $q3->where('nama', 'like', "%{$search}%");
                        });
                    });
                })
                ->whereNotIn('id_mahasiswa', $riwayatData->pluck('id_mahasiswa')->unique())
                ->get()
                ->map(function ($item) {
                    $latest = BimbinganPkl::where('id_mahasiswa', $item->id_mahasiswa)
                        ->where('id_dosen', $item->id_dosen)
                        ->latest('tanggal_bimbingan')
                        ->first();

                    return (object) [
                        'id_mahasiswa' => $item->id_mahasiswa,
                        'mahasiswa' => $item->mahasiswa,
                        'dosen' => $item->dosen,
                        'jenis' => 'PKL',
                        'tanggal_bimbingan' => $latest?->tanggal_bimbingan,
                        'total_bimbingan' => 0,
                        'items' => collect()
                    ];
                });

            $monitoring = $riwayatData->concat($fallback)->sortByDesc('tanggal_bimbingan');
        }

        // Group by mahasiswa
        $grouped = collect($monitoring)->groupBy('id_mahasiswa')->map(function ($items) use ($tipe) {
            return [
                'mahasiswa' => $items->first()->mahasiswa,
                'dosen' => $items->first()->dosen,
                'jenis' => $tipe == 'ta' ? 'TA' : 'PKL',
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

        return view('content.kaprodi.monitoring.index', compact('monitoring', 'tipe', 'search'), [
            'role' => 'kaprodi',
            'name' => $dosen->nama,
            'dosenLogin' => $dosen
        ]);
    }
}
