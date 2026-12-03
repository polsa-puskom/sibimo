<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PersyaratanTA;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\AksesBimbinganManual;
use App\Models\KontrolBimbingan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class SyaratTAController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        $now = Carbon::now();
        $prodiFilter = $request->get('prodi');
        $search = $request->get('q');
        $tahunMasukFilter = $request->get('tahun_masuk');

        // 🔍 Ambil tahun masuk terbaru dari KontrolBimbingan (jenis TA) untuk default
        $tahunMasukDefault = KontrolBimbingan::where('jenis_bimbingan', 'ta')
            ->orderByDesc('tahun_masuk')
            ->value('tahun_masuk');

        $tahunMasuk = $tahunMasukFilter ?? $tahunMasukDefault;

        // 🔍 Query mahasiswa (bisa filter prodi & tahun masuk)
        $mahasiswaQuery = Mahasiswa::query()
            ->when($prodiFilter, fn($q) => $q->where('id_prodi', $prodiFilter))
            ->when($tahunMasuk, fn($q) => $q->where('tahun_masuk', $tahunMasuk));

        $mahasiswaAll = $mahasiswaQuery->get();

        // 🔍 Ambil mahasiswa dengan akses global aktif
        $mahasiswaGlobal = $mahasiswaAll->filter(function ($mhs) use ($now) {
            return KontrolBimbingan::where('jenis_bimbingan', 'ta')
                ->where('id_prodi', $mhs->id_prodi)
                ->where('tahun_masuk', $mhs->tahun_masuk)
                ->where('status_akses', true)
                ->where('tanggal_mulai', '<=', $now)
                ->where('tanggal_selesai', '>=', $now)
                ->exists();
        });

        $idGlobal = $mahasiswaGlobal->pluck('id_mahasiswa');

        // 🔍 Ambil mahasiswa dari akses manual
        $idManual = AksesBimbinganManual::where('jenis_bimbingan', 'ta')
            ->when($prodiFilter, function ($q) use ($prodiFilter) {
                $q->whereHas('mahasiswa', fn($m) => $m->where('id_prodi', $prodiFilter));
            })
            ->when($tahunMasuk, function ($q) use ($tahunMasuk) {
                $q->whereHas('mahasiswa', fn($m) => $m->where('tahun_masuk', $tahunMasuk));
            })
            ->pluck('id_mahasiswa');

        // 🔍 Gabungkan mahasiswa aktif
        $idMahasiswaAktif = $idGlobal->merge($idManual)->unique();

        // 🔍 Ambil data persyaratan TA berdasarkan mahasiswa aktif
        $query = PersyaratanTA::with('mahasiswa.prodi')
            ->whereIn('id_mahasiswa', $idMahasiswaAktif)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('mahasiswa', function ($q2) use ($search) {
                    $q2->where('nama_mahasiswa', 'like', "%$search%")
                        ->orWhere('nim', 'like', "%$search%");
                });
            })
            ->orderBy('updated_at', 'desc');

        $data = $query->paginate(25)->withQueryString();
        $prodiList = Prodi::all();

        return view('content.akademik.syaratta.index', compact('data', 'prodiList', 'prodiFilter', 'tahunMasuk'), [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
            'search' => $search
        ]);
    }

}
