<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Kaprodi;
use App\Models\PengajuanPKL;
use App\Models\BuktiPembayaran;
use Illuminate\Http\Request;
use App\Services\WhatsappService;
use App\Services\PerpusWebhookService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class PengajuanPKLController extends Controller
{
    // Tampilkan halaman index dengan status pengajuan dan daftar dosen
    public function index()
    {
        $pengajuan = PengajuanPKL::where('id_mahasiswa', Auth::user()->id_mahasiswa)
            ->latest()
            ->first();  // Ambil pengajuan terakhir mahasiswa ini (atau null jika belum ada)

        $dosen = Dosen::all();  // Semua dosen untuk pilihan pembimbing

        $auth = Auth::user(); // Ambil dari tabel auth
        $mahasiswa = $auth->mahasiswa; // Relasi ke mahasiswa
        $hasBuktiPembayaran = BuktiPembayaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('jenis', 'pkl')
            ->exists();

        return view('content.mahasiswa.pengajuanpkl.index', compact('pengajuan', 'dosen'), [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
            'mahasiswa' => $mahasiswa,
            'hasBuktiPembayaran' => $hasBuktiPembayaran,
        ]);
    }

    // Proses simpan pengajuan baru (atau ajukan ulang)
    public function store(Request $request)
    {
        $auth = Auth::user(); // Ambil dari tabel auth
        $mahasiswa = $auth->mahasiswa;

        // Cari kaprodi berdasarkan prodi mahasiswa
        $kaprodi = Kaprodi::where('id_prodi', $mahasiswa->id_prodi)->first();

        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'tempat_pkl' => 'required|string|max:255',
            'alamat_pkl' => 'required|string',

            'id_dosen' => 'required|exists:dosen,id_dosen',
        ]);

        $idMahasiswa = Auth::user()->id_mahasiswa;

        // Cek apakah sudah ada pengajuan dengan status pending/approved
        $pengajuanAktif = PengajuanPKL::where('id_mahasiswa', $idMahasiswa)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($pengajuanAktif) {
            return redirect()->back()->with('error', 'Kamu sudah memiliki pengajuan yang sedang diproses atau telah disetujui.');
        }

        if (!BuktiPembayaran::where('id_mahasiswa', $idMahasiswa)->where('jenis', 'pkl')->exists()) {
            return redirect()->route('mahasiswa.bukti-pembayaran.index')
                ->with('error', 'Unggah bukti pembayaran PKL sebelum mengajukan atau mengajukan ulang.');
        }

        // Cek apakah ada pengajuan sebelumnya yang ditolak
        $pengajuanDitolak = PengajuanPKL::where('id_mahasiswa', $idMahasiswa)
            ->where('status', 'rejected')
            ->latest()
            ->first();

        if ($pengajuanDitolak) {
            // Overwrite data pengajuan yang ditolak
            $pengajuanDitolak->update([
                'judul_laporan' => $request->judul_laporan,
                'tempat_pkl' => $request->tempat_pkl,
                'alamat_pkl' => $request->alamat_pkl,

                'id_dosen' => $request->id_dosen,
                'status' => 'pending',
                'alasan_reject' => null, // Reset alasan tolak
            ]);

            if ($kaprodi && $kaprodi->dosen && $kaprodi->dosen->no_telepon) {
                $nama_kaprodi = $kaprodi->dosen->nama;
                $nomor_kaprodi = $kaprodi->dosen->no_telepon;
                $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
                $judul = $request->judul_laporan;
                $nama_prodi = Prodi::find($mahasiswa->id_prodi)?->nama_prodi ?? 'Prodi Tidak Diketahui';

                $pesan = "📢 *Pengajuan PKL Baru*\n"
                    . "----------------------------------\n"
                    . "👨‍🎓 Nama Mahasiswa    : {$nama_mahasiswa}\n"
                    . "📄 Judul PKL         : {$judul}\n"
                    . "----------------------------------\n"
                    . "Silakan buka sistem untuk meninjau pengajuan tersebut.";

                WhatsappService::kirim($nomor_kaprodi, $pesan);
            }

            if ($kaprodi && filled($kaprodi->dosen?->email)) {
                PerpusWebhookService::send(
                    $kaprodi->dosen->email,
                    'Pengajuan PKL baru',
                    "Pengajuan PKL {$request->judul_laporan} dari {$mahasiswa->nama_mahasiswa} menunggu persetujuan.",
                    'pengajuan.pkl.submitted',
                    route('kaprodi.pengajuan-pkl.index'),
                    ['pengajuan_id' => $pengajuanDitolak->id_pengajuanpkl, 'status' => 'pending']
                );
            }

            return redirect()->route('mahasiswa.pengajuan-pkl.index')->with('success', 'Pengajuan berhasil diperbarui dan dikirim ulang.');
        }

        // Jika tidak ada pengajuan ditolak sebelumnya, buat baru
        $pengajuan = PengajuanPKL::create([
            'id_mahasiswa' => $idMahasiswa,
            'judul_laporan' => $request->judul_laporan,
            'tempat_pkl' => $request->tempat_pkl,
            'alamat_pkl' => $request->alamat_pkl,

            'id_dosen' => $request->id_dosen,
            'status' => 'pending',
        ]);

        if ($kaprodi && $kaprodi->dosen && $kaprodi->dosen->no_telepon) {
            $nama_kaprodi = $kaprodi->dosen->nama;
            $nomor_kaprodi = $kaprodi->dosen->no_telepon;
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
            $judul = $request->judul_laporan;
            $nama_prodi = Prodi::find($mahasiswa->id_prodi)?->nama_prodi ?? 'Prodi Tidak Diketahui';

            $pesan = "📢 *Pengajuan PKL Baru*\n"
                . "----------------------------------\n"
                . "👨‍🎓 Nama Mahasiswa    : {$nama_mahasiswa}\n"
                . "📄 Judul PKL         : {$judul}\n"
                . "----------------------------------\n"
                . "Silakan buka sistem untuk meninjau pengajuan tersebut.";
            WhatsappService::kirim($nomor_kaprodi, $pesan);
        }

        if ($kaprodi && filled($kaprodi->dosen?->email)) {
            PerpusWebhookService::send(
                $kaprodi->dosen->email,
                'Pengajuan PKL baru',
                "Pengajuan PKL {$request->judul_laporan} dari {$mahasiswa->nama_mahasiswa} menunggu persetujuan.",
                'pengajuan.pkl.submitted',
                route('kaprodi.pengajuan-pkl.index'),
                ['pengajuan_id' => $pengajuan->id_pengajuanpkl, 'status' => 'pending']
            );
        }

        return redirect()->route('mahasiswa.pengajuan-pkl.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    // public function updateJudul(Request $request, $id)
    // {
    //     $auth = Auth::user(); // Ambil dari tabel auth
    //     $mahasiswa = $auth->mahasiswa; // Relasi ke mahasiswa

    //     $request->validate([
    //         'judul_laporan' => 'required|string|max:255',
    //     ]);

    //     $pengajuan = PengajuanPKL::where('id_pengajuanpkl', $id)
    //         ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
    //         ->firstOrFail();

    //     $pengajuan->update([
    //         'judul_laporan' => $request->judul_laporan,
    //     ]);

    //     return redirect()->back()->with('success', 'Judul berhasil diperbarui.');
    // }



}
