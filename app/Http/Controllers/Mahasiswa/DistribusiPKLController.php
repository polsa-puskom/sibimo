<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DistribusiPKL;
use App\Models\BimbinganPkl;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;


class DistribusiPKLController extends Controller
{
    public function index()
    {
        $auth = Auth::user();
        $mahasiswa = $auth->mahasiswa;
        // $idMahasiswa = auth()->user()->id_mahasiswa;

        $bimbingan = BimbinganPkl::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('is_selesai_dospem', true)
            ->where('status_fb', 'setujui')
            ->latest('id_bimbinganpkl')
            ->first();

        if (!$bimbingan) {
            abort(403, 'Akses ditolak: Bimbingan belum disetujui oleh kaprodi.');
        }

        $distribusi = DistribusiPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->first();

        return view('content.mahasiswa.bimbinganpkl.distribusi', [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
            'bimbingan' => $bimbingan,
            'distribusi' => $distribusi,
            'mahasiswa' => $mahasiswa
        ]);
    }

    public function kirim(Request $request)
    {
        $request->validate([
            'file_fullbab' => 'required|file|mimes:pdf|max:15360',
        ]);

        $mahasiswa = auth()->user()->mahasiswa;

        // Ambil bimbingan terakhir yang telah diacc oleh kaprodi
        $bimbingan = BimbinganPkl::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('is_selesai_dospem', true)
            ->where('status_fb', 'setujui')
            ->latest('id_bimbinganpkl')
            ->first();
        if (!$bimbingan) {
            return back()->with('error', 'Distribusi hanya dapat dikirim setelah bimbingan dosen dan persetujuan Kaprodi selesai.');
        }

        // Cek apakah sudah pernah mengirim distribusi
        $sudahDistribusi = DistribusiPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->exists();
        if ($sudahDistribusi) {
            return back()->with('error', 'Kamu sudah mengirimkan file distribusi PKL.');
        }

        // Format nama file: laporanpkl_nim_nama.pdf
        $namaFile = 'laporanpkl_' . $mahasiswa->nim . '.pdf';

        // Simpan file ke folder storage/app/public/distribusi/pkl
        if (!Storage::disk('public')->putFileAs('distribusi/pkl', $request->file('file_fullbab'), $namaFile)) {
            return back()->with('error', 'File distribusi gagal disimpan. Silakan coba kembali.');
        }

        // Simpan data distribusi
        DistribusiPKL::create([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'id_bimbinganpkl' => $bimbingan->id_bimbinganpkl,
            'file_fullbab' => $namaFile,
            'nim' => $mahasiswa->nim,
            'nama_mahasiswa' => $mahasiswa->nama_mahasiswa,
            'prodi' => $mahasiswa->prodi->nama_prodi ?? '-',
            'tanggal_distribusi' => now(),
        ]);

        return redirect()->route('mahasiswa.distribusi.index')->with('success', 'Distribusi PKL berhasil dikirim.');
    }


    public function download()
    {
        $idMahasiswa = auth()->user()->id_mahasiswa;

        $distribusi = DistribusiPKL::with('bimbinganPkl.mahasiswa.prodi')->where('id_mahasiswa', $idMahasiswa)->first();

        if (!$distribusi || !$distribusi->file_fullbab) {
            abort(403, 'Distribusi belum dikirim.');
        }

        $data = [
            'nama' => $distribusi->nama_mahasiswa,
            'nim' => $distribusi->nim,
            'prodi' => $distribusi->prodi,
            'tanggal' => \Carbon\Carbon::parse($distribusi->tanggal_distribusi)->translatedFormat('d F Y'),
            'tempat' => 'Purworejo',
            'kaprodi' => '.........................................' // Bisa otomatis jika ingin
        ];

        $pdf = Pdf::loadView('content.mahasiswa.bimbinganpkl.formdistribusi', $data)->setPaper('A4', 'portrait');

        $filename = "formulir_distribusi_{$distribusi->nim}.pdf";

        return $pdf->download($filename);
    }
}
