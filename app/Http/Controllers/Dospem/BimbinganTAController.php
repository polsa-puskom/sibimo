<?php

namespace App\Http\Controllers\Dospem;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\BimbinganTA;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\WhatsappService;
use App\Services\PerpusWebhookService;
use App\Models\RiwayatBimbinganTA;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BimbinganTAController extends Controller
{
    public function index()
    {
        // Ambil ID dosen yang sedang login
        $auth = Auth::user();
        $dosen = $auth->dosen;

        // Ambil data bimbingan yang dospem-nya adalah dosen login
        $bimbinganTA = BimbinganTA::with(['mahasiswa.bimbinganTA' => function ($query) {
                $query->where('status', '!=', 'pending')->latest();
            }])
            ->where('id_dosen', $dosen->id_dosen)
            ->where('status', 'pending') // hanya tampilkan yang menunggu tinjauan
            ->latest('created_at')
            ->get();

        return view('content.dospem.bimbinganta.index', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'dosen' => $dosen,
            'bimbinganTA' => $bimbinganTA
        ]);
    }

    public function respon(Request $request, $id)
    {
        $request->validate([
            'balasan' => 'required|string',
            'status' => 'required|in:acc,revisi',
            'file_balasan' => 'nullable|file|mimes:pdf,doc,docx|max:15360',
            'tanggal_bimbingan' => 'nullable|date', // ✅ tambahan validasi
        ]);
        $auth = Auth::user();
        $dosen = $auth->dosen;
        $bimbinganTA = BimbinganTA::findOrFail($id);
        $idDosen = Auth::user()->id_dosen;

        // Atur nama file jika ada upload
        if ($request->hasFile('file_balasan')) {
            $file = $request->file('file_balasan');
            $ext = $file->getClientOriginalExtension();
            $nim = $bimbinganTA->mahasiswa->nim ?? Str::slug($bimbinganTA->mahasiswa->nama_mahasiswa);

            $fileName = "balasan_{$nim}." . $ext;
            $directory = "bimbinganTA/dospem/{$idDosen}";

            // Hapus file sebelumnya jika ada
            if ($bimbinganTA->file_balasan && Storage::disk('public')->exists("{$directory}/{$bimbinganTA->file_balasan}")) {
                Storage::disk('public')->delete("{$directory}/{$bimbinganTA->file_balasan}");
            }

            // Simpan file baru
            Storage::disk('public')->putFileAs($directory, $file, $fileName);

            // Simpan nama file di kolom file_balasan
            $bimbinganTA->file_balasan = $fileName;
        }

        // Simpan balasan & status
        $bimbinganTA->balasan = $request->balasan;
        $bimbinganTA->status = $request->status;
        $bimbinganTA->save();

        // ✅ Tentukan tanggal bimbingan
        $tanggalBimbinganTA = $request->tanggal_bimbingan ?? now()->toDateString();

        // ✅ Simpan ke tabel riwayat_bimbinganta hanya jika status bukan pending
        RiwayatBimbinganTA::create([
            'id_bimbinganta' => $bimbinganTA->id_bimbinganta,
            'id_mahasiswa' => $bimbinganTA->id_mahasiswa,
            'id_dosen' => $idDosen,
            'tanggal_bimbingan' => $tanggalBimbinganTA,
            'materi' => $bimbinganTA->materi,
            'balasan' => $bimbinganTA->balasan,
            'status' => $bimbinganTA->status,
        ]);
        // Kirim notifikasi WhatsApp ke mahasiswa
        $mahasiswa = $bimbinganTA->mahasiswa;

        if ($mahasiswa && filled($mahasiswa->nim)) {
            $approved = $bimbinganTA->status === 'acc';
            PerpusWebhookService::send(
                $mahasiswa->nim,
                $approved ? 'Bimbingan TA disetujui' : 'Bimbingan TA perlu revisi',
                $approved
                    ? 'Bimbingan TA Anda telah ditinjau dan disetujui.'
                    : 'Bimbingan TA Anda telah ditinjau dan perlu direvisi.',
                'bimbingan.ta.reviewed',
                route('mahasiswa.bimbingan-ta.riwayat'),
                ['bimbingan_id' => $bimbinganTA->id_bimbinganta, 'status' => $bimbinganTA->status]
            );
        }

        if ($mahasiswa && $mahasiswa->no_telepon) {
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
            $nama_dosen = $dosen->nama;
            $status = $bimbinganTA->status;

            if ($status === 'acc') {
                $pesan = "✅ *Bimbingan Disetujui*\n\n" .
                    "Halo *{$nama_mahasiswa}*,\n" .
                    "Bimbingan TA kamu telah direview dan disetujui oleh Dosen Pembimbing kamu.\n\n" .
                    "Silakan cek sistem untuk detailnya. Semangat lanjutkan prosesnya! 💪";
            } elseif ($status === 'revisi') {
                $pesan = "✏️ *Bimbingan Perlu Revisi*\n\n" .
                    "Halo *{$nama_mahasiswa}*,\n" .
                    "Bimbingan PKL kamu telah direview oleh Dosen Pembimbing kamu dan mendapat revisi.\n\n" .
                    "Silakan cek sistem dan perbaiki sesuai catatan yang diberikan. Semangat!";
            }

            WhatsappService::kirim($mahasiswa->no_telepon, $pesan);
        }
        return back()->with('success', 'Balasan berhasil dikirim.');
    }
}
