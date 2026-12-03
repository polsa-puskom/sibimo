<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PersyaratanTA;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SyaratTAController extends Controller
{
    public function index()
    {
        $auth = Auth::user();
        $mahasiswa = $auth->mahasiswa;
        $data = PersyaratanTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->first();
        return view('content.mahasiswa.syaratta.index', [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
            'data' => $data,
            'mahasiswa' => $mahasiswa
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'krs' => 'required|file|mimes:jpeg,jpg,pdf|max:10048',
            'form_distribusi' => 'required|file|mimes:jpeg,jpg,pdf|max:10048',
            'lembar_bimbingan_pkl' => 'required|file|mimes:jpeg,jpg,pdf|max:10048',
            'lembar_persetujuan_pkl' => 'required|file|mimes:jpeg,jpg,pdf|max:10048',
            'pengesahan_pkl' => 'required|file|mimes:jpeg,jpg,pdf|max:10048',
        ]);

        $auth = Auth::user();
        $mahasiswa = Mahasiswa::where('id_mahasiswa', $auth->id_mahasiswa)->first();

        // Cek apakah mahasiswa sudah pernah mengunggah
        $existing = PersyaratanTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->first();
        if ($existing) {
            return back()->with('error', 'Kamu sudah mengunggah persyaratan TA dan tidak bisa mengirim ulang.');
        }

        $nim = $mahasiswa->nim ?? Str::slug($mahasiswa->nama_mahasiswa);

        // Simpan file baru
        $krsName = 'krs_' . $nim . '.' . $request->file('krs')->getClientOriginalExtension();
        $formDistribusiName = 'form_distribusi_' . $nim . '.' . $request->file('form_distribusi')->getClientOriginalExtension();
        $lembarName = 'lembar_bimbingan_' . $nim . '.' . $request->file('lembar_bimbingan_pkl')->getClientOriginalExtension();
        $persetujuanName = 'lembar_persetujuan_pkl_' . $nim . '.' . $request->file('lembar_persetujuan_pkl')->getClientOriginalExtension();
        $pengesahanName = 'pengesahan_pkl_' . $nim . '.' . $request->file('pengesahan_pkl')->getClientOriginalExtension();

        Storage::disk('public')->putFileAs('syarat-ta/krs', $request->file('krs'), basename($krsName));
        Storage::disk('public')->putFileAs('syarat-ta/lembar-distribusi', $request->file('form_distribusi'), basename($formDistribusiName));
        Storage::disk('public')->putFileAs('syarat-ta/lembar-bimbingan', $request->file('lembar_bimbingan_pkl'), basename($lembarName));
        Storage::disk('public')->putFileAs('syarat-ta/lembar-persetujuan-pkl', $request->file('lembar_persetujuan_pkl'), basename($persetujuanName));
        Storage::disk('public')->putFileAs('syarat-ta/pengesahan-pkl', $request->file('pengesahan_pkl'), basename($pengesahanName));

        PersyaratanTA::create([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'krs' => $krsName,
            'form_distribusi' => $formDistribusiName,
            'lembar_bimbingan_pkl' => $lembarName,
            'lembar_persetujuan_pkl' => $persetujuanName,
            'pengesahan_pkl' => $pengesahanName,
        ]);

        return back()->with('success', 'Persyaratan TA berhasil dikirim!');
    }

}
