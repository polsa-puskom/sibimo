<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Auth;
use Illuminate\Support\Facades\Auth as AuthFacade;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DataMahasiswaController extends Controller
{
    public function editdatamahasiswa($id)
    {
        // Ambil data mahasiswa berdasarkan email login
        $mahasiswa = Mahasiswa::with('prodi')->where('id_mahasiswa', $id)->firstOrFail();
        return view('content.mahasiswa.profil.edit', [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
            'mahasiswa' => $mahasiswa,
        ]);

    }

    public function updatedatamahasiswa(Request $request, $id)
    {
        // Validasi input dengan pesan custom
        $request->validate([
            'nim' => 'nullable|string|digits:8|unique:mahasiswa,nim,' . $id . ',id_mahasiswa',
            'nama_mahasiswa' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|in:L,P',
            'email' => 'nullable|email|max:255|unique:mahasiswa,email,' . $id . ',id_mahasiswa',
            'no_telepon' => 'nullable|digits_between:11,13,',
            'agama' => ['nullable', Rule::in(['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'])],
            'kelas' => 'nullable|string|max:10',
            'nisn' => 'nullable|digits:10|unique:mahasiswa,nisn,' . $id . ',id_mahasiswa',
            'asal_slta' => 'nullable|string|max:100',
            'jurusan_slta' => 'nullable|string|max:80',
            'alamat_slta' => 'nullable|string|max:250',
            'nik' => 'nullable|digits:16|unique:mahasiswa,nik,' . $id . ',id_mahasiswa',
            'rt' => 'nullable|numeric|digits_between:1,2',
            'rw' => 'nullable|numeric|digits_between:1,2',
            'dusun' => 'nullable|string|max:60',
            'kelurahan' => 'nullable|string|max:60',
            'kode_pos' => 'nullable|digits:5',
            'alamat_lengkap' => 'nullable|string|max:250',
            'tempat_lahir' => 'nullable|string|max:32',
            'tanggal_lahir' => 'nullable|date',
            'nama_ayah' => 'nullable|string|max:100',
            'tanggal_lahir_ayah' => 'nullable|date',
            'nik_ayah' => 'nullable|digits:16|unique:mahasiswa,nik_ayah,' . $id . ',id_mahasiswa',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'nama_ibu_kandung' => 'nullable|string|max:100',
            'tanggal_lahir_ibu' => 'nullable|date',
            'nik_ibu' => 'nullable|digits:16|unique:mahasiswa,nik_ibu,' . $id . ',id_mahasiswa',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'password' => 'nullable|confirmed|min:8',
        ], [
            'nisn.unique' => 'NISN sudah ada, tolong periksa kembali.',
            'nik.unique' => 'NIK sudah ada, tolong periksa kembali.',
            'nik_ayah.unique' => 'NIK ayah sudah ada, tolong periksa kembali.',
            'nik_ibu.unique' => 'NIK ibu sudah ada, tolong periksa kembali.',
            'email.unique' => 'Email sudah terdaftar.',
            'nim.unique' => 'NIM sudah ada, tolong periksa kembali.',
        ]);

        // Ambil data mahasiswa
        $mahasiswa = Mahasiswa::where('id_mahasiswa', $id)->firstOrFail();

        // Update data
        $mahasiswa->update([
            'nim' => $request->nim,
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'jenis_kelamin' => $request->jenis_kelamin,
            'email' => $request->email,
            'agama' => $request->agama,
            'alamat_lengkap' => $request->alamat_lengkap,
            'asal_slta' => $request->asal_slta,
            'jurusan_slta' => $request->jurusan_slta,
            'alamat_slta' => $request->alamat_slta,
            'no_telepon' => $request->no_telepon,
            'kelas' => $request->kelas,
            'nisn' => $request->nisn,
            'nik' => $request->nik,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'dusun' => $request->dusun,
            'kelurahan' => $request->kelurahan,
            'kode_pos' => $request->kode_pos,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'nama_ayah' => $request->nama_ayah,
            'tanggal_lahir_ayah' => $request->tanggal_lahir_ayah,
            'nik_ayah' => $request->nik_ayah,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'nama_ibu_kandung' => $request->nama_ibu_kandung,
            'tanggal_lahir_ibu' => $request->tanggal_lahir_ibu,
            'nik_ibu' => $request->nik_ibu,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
        ]);

        if ($request->filled('password')) {
            // Cari record auth berdasarkan id_mahasiswa
            $auth = Auth::where('id_mahasiswa', $id)->first();

            if ($auth) {
                $auth->update([
                    'password' => Hash::make($request->password)
                ]);
            }
        }


        return redirect()->route('mahasiswa.data-mahasiswa.edit', ['id' => $mahasiswa->id_mahasiswa])
            ->with('success', 'Data berhasil diperbarui.');
    }
}
