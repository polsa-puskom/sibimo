<?php

namespace Tests\Unit;

use App\Exports\DaftarWisudawanExport;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class DaftarWisudawanExportTest extends TestCase
{
    public function test_export_maps_wisudawan_fields_and_numbers_rows(): void
    {
        $export = new DaftarWisudawanExport(new Collection());
        $wisudawan = (object) [
            'nim' => '20260001',
            'nama_mahasiswa' => 'Nadia Contoh',
            'nama_prodi' => 'Teknologi Rekayasa Perangkat Lunak',
            'judul_laporan' => 'Sistem Informasi Akademik',
            'tanggal_sidang' => '2026-11-26',
            'file_lembar_pengesahan' => 'path/pengesahan.pdf',
            'file_lembar_persetujuan' => null,
        ];

        $this->assertSame(
            ['No', 'NIM', 'NAMA', 'Prodi', 'Judul TA', 'Tanggal Sidang', 'Lembar Pengesahan', 'Lembar Persetujuan'],
            $export->headings()
        );
        $this->assertSame(
            [1, '20260001', 'Nadia Contoh', 'Teknologi Rekayasa Perangkat Lunak', 'Sistem Informasi Akademik', '26/11/2026', 'Sudah diunggah', 'Belum diunggah'],
            $export->map($wisudawan)
        );
        $this->assertSame(2, $export->map($wisudawan)[0]);
    }
}
