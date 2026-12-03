<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Kaprodi;
use App\Models\PengajuanTA;
use App\Models\BuktiPembayaran;
use Illuminate\Http\Request;
use App\Services\WhatsappService;
use App\Services\PerpusWebhookService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PengajuanTAController extends Controller
{
    public function index()
    {
        $pengajuanTA = PengajuanTA::where('id_mahasiswa', Auth::user()->id_mahasiswa)
            ->latest()
            ->first();  // Ambil pengajuan terakhir mahasiswa ini (atau null jika belum ada)

        $dosen = Dosen::all();  // Semua dosen untuk pilihan pembimbing

        $auth = Auth::user(); // Ambil dari tabel auth
        $mahasiswa = $auth->mahasiswa; // Relasi ke mahasiswa
        $hasBuktiPembayaran = BuktiPembayaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('jenis', 'ta')
            ->exists();

        return view('content.mahasiswa.pengajuanta.index', compact('pengajuanTA', 'dosen'), [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
            'mahasiswa' => $mahasiswa,
            'hasBuktiPembayaran' => $hasBuktiPembayaran,
        ]);
    }

    public function store(Request $request)
    {
        $auth = Auth::user(); // Ambil dari tabel auth
        $mahasiswa = $auth->mahasiswa;

        // Cari kaprodi berdasarkan prodi mahasiswa
        $kaprodi = Kaprodi::where('id_prodi', $mahasiswa->id_prodi)->first();
        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'id_dosen' => 'required|exists:dosen,id_dosen',
        ]);

        $idMahasiswa = Auth::user()->id_mahasiswa;

        // Cek apakah sudah ada pengajuan dengan status pending/approved
        $pengajuanAktifTA = PengajuanTA::where('id_mahasiswa', $idMahasiswa)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($pengajuanAktifTA) {
            return redirect()->back()->with('error', 'Kamu sudah memiliki pengajuan yang sedang diproses atau telah disetujui.');
        }

        if (!BuktiPembayaran::where('id_mahasiswa', $idMahasiswa)->where('jenis', 'ta')->exists()) {
            return redirect()->route('mahasiswa.bukti-pembayaran.index')
                ->with('error', 'Unggah bukti pembayaran TA sebelum mengajukan atau mengajukan ulang.');
        }

        // Cek apakah ada pengajuan sebelumnya yang ditolak
        $pengajuanTADitolak = PengajuanTA::where('id_mahasiswa', $idMahasiswa)
            ->where('status', 'rejected')
            ->latest()
            ->first();

        if ($pengajuanTADitolak) {
            // Overwrite data pengajuan yang ditolak
            $pengajuanTADitolak->update([
                'judul_laporan' => $request->judul_laporan,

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

                $pesan = "📢 *Pengajuan TA Baru*\n"
                    . "----------------------------------\n"
                    . "👨‍🎓 Nama Mahasiswa    : {$nama_mahasiswa}\n"
                    . "📄 Judul TA          : {$judul}\n"
                    . "----------------------------------\n"
                    . "Silakan buka sistem untuk meninjau pengajuan tersebut.";

                WhatsappService::kirim($nomor_kaprodi, $pesan);
            }
            if ($kaprodi && filled($kaprodi->dosen?->email)) {
                PerpusWebhookService::send(
                    $kaprodi->dosen->email,
                    'Pengajuan TA baru',
                    "Pengajuan TA {$request->judul_laporan} dari {$mahasiswa->nama_mahasiswa} menunggu persetujuan.",
                    'pengajuan.ta.submitted',
                    route('kaprodi.pengajuan-ta.index'),
                    ['pengajuan_id' => $pengajuanTADitolak->id_pengajuanta, 'status' => 'pending']
                );
            }

            return redirect()->route('mahasiswa.pengajuan-ta.index')->with('success', 'Pengajuan berhasil diperbarui dan dikirim ulang.');
        }

        // Jika tidak ada pengajuan ditolak sebelumnya, buat baru
        $pengajuanTA = PengajuanTA::create([
            'id_mahasiswa' => $idMahasiswa,
            'judul_laporan' => $request->judul_laporan,

            'id_dosen' => $request->id_dosen,
            'status' => 'pending',
        ]);
        if ($kaprodi && $kaprodi->dosen && $kaprodi->dosen->no_telepon) {
            $nama_kaprodi = $kaprodi->dosen->nama;
            $nomor_kaprodi = $kaprodi->dosen->no_telepon;
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
            $judul = $request->judul_laporan;
            $nama_prodi = Prodi::find($mahasiswa->id_prodi)?->nama_prodi ?? 'Prodi Tidak Diketahui';

            $pesan = "📢 *Pengajuan TA Baru*\n"
                . "----------------------------------\n"
                . "👨‍🎓 Nama Mahasiswa    : {$nama_mahasiswa}\n"
                . "📄 Judul TA          : {$judul}\n"
                . "----------------------------------\n"
                . "Silakan buka sistem untuk meninjau pengajuan tersebut.";

            WhatsappService::kirim($nomor_kaprodi, $pesan);
        }
        if ($kaprodi && filled($kaprodi->dosen?->email)) {
            PerpusWebhookService::send(
                $kaprodi->dosen->email,
                'Pengajuan TA baru',
                "Pengajuan TA {$request->judul_laporan} dari {$mahasiswa->nama_mahasiswa} menunggu persetujuan.",
                'pengajuan.ta.submitted',
                route('kaprodi.pengajuan-ta.index'),
                ['pengajuan_id' => $pengajuanTA->id_pengajuanta, 'status' => 'pending']
            );
        }

        return redirect()->route('mahasiswa.pengajuan-ta.index')->with('success', 'Pengajuan berhasil dikirim.');
    }
}
