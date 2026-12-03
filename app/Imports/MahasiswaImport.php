<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\Auth;
use App\Models\Prodi;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Validation\ValidationException;

class MahasiswaImport implements OnEachRow, WithHeadingRow
{
    public function onRow(Row $row)
    {
        $data = $row->toArray();

        // Validasi minimal kolom wajib
        if (!isset($data['nim'], $data['nama_mahasiswa'], $data['no_telepon'], $data['tahun_masuk'], $data['password'], $data['nama_prodi'])) {
            throw ValidationException::withMessages([
                'row' => "Baris {$row->getIndex()}: Kolom tidak lengkap.",
            ]);
        }

        // Cari id_prodi berdasarkan nama_prodi dari Excel
        $prodi = Prodi::where('nama_prodi', $data['nama_prodi'])->first();

        if (!$prodi) {
            throw ValidationException::withMessages([
                'row' => "Baris {$row->getIndex()}: Nama prodi '{$data['nama_prodi']}' tidak ditemukan.",
            ]);
        }

        // Cek duplikat NIM atau Email
        $nimExists = Mahasiswa::where('nim', $data['nim'])->exists();

        if ($nimExists) {
            throw ValidationException::withMessages([
                'row' => "Baris {$row->getIndex()}: NIM sudah digunakan.",
            ]);
        }

        // Simpan Mahasiswa
        $mahasiswa = Mahasiswa::create([
            'nim' => $data['nim'],
            'nama_mahasiswa' => $data['nama_mahasiswa'],
            'no_telepon' => $data['no_telepon'],
            'id_prodi' => $prodi->id_prodi,
            'tahun_masuk' => $data['tahun_masuk'],
        ]);

        // Simpan ke tabel auth
        Auth::create([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'password' => Hash::make($data['password']),
            'role' => 'mahasiswa',
        ]);
    }
}
