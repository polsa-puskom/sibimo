<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MultiAuthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Tambah admin
        $idAdmin = DB::table('admin')->insertGetId([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'alamat' => 'Jl. Admin',
            'no_hp' => '08111111111'
        ]);
        
         // Tambah mahasiswa
        $idMahasiswa = DB::table('mahasiswa')->insertGetId([
            'nama_mahasiswa' => 'Bekti Agung Nugroho',
            'nim' => '32221001',
            'no_telepon' => '08999711295',
            'email' => 'bekti@example.com',
            'created_at' => now(),
            'updated_at' => now()
        ]);
         // Tambah mahasiswa
        $idDosen1 = DB::table('dosen')->insertGetId([
            'nama' => 'Damar Eko Cahyono',
            'no_telepon' => '08999711295',
            'email' => 'damar@example.com',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $idDosen2 = DB::table('dosen')->insertGetId([
            'nama' => 'Abu Abdillah',
            'no_telepon' => '08999711295',
            'email' => 'abu@example.com',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $idDosen3 = DB::table('dosen')->insertGetId([
            'nama' => 'Supriyono',
            'no_telepon' => '08999711295',
            'email' => 'supriyono@example.com',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $idPegawai1 = DB::table('pegawai')->insertGetId([
            'nama_pegawai' => 'Kahfi',
            'no_telepon' => '08999711295',
            'email' => 'kahfi@example.com',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $idPegawai2 = DB::table('pegawai')->insertGetId([
            'nama_pegawai' => 'Rifai',
            'no_telepon' => '08999711295',
            'email' => 'rifai@example.com',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('auth')->insert([
            [
                'id_admin' => $idAdmin,
                'id_mahasiswa' => null,
                'id_dosen' => null,
                'id_pegawai' => null,
                'password' => Hash::make('admin123'),
                'role' => 'admin'
            ],
            [
                'id_admin' => null,
                'id_mahasiswa' => $idMahasiswa,
                'id_dosen' => null,
                'id_pegawai' => null,
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa'
            ],
            
            [
                'id_admin' => null,
                'id_mahasiswa' => null,
                'id_dosen' => $idDosen1,
                'id_pegawai' => null,
                'password' => Hash::make('dosen123'),
                'role' => 'dosen'
            ],
            
            [
                'id_admin' => null,
                'id_mahasiswa' => null,
                'id_dosen' => $idDosen2,
                'id_pegawai' => null,
                'password' => Hash::make('dosen123'),
                'role' => 'dosen'
            ],

            [
                'id_admin' => null,
                'id_mahasiswa' => null,
                'id_dosen' => $idDosen3,
                'id_pegawai' => null,
                'password' => Hash::make('dosen123'),
                'role' => 'dosen'
            ],

            [
                'id_admin' => null,
                'id_mahasiswa' => null,
                'id_dosen' => null,
                'id_pegawai' => $idPegawai1,
                'password' => Hash::make('akademik123'),
                'role' => 'akademik'
            ],
            [
                'id_admin' => null,
                'id_mahasiswa' => null,
                'id_dosen' => null,
                'id_pegawai' => $idPegawai2,
                'password' => Hash::make('perpus123'),
                'role' => 'perpustakaan'
            ]
        ]);

        DB::table('dosen_role')->insert([
            ['id_dosen' => $idDosen1, 'role' => 'kaprodi'],
            ['id_dosen' => $idDosen1, 'role' => 'dospem'],
            ['id_dosen' => $idDosen2, 'role' => 'dospem'],
            ['id_dosen' => $idDosen3, 'role' => 'direktur'],
            ['id_dosen' => $idDosen3, 'role' => 'dospem'],
        ]);
    }
}
