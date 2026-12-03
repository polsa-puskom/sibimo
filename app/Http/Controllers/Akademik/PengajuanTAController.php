<?php

namespace App\Http\Controllers\Akademik;

use Carbon\Carbon;
use App\Models\Prodi;
use App\Models\Mahasiswa;
use App\Models\PengajuanTA;
use App\Models\BuktiPembayaran;
use Illuminate\Http\Request;
use App\Models\KontrolBimbingan;
use App\Services\WhatsappService;
use App\Http\Controllers\Controller;
use App\Models\AksesBimbinganManual;
use Illuminate\Support\Facades\Auth;

class PengajuanTAController extends Controller
{
    // Tampilkan daftar mahasiswa yang pengajuan TA-nya sudah disetujui
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;
        $now = Carbon::now();

        $prodiFilter = $request->get('prodi');
        $search = $request->get('q');
        $tahunMasuk = $request->get('tahun_masuk');

        // 🔍 Ambil tahun masuk terbaru dari KontrolBimbingan (TA)
        $tahunTerbaru = KontrolBimbingan::where('jenis_bimbingan', 'ta')
            ->max('tahun_masuk');

        // Kalau tidak ada input tahun_masuk, gunakan default tahun terbaru
        if (!$tahunMasuk) {
            $tahunMasuk = $tahunTerbaru;
        }

        // Ambil semua mahasiswa dengan filter prodi & tahun masuk
        $mahasiswaQuery = Mahasiswa::query();

        if ($prodiFilter) {
            $mahasiswaQuery->where('id_prodi', $prodiFilter);
        }

        if ($tahunMasuk) {
            $mahasiswaQuery->where('tahun_masuk', $tahunMasuk);
        }

        $mahasiswaAll = $mahasiswaQuery->get();

        // 🔍 Cari mahasiswa yang punya akses global aktif (TA)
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

        // 🔍 Ambil dari akses manual
        $idManual = AksesBimbinganManual::where('jenis_bimbingan', 'ta')
            ->when($prodiFilter, function ($q) use ($prodiFilter) {
                $q->whereHas('mahasiswa', fn($m) => $m->where('id_prodi', $prodiFilter));
            })
            ->when($tahunMasuk, function ($q) use ($tahunMasuk) {
                $q->whereHas('mahasiswa', fn($m) => $m->where('tahun_masuk', $tahunMasuk));
            })
            ->pluck('id_mahasiswa');

        // Gabung semua ID mahasiswa yang punya akses
        $idMahasiswaAktif = $idGlobal->merge($idManual)->unique();

        // 🔍 Ambil pengajuan TA mahasiswa aktif
        $query = PengajuanTA::with(['mahasiswa.prodi', 'dosen'])
            ->where('status', 'approved')
            ->whereIn('id_mahasiswa', $idMahasiswaAktif)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('mahasiswa', function ($q2) use ($search) {
                    $q2->where('nama_mahasiswa', 'like', "%$search%")
                        ->orWhere('nim', 'like', "%$search%");
                });
            })
            ->orderBy('updated_at', 'desc');

        $pengajuanList = $query->paginate(25)->withQueryString();
        $buktiPembayaran = BuktiPembayaran::where('jenis', 'ta')
            ->whereIn('id_mahasiswa', $pengajuanList->getCollection()->pluck('id_mahasiswa')->unique())
            ->get()
            ->keyBy('id_mahasiswa');
        $prodiList = Prodi::all();

        return view('content.akademik.aksesbimbinganta.index', compact(
            'pengajuanList',
            'buktiPembayaran',
            'prodiList',
            'prodiFilter',
            'tahunMasuk'
        ), [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
            'search' => $search
        ]);
    }

    // Beri akses bimbingan
    public function bukaAksesTA($id)
    {
        $pengajuanTA = PengajuanTA::findOrFail($id);

        if ($pengajuanTA->status !== 'approved') {
            return redirect()->back()->with('error', 'Pengajuan belum disetujui Kaprodi.');
        }

        $pengajuanTA->akses_bimbingan = true;
        $mahasiswa = $pengajuanTA->mahasiswa;
        $pengajuanTA->save();

        $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
        $nomor_mahasiswa = $mahasiswa->no_telepon;

        if ($pengajuanTA->akses_bimbingan === true) {
            // 💬 Pesan untuk mahasiswa (kreatif)
            $pesanMahasiswa = "🔓 Akses Bimbingan Dibuka\n"
                . "\n"
                . "Hai *{$nama_mahasiswa}*,\n"
                . "Akses bimbingan kamu telah *dibuka* oleh Akademik.\n"
                . "Silakan mulai proses bimbingan bersama dosen pembimbingmu di sistem. 📚";
            WhatsappService::kirim($nomor_mahasiswa, $pesanMahasiswa);
        }

        return redirect()->back()->with('success', 'Akses bimbingan berhasil dibuka.');
    }

    public function tutupAksesTA($id)
    {
        $pengajuanTA = PengajuanTA::findOrFail($id);

        if ($pengajuanTA->status !== 'approved') {
            return redirect()->back()->with('error', 'Pengajuan belum disetujui kaprodi.');
        }

        $pengajuanTA->akses_bimbingan = false;
        $mahasiswa = $pengajuanTA->mahasiswa;
        $pengajuanTA->save();

        $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
        $nomor_mahasiswa = $mahasiswa->no_telepon;

        if ($pengajuanTA->akses_bimbingan === false) {
            // 💬 Pesan untuk mahasiswa (kreatif)
            $pesanMahasiswa = "🔒 Akses Bimbingan Ditutup\n"
                . "\n"
                . "Hai *{$nama_mahasiswa}*,\n"
                . "Akses bimbingan kamu telah *ditutup* oleh Akademik.\n"
                . "\n"
                . "Silakan hubungi pihak Akademik untuk informasi lebih lanjut.";
            WhatsappService::kirim($nomor_mahasiswa, $pesanMahasiswa);
        }

        return redirect()->back()->with('success', 'Akses bimbingan berhasil ditutup.');
    }
}
