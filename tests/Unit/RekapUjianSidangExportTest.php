<?php

namespace Tests\Unit;

use App\Exports\RekapUjianSidangExport;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class RekapUjianSidangExportTest extends TestCase
{
    public function test_export_contains_requested_columns_and_role_counts(): void
    {
        $export = new RekapUjianSidangExport(new Collection());
        $dosen = (object) [
            'nama' => 'Dosen Contoh',
            'jumlah_pembimbing' => 2,
            'jumlah_penguji' => 3,
            'jumlah_ketua' => 1,
        ];

        $this->assertSame(
            ['No', 'Nama Dosen', 'Pembimbing', 'Penguji', 'Ketua Sidang'],
            $export->headings()
        );
        $this->assertSame(
            [1, 'Dosen Contoh', 2, 3, 1],
            $export->map($dosen)
        );
    }
}
