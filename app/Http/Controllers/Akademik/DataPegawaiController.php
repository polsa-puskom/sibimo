<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Auth;
use Illuminate\Support\Facades\Auth as AuthFacade;
use Illuminate\Support\Facades\Hash;

class DataPegawaiController extends Controller
{
    public function editdatapegawai($id)
    {
        // Ambil data dosen berdasarkan email login
        $pegawai = Pegawai::where('id_pegawai', $id)->firstOrFail();


        return view('content.akademik.profil.edit', compact('pegawai'), [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
        ]);
    }

    public function updatedatapegawai(Request $request, $id)
    {
        // Validasi input dengan pesan custom
        $request->validate([
            'nip' => 'required|digits:10|unique:pegawai,nip,' . $id . ',id_pegawai',
            'nama_pegawai' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:200',
            'email' => 'required|email|max:100|unique:pegawai,email,' . $id . ',id_pegawai',
            'password' => 'nullable|confirmed|min:6',
        ], [
            'nip.unique' => 'NIP sudah ada, tolong periksa kembali.',
            'email.unique' => 'Email sudah digunakan, tolong gunakan email lain.',
        ]);

        // Ambil data pegawai
        $pegawai = Pegawai::where('id_pegawai', $id)->firstOrFail();

        // Update data
        $pegawai->update([
            'nip' => $request->nip,
            'nama_pegawai' => $request->nama_pegawai,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            // Cari record auth berdasarkan id_pegawai
            $auth = Auth::where('id_pegawai', $id)->first();
            if ($auth) {
                $auth->update([
                    'password' => Hash::make($request->password)
                ]);
            }
        }

        return redirect()->route('akademik.data-pegawai.edit', ['id' => $pegawai->id_pegawai])
            ->with('success', 'Data berhasil diperbarui.');
    }
}
