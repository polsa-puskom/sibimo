<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Auth;
use Illuminate\Support\Facades\Auth as AuthFacade;
use Illuminate\Support\Facades\Hash;

class DataDosenController extends Controller
{
    public function editdatadosen($id)
    {
        // Ambil data dosen berdasarkan email login
        $dosen = Dosen::where('id_dosen', $id)->firstOrFail();


        return view('content.kaprodi.profil.edit', [
            'role' => 'kaprodi',
            'name' => $dosen->nama,
            'dosen' => $dosen,
        ]);
    }

    public function updatedatadosen(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nuptk' => 'required|string|digits:16|unique:dosen,nuptk,' . $id . ',id_dosen',
            'nama' => 'required|string|max:100',
            'pembimbing_akademik' => 'required|in:Y,N',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telepon' => 'nullable|digits_between:11,13,',
            'agama' => 'nullable|string|max:20',
            'tgl_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:100',
            'email' => 'required|email|max:100|unique:dosen,email,' . $id . ',id_dosen',
            'password' => 'nullable|confirmed|min:6',
        ], [
            'nuptk.unique' => 'NUPTK sudah ada, tolong periksa kembali.',
            'email.unique' => 'Email sudah digunakan, tolong gunakan email lain.',
        ]);

        // Ambil data dosen berdasarkan email login
        $dosen = Dosen::where('id_dosen', $id)->firstOrFail();

        // Update data
        $dosen->update([
            'nuptk' => $request->nuptk,
            'nama' => $request->nama,
            'pembimbing_akademik' => $request->pembimbing_akademik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telepon' => $request->no_telepon,
            'agama' => $request->agama,
            'tgl_lahir' => $request->tgl_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            // Cari record auth berdasarkan id_dosen
            $auth = Auth::where('id_dosen', $id)->first();
            if ($auth) {
                $auth->update([
                    'password' => Hash::make($request->password)
                ]);
            }
        }

        return redirect()->route('kaprodi.data-dosen.edit', ['id' => $dosen->id_dosen])->with('success', 'Data berhasil diperbarui.');
    }
}
