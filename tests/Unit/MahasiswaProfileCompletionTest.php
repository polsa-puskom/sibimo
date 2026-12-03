<?php

namespace Tests\Unit;

use App\Models\Mahasiswa;
use PHPUnit\Framework\TestCase;

class MahasiswaProfileCompletionTest extends TestCase
{
    public function test_empty_profile_reports_missing_fields_for_pkl_card(): void
    {
        $mahasiswa = new Mahasiswa();

        $missingFields = $mahasiswa->missingProfileFieldsForPklCard();

        $this->assertContains('Nama', $missingFields);
        $this->assertContains('NIM', $missingFields);
        $this->assertContains('Program Studi', $missingFields);
        $this->assertContains('Nama Ayah', $missingFields);
    }

    public function test_complete_profile_has_no_missing_fields_for_pkl_card(): void
    {
        $mahasiswa = (new Mahasiswa())->forceFill([
            'nama_mahasiswa' => 'Mahasiswa Test',
            'nim' => '12345678',
            'id_prodi' => 1,
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'email' => 'test@example.com',
            'no_telepon' => '08123456789',
            'kelas' => 'A',
            'nisn' => '1234567890',
            'asal_slta' => 'SMA Test',
            'jurusan_slta' => 'IPA',
            'alamat_slta' => 'Alamat SMA',
            'nik' => '1234567890123456',
            'rt' => 1,
            'rw' => 1,
            'dusun' => 'Dusun Test',
            'kelurahan' => 'Kelurahan Test',
            'kode_pos' => '54321',
            'alamat_lengkap' => 'Alamat lengkap',
            'tempat_lahir' => 'Purworejo',
            'tanggal_lahir' => '2000-01-01',
            'nama_ayah' => 'Ayah Test',
            'tanggal_lahir_ayah' => '1970-01-01',
            'nik_ayah' => '1234567890123456',
            'pekerjaan_ayah' => 'Wiraswasta',
            'nama_ibu_kandung' => 'Ibu Test',
            'tanggal_lahir_ibu' => '1975-01-01',
            'nik_ibu' => '6543210987654321',
            'pekerjaan_ibu' => 'Ibu Rumah Tangga',
        ]);

        $this->assertSame([], $mahasiswa->missingProfileFieldsForPklCard());
    }
}
