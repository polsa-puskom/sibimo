<?php

namespace App\Imports;

use App\Models\Dosen;
use App\Models\Auth;
use App\Models\DosenRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DosenImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $allowedRoles = ['kaprodi', 'dospem', 'direktur'];
        $email = strtolower(trim($row['email']));
        $roles = explode(',', strtolower($row['role']));

        // Validasi semua role
        foreach ($roles as $role) {
            if (!in_array(trim($role), $allowedRoles)) {
                throw ValidationException::withMessages([
                    'role' => "Role '{$role}' tidak valid. Gunakan hanya: kaprodi, dospem, atau direktur."
                ]);
            }
        }

        // Cek apakah dosen sudah ada
        $dosen = Dosen::where('email', $email)->first();

        if (! $dosen) {
            $dosen = Dosen::create([
                'nuptk' => $row['nuptk'],
                'nama' => $row['nama'],
                'email' => $email,
                'no_telepon' => $row['no_telepon'],
            ]);

            Auth::create([
                'id_dosen' => $dosen->id_dosen,
                'password' => Hash::make($row['password']),
            ]);
        }

        // Tambahkan role satu per satu jika belum ada
        foreach ($roles as $role) {
            $role = trim($role);
            $exists = DosenRole::where('id_dosen', $dosen->id_dosen)
                                ->where('role', $role)
                                ->exists();

            if (! $exists) {
                DosenRole::create([
                    'id_dosen' => $dosen->id_dosen,
                    'role' => $role
                ]);
            }
        }

        return $dosen;
    }
}
