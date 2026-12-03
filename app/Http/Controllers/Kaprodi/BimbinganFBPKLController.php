<?php

namespace App\Http\Controllers\Kaprodi;

use App\Models\Kaprodi;
use Illuminate\Support\Str;
use App\Models\BimbinganPkl;
use Illuminate\Http\Request;
use App\Services\WhatsappService;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;



class BimbinganFBPKLController extends Controller
{
    public function reviewFullBabForm()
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

        $bimbingan = BimbinganPkl::whereHas('mahasiswa', function ($query) use ($id_prodi) {
            $query->where('id_prodi', $id_prodi);
        })->with(['mahasiswa', 'dosen'])
            ->whereNotNull('file_fb')
            ->where('status_fb', 'pending') // hanya tampilkan yang menunggu tinjauan
            ->latest('updated_at')
            ->get();

        // $bimbingan = BimbinganPkl::findOrFail($id);
        return view('content.kaprodi.fbpkl.index', [
            'role' => 'kaprodi',
            'name' => $dosen->nama,
            'dosenLogin' => $dosen,
            'bimbingan' => $bimbingan
        ]);
    }

    public function reviewFullBabSubmit(Request $request, $id)
    {
        $request->validate([
            'status_fb' => 'required|in:setujui,tolak',
            'note_fb_balasan' => 'nullable|string|max:1000',
            'balasan_fb' => 'nullable|file|mimes:pdf,doc,docx|max:15360'
        ]);
        $auth = Auth::user();
        $dosen = $auth->dosen;
        $bimbingan = BimbinganPkl::findOrFail($id);
        $idDosen = Auth::user()->id_dosen;
        $idkaprodi = $bimbingan->id_kaprodi;

        // Simpan balasan file jika ada
        $filename = null;
        if ($request->hasFile('balasan_fb')) {
            $file = $request->file('balasan_fb');
            $ext = $file->getClientOriginalExtension();
            $nim = $bimbingan->mahasiswa->nim ?? Str::slug($bimbingan->mahasiswa->nama_mahasiswa);

            $filename = "balasan_fullbab_{$nim}." . $ext;
            $directory = "fullbabpkl/kaprodi/{$idkaprodi}";

            // Hapus file sebelumnya jika ada
            if ($bimbingan->balasan_fb && Storage::disk('public')->exists("{$directory}/{$bimbingan->balasan_fb}")) {
                Storage::disk('public')->delete("{$directory}/{$bimbingan->balasan_fb}");
            }

            // Simpan file baru
            Storage::disk('public')->putFileAs($directory, $file, $filename);

            // Simpan nama file di kolom file_balasan
            $bimbingan->balasan_fb = $filename;
        }
        // Simpan balasan & status
        $bimbingan->note_fb_balasan = $request->note_fb_balasan;
        $bimbingan->status_fb = $request->status_fb;
        if (!$bimbingan->save()) {
            return back()->with('error', 'Gagal menyimpan data.');
        }

        // Jika disetujui, catat waktu selesai kaprodi
        if ($request->status_fb === 'setujui') {
            $bimbingan->waktu_selesai_kaprodi = now(); // pastikan kolom ini ada di database
        }

        // Kirim WhatsApp ke mahasiswa setelah kaprodi meninjau full bab
        $mahasiswa = $bimbingan->mahasiswa;
        $nama_mahasiswa = $mahasiswa->nama_mahasiswa ?? '-';
        $nama_kaprodi = $dosen->nama;
        $no_wa_mahasiswa = $mahasiswa->no_telepon ?? null;

        if ($no_wa_mahasiswa) {
            if ($request->status_fb === 'setujui') {
                $pesan = "Halo {$nama_mahasiswa},\n\nFull Bab PKL kamu telah *disetujui* oleh {$nama_kaprodi}.\n\nSelamat! Kamu sudah bisa lanjut ke proses selanjutnya. Silakan cek sistem untuk detailnya.";
            } elseif ($request->status_fb === 'tolak') {
                $pesan = "Halo {$nama_mahasiswa},\n\nFull Bab PKL kamu *belum disetujui* oleh {$nama_kaprodi}.\n\nSilakan cek sistem dan perbaiki sesuai catatan yang diberikan.";
            }

            WhatsappService::kirim($no_wa_mahasiswa, $pesan);
        }

        return redirect()->route('kaprodi.fullbab-pkl.index')->with('success', 'Review full bab berhasil diproses.');
    }

}
