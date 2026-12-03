<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BerkasMahasiswa;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BerkasMahasiswaController extends Controller
{
    // Tampilkan form upload + data berkas mahasiswa
    public function formUpload()
    {
        $mahasiswa = Mahasiswa::with('berkas')->where('id_mahasiswa', Auth::user()->id_mahasiswa)->firstOrFail();

        return view('content.mahasiswa.berkas.form', [
            'mahasiswa' => $mahasiswa,
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
        ]);
    }

    // Simpan atau update berkas yang diupload
    public function upload(Request $request)
    {
        $request->validate([
        'kk' => 'nullable|file|mimes:pdf|max:5120',
        'akte_kelahiran' => 'nullable|file|mimes:pdf|max:5120',
        'ijasah' => 'nullable|file|mimes:pdf|max:5120',
    ]);

        $idMahasiswa = Auth::user()->id_mahasiswa;
        $berkas = BerkasMahasiswa::firstOrNew(['id_mahasiswa' => $idMahasiswa]);

        foreach (['kk', 'akte_kelahiran', 'ijasah'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = $field . '_' . time() . '.' . $file->getClientOriginalExtension();

                // Hapus file lama
                if ($berkas->$field) {
                    Storage::disk('public')->delete("berkas/{$field}/" . $berkas->$field);
                }

                // Simpan file baru
                $file->storeAs("berkas/{$field}", $filename, 'public');

                $berkas->$field = $filename;
            }
        }

        $berkas->id_mahasiswa = $idMahasiswa;
        $berkas->save();

        return back()->with('success', 'Berkas berhasil diupload.');
    }

    // Hapus salah satu file berkas
    public function hapus($field)
    {
        $idMahasiswa = Auth::user()->id_mahasiswa;

        // Validasi nama field agar hanya bisa hapus field yang diizinkan
        if (!in_array($field, ['kk', 'akte_kelahiran', 'ijasah'])) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $berkas = BerkasMahasiswa::where('id_mahasiswa', $idMahasiswa)->first();

        if ($berkas && $berkas->$field) {
            // Hapus file fisik
            Storage::disk('public')->delete("berkas/{$field}/" . $berkas->$field);

            // Set field menjadi null di DB
            $berkas->$field = null;
            $berkas->save();
        }

        return back()->with('success', 'Berkas berhasil dihapus.');
    }
}
