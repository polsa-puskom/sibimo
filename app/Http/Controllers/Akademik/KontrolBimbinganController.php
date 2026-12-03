<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KontrolBimbingan;
use App\Models\Mahasiswa;
use App\Models\AksesBimbinganManual;
use App\Models\Prodi;
use Illuminate\Support\Facades\Auth;

class KontrolBimbinganController extends Controller
{
    // Tampilkan semua kontrol bimbingan (PKL & TA)
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        $tahunMasuk = $request->get('tahun_masuk');

        $kontrolsPkl = KontrolBimbingan::with('prodi')
            ->where('jenis_bimbingan', 'pkl')
            ->when($tahunMasuk, fn($q) => $q->where('tahun_masuk', $tahunMasuk))
            ->orderBy('tahun_masuk', 'desc')
            ->paginate(5, ['*'], 'pkl_page')
            ->withQueryString();

        $kontrolsTa = KontrolBimbingan::with('prodi')
            ->where('jenis_bimbingan', 'ta')
            ->when($tahunMasuk, fn($q) => $q->where('tahun_masuk', $tahunMasuk))
            ->orderBy('tahun_masuk', 'desc')
            ->paginate(5, ['*'], 'ta_page')
            ->withQueryString();

        $manuals = [
            'pkl' => AksesBimbinganManual::with('mahasiswa')->where('jenis_bimbingan', 'pkl')->get(),
            'ta' => AksesBimbinganManual::with('mahasiswa')->where('jenis_bimbingan', 'ta')->get(),
        ];

        $mahasiswas = Mahasiswa::orderBy('nim')->get();
        $prodis = Prodi::all();

        return view('content.akademik.kontrolbimbingan.index', [
            'kontrolsPkl' => $kontrolsPkl,
            'kontrolsTa' => $kontrolsTa,
            'manuals' => $manuals,
            'mahasiswas' => $mahasiswas,
            'prodis' => $prodis,
            'tahunMasuk' => $tahunMasuk,
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
        ]);
    }


    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'jenis_bimbingan' => 'required|in:pkl,ta',
            'status_akses' => 'required|boolean',
            'tahun_masuk' => 'required|integer|min:2000|max:' . date('Y'),
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'id_prodi' => 'required|array',
            'id_prodi.*' => 'exists:prodi,id_prodi',
        ]);

        foreach ($request->id_prodi as $idProdi) {
            KontrolBimbingan::updateOrCreate(
                [
                    'jenis_bimbingan' => $request->jenis_bimbingan,
                    'tahun_masuk' => $request->tahun_masuk,
                    'id_prodi' => $idProdi,
                ],
                [
                    'status_akses' => $request->status_akses,
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai,
                ]
            );
        }

        return back()->with('success', 'Pengaturan berhasil disimpan atau diperbarui untuk prodi terpilih.');
    }


    public function storeManual(Request $request)
    {
        $request->validate([
            'id_mahasiswa' => 'required|exists:mahasiswa,id_mahasiswa',
            'jenis_bimbingan' => 'required|in:pkl,ta',
        ]);

        // Hindari duplikat
        $exists = AksesBimbinganManual::where('id_mahasiswa', $request->id_mahasiswa)
            ->where('jenis_bimbingan', $request->jenis_bimbingan)
            ->first();

        if ($exists) {
            return back()->with('error', 'Mahasiswa ini sudah memiliki akses khusus untuk ' . strtoupper($request->jenis_bimbingan));
        }

        AksesBimbinganManual::create([
            'id_mahasiswa' => $request->id_mahasiswa,
            'jenis_bimbingan' => $request->jenis_bimbingan,
        ]);

        return back()->with('success', 'Akses bimbingan khusus berhasil ditambahkan.');
    }

    public function updateManual(Request $request, $id)
    {
        $request->validate([
            'jenis_bimbingan' => 'required|in:pkl,ta',
        ]);

        $manual = AksesBimbinganManual::findOrFail($id);
        $manual->update([
            'jenis_bimbingan' => $request->jenis_bimbingan,
        ]);

        return back()->with('success', 'Data akses manual berhasil diperbarui.');
    }

    public function destroyManual($id)
    {
        $manual = AksesBimbinganManual::findOrFail($id);
        $manual->delete();

        return back()->with('success', 'Akses bimbingan khusus berhasil dihapus.');
    }

}
