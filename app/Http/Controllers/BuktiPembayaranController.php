<?php

namespace App\Http\Controllers;

use App\Models\BuktiPembayaran;
use App\Models\PengajuanPKL;
use App\Models\PengajuanTA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class BuktiPembayaranController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        abort_unless($mahasiswa, 403, 'Data mahasiswa tidak ditemukan.');

        $buktiPembayaran = BuktiPembayaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->get()
            ->keyBy('jenis');

        return view('content.mahasiswa.bukti-pembayaran.index', [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
            'buktiPembayaran' => $buktiPembayaran,
        ]);
    }

    public function upload(Request $request, string $jenis)
    {
        abort_unless(in_array($jenis, ['pkl', 'ta'], true), 404);

        $validated = $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:pdf,jpg,jpeg,png|max:8192',
        ]);

        $mahasiswa = Auth::user()->mahasiswa;
        abort_unless($mahasiswa, 403, 'Data mahasiswa tidak ditemukan.');

        $existing = BuktiPembayaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('jenis', $jenis)
            ->first();

        $file = $validated['bukti_pembayaran'];
        $newPath = $file->store(
            "bukti-pembayaran/{$mahasiswa->id_mahasiswa}/{$jenis}",
            'local'
        );

        if ($newPath === false) {
            throw new RuntimeException('Bukti pembayaran gagal disimpan.');
        }

        BuktiPembayaran::updateOrCreate(
            [
                'id_mahasiswa' => $mahasiswa->id_mahasiswa,
                'jenis' => $jenis,
            ],
            ['file_path' => $newPath]
        );

        if ($existing && $existing->file_path !== $newPath && Storage::disk('local')->exists($existing->file_path)) {
            if (!Storage::disk('local')->delete($existing->file_path)) {
                throw new RuntimeException('Bukti baru tersimpan, tetapi berkas lama gagal dihapus.');
            }
        }

        return redirect()->route('mahasiswa.bukti-pembayaran.index')
            ->with('success', 'Bukti pembayaran ' . strtoupper($jenis) . ' berhasil diunggah.');
    }

    public function lihatMilikMahasiswa(string $jenis)
    {
        abort_unless(in_array($jenis, ['pkl', 'ta'], true), 404);

        $mahasiswa = Auth::user()->mahasiswa;
        abort_unless($mahasiswa, 403, 'Data mahasiswa tidak ditemukan.');

        $buktiPembayaran = BuktiPembayaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('jenis', $jenis)
            ->firstOrFail();

        return $this->tampilkanBukti($buktiPembayaran);
    }

    public function lihatUntukAkademik(int $idMahasiswa, string $jenis)
    {
        abort_unless(in_array($jenis, ['pkl', 'ta'], true), 404);

        $pengajuanExists = $jenis === 'pkl'
            ? PengajuanPKL::where('id_mahasiswa', $idMahasiswa)->where('status', 'approved')->exists()
            : PengajuanTA::where('id_mahasiswa', $idMahasiswa)->where('status', 'approved')->exists();

        abort_unless($pengajuanExists, 404);

        $buktiPembayaran = BuktiPembayaran::where('id_mahasiswa', $idMahasiswa)
            ->where('jenis', $jenis)
            ->firstOrFail();

        return $this->tampilkanBukti($buktiPembayaran);
    }

    private function tampilkanBukti(BuktiPembayaran $buktiPembayaran)
    {
        $disk = Storage::disk('local');
        abort_unless($disk->exists($buktiPembayaran->file_path), 404);

        $path = $disk->path($buktiPembayaran->file_path);
        $mimeType = $disk->mimeType($buktiPembayaran->file_path);

        abort_unless(is_file($path) && $mimeType, 404);

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
