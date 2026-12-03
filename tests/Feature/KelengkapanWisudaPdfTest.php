<?php

namespace Tests\Feature;

use Tests\TestCase;

class KelengkapanWisudaPdfTest extends TestCase
{
    public function test_candidate_label_contains_student_details(): void
    {
        $mahasiswa = (object) [
            'nama_mahasiswa' => 'Nadia Contoh',
            'nim' => '12345678',
            'no_telepon' => '081234567890',
            'prodi' => (object) ['nama_prodi' => 'Teknologi Rekayasa Perangkat Lunak'],
        ];

        $html = view('content.mahasiswa.DokumenPendaftaranWisuda.kelengkapan-wisuda', [
            'mahasiswa' => $mahasiswa,
            'tahunLulus' => '2026',
        ])->render();

        $this->assertStringContainsString('Nadia Contoh', $html);
        $this->assertStringContainsString('12345678', $html);
        $this->assertStringContainsString('Teknologi Rekayasa Perangkat Lunak', $html);
        $this->assertStringContainsString('2026', $html);
        $this->assertStringContainsString('081234567890', $html);
    }
}
