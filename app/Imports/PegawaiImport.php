<?php

namespace App\Imports;

use App\Models\Pegawai;
use App\Models\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PegawaiImport implements ToModel,WithHeadingRow
{

    public function model(array $row)
    {
        $allowedRoles = ['akademik', 'perpustakaan'];

        if (!preg_match('/^\d{10}$/', (string) ($row['nip'] ?? ''))) {
            throw ValidationException::withMessages([
                'nip' => 'NIP harus terdiri dari 10 digit angka.'
            ]);
        }

        if (!in_array(strtolower($row['role']), $allowedRoles)) {
            throw ValidationException::withMessages([
                'role' => "Role '{$row['role']}' tidak valid. Gunakan hanya: akademik atau perpustakaan."
            ]);
        }
        $pegawai = Pegawai::create([
            'nip' => $row['nip'],
            'nama_pegawai' => $row['nama_pegawai'],
            'email' => $row['email'],
            'no_telepon' => $row['no_telepon'],
        ]);

        Auth::create([
            'id_pegawai' => $pegawai->id_pegawai,
            'password' => Hash::make($row['password']),
            'role' => strtolower($row['role'])
        ]);

        return $pegawai;
    }
}
