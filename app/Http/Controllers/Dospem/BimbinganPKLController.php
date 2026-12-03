<?php

namespace App\Http\Controllers\Dospem;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Support\Str;
use App\Models\BimbinganPkl;
use Illuminate\Http\Request;
use App\Services\WhatsappService;
use App\Services\PerpusWebhookService;
use App\Models\RiwayatBimbinganPKL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BimbinganPKLController extends Controller
{
    public function index()
    {
        // Ambil ID dosen yang sedang login
        $auth = Auth::user();
        $dosen = $auth->dosen;

        // Ambil data bimbingan yang dospem-nya adalah dosen login
        $bimbingan = BimbinganPkl::with(['mahasiswa.bimbinganPkl' => function ($query) {
                $query->where('status', '!=', 'pending')->latest();
            }])
            ->where('id_dosen', $dosen->id_dosen)
            ->where('status', 'pending') // hanya tampilkan yang menunggu tinjauan
            ->latest('created_at')
            ->get();

        return view('content.dospem.bimbinganpkl.index', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'dosen' => $dosen,
            'bimbingan' => $bimbingan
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
        $bimbingan = BimbinganPkl::findOrFail($id);
        $idDosen = $auth->id_dosen;

        // Upload file (sama seperti kode kamu)
        if ($request->hasFile('file_balasan')) {
            $file = $request->file('file_balasan');
            $ext = $file->getClientOriginalExtension();
            $nim = $bimbingan->mahasiswa->nim ?? Str::slug($bimbingan->mahasiswa->nama_mahasiswa);

            $fileName = "balasan_{$nim}." . $ext;
            $directory = "bimbingan/dospem/{$idDosen}";

            if ($bimbingan->file_balasan && Storage::disk('public')->exists("{$directory}/{$bimbingan->file_balasan}")) {
                Storage::disk('public')->delete("{$directory}/{$bimbingan->file_balasan}");
            }

            Storage::disk('public')->putFileAs($directory, $file, $fileName);

            $bimbingan->file_balasan = $fileName;
        }

        // Simpan balasan & status
        $bimbingan->balasan = $request->balasan;
        $bimbingan->status = $request->status;
        $bimbingan->save();

        // ✅ Tentukan tanggal bimbingan
        $tanggalBimbingan = $request->tanggal_bimbingan ?? now()->toDateString();

        // Simpan ke riwayat
        RiwayatBimbinganPKL::create([
            'id_bimbinganpkl' => $bimbingan->id_bimbinganpkl,
            'id_mahasiswa' => $bimbingan->id_mahasiswa,
            'id_dosen' => $idDosen,
            'tanggal_bimbingan' => $tanggalBimbingan,
            'materi' => $bimbingan->materi,
            'status' => $bimbingan->status,
        ]);

        // Notifikasi WA (kode tetap)
        $mahasiswa = $bimbingan->mahasiswa;

        if ($mahasiswa && filled($mahasiswa->nim)) {
            $approved = $bimbingan->status === 'acc';
            PerpusWebhookService::send(
                $mahasiswa->nim,
                $approved ? 'Bimbingan PKL disetujui' : 'Bimbingan PKL perlu revisi',
                $approved
                    ? 'Bimbingan PKL Anda telah ditinjau dan disetujui.'
                    : 'Bimbingan PKL Anda telah ditinjau dan perlu direvisi.',
                'bimbingan.pkl.reviewed',
                route('mahasiswa.bimbingan-pkl.riwayat'),
                ['bimbingan_id' => $bimbingan->id_bimbinganpkl, 'status' => $bimbingan->status]
            );
        }

        if ($mahasiswa && $mahasiswa->no_telepon) {
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
            $nama_dosen = $dosen->nama;
            $status = $bimbingan->status;

            if ($status === 'acc') {
                $pesan = "✅ *Bimbingan Disetujui*\n\n" .
                    "Halo *{$nama_mahasiswa}*,\n" .
                    "Bimbingan PKL kamu telah direview dan disetujui oleh Dosen Pembimbing kamu.\n\n" .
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
