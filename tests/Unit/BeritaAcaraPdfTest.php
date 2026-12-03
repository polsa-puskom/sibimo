<?php

namespace Tests\Unit;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PenilaianSidang;
use App\Models\PengajuanTA;
use App\Models\Prodi;
use App\Models\RuangSidang;
use App\Models\Sidang;
use App\Models\SlotWaktuSidang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Tests\TestCase;

class BeritaAcaraPdfTest extends TestCase
{
    public function test_berita_acara_uses_room_name_and_fits_one_page(): void
    {
        $mahasiswa = new Mahasiswa([
            'nama_mahasiswa' => 'Mahasiswa Contoh',
            'nim' => '12345678',
        ]);
        $mahasiswa->setRelation('prodi', new Prodi(['nama_prodi' => 'Teknik Informatika']));
        $mahasiswa->setRelation('pengajuanTA', new Collection([
            new PengajuanTA(['judul_laporan' => 'Sistem Informasi Akademik']),
        ]));

        $sidang = new Sidang(['tanggal_sidang' => '2026-11-30']);
        $sidang->setRelation('mahasiswa', $mahasiswa);
        $sidang->setRelation('ruang', new RuangSidang(['nama_ruang' => 'LS1']));
        $sidang->setRelation('slotWaktu', new SlotWaktuSidang([
            'jam_mulai' => '19:00',
            'jam_selesai' => '20:30',
        ]));

        $penilaians = new Collection();
        foreach (['ketua', 'penguji', 'pembimbing'] as $role) {
            $penilaian = new PenilaianSidang([
                'peran' => $role,
                'sistematika' => 80,
                'penguasaan' => 80,
                'kelayakan' => 80,
                'tingkat_kesulitan' => 80,
                'penyajian' => 80,
                'kedisiplinan' => 80,
                'etika' => 80,
                'keuletan' => 80,
                'penguasaan_materi' => 80,
                'nilai_akhir' => $role === 'ketua' ? 80 : null,
                'nilai_huruf' => $role === 'ketua' ? 'A' : null,
                'keterangan' => $role === 'ketua' ? 'lulus' : null,
                'revisi' => false,
            ]);
            $penilaian->setRelation('dosen', new Dosen(['nama' => 'Dosen ' . ucfirst($role)]));
            $penilaians->push($penilaian);
        }
        $sidang->setRelation('penilaianSidang', $penilaians);

        $html = view('content.akademik.hasilujian.berita_acara_download', [
            'sidang' => $sidang,
            'penilaians' => $penilaians,
        ])->render();

        $pdf = Pdf::loadView('content.akademik.hasilujian.berita_acara_download', [
            'sidang' => $sidang,
            'penilaians' => $penilaians,
        ])->setPaper('a4', 'portrait');
        $pdf->output();

        $this->assertStringContainsString('di Ruang LS1', $html);
        $this->assertStringNotContainsString('"nama_ruang":"LS1"', $html);
        $this->assertSame(1, $pdf->getDomPDF()->getCanvas()->get_page_count());
    }
}
