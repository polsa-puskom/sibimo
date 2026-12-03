<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Sidang;
use App\Models\PenilaianSidang;
use App\Models\RuangSidang;
use App\Models\SlotWaktuSidang;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class RekapUjianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek atau buat Ruang Sidang
        $ruang = RuangSidang::where('nama_ruang', 'A.1.1')->first();
        if (!$ruang) {
            $ruang = RuangSidang::create([
                'nama_ruang' => 'A.1.1',
            ]);
        }

        // Cek atau buat Slot Waktu Sidang
        $slot = SlotWaktuSidang::where('jam_mulai', '10:00:00')->first();
        if (!$slot) {
            $slot = SlotWaktuSidang::create([
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '11:30:00',
            ]);
        }

        // Cek atau buat Prodi Teknik Informatika
        $prodi = Prodi::where('nama_prodi', 'Teknik Informatika')->first();
        if (!$prodi) {
            $prodi = Prodi::create([
                'nama_prodi' => 'Teknik Informatika',
                'kode_prodi' => 'TI',
            ]);
        }

        // Cek atau buat Mahasiswa
        $mahasiswa = Mahasiswa::where('nim', '32221001')->first();
        if (!$mahasiswa) {
            $mahasiswa = Mahasiswa::create([
                'nim' => '32221001',
                'nama_mahasiswa' => 'Bekti Agung Nugroho',
                'id_prodi' => $prodi->id_prodi,
                'tahun_masuk' => 2022,
                'jenis_kelamin' => 'L',
            ]);
        }

        // Cek atau buat Dosen Ketua
        $dosenKetua = Dosen::where('nama', 'Damar Eko Cahyono')->first();
        if (!$dosenKetua) {
            $dosenKetua = Dosen::create([
                'nama' => 'Damar Eko Cahyono',
                'nuptk' => 'NUPTK001',
                'jenis_kelamin' => 'L',
            ]);
        }

        // Cek atau buat Dosen Penguji
        $dosenPenguji = Dosen::where('nama', 'Abu Abdillah')->first();
        if (!$dosenPenguji) {
            $dosenPenguji = Dosen::create([
                'nama' => 'Abu Abdillah',
                'nuptk' => 'NUPTK002',
                'jenis_kelamin' => 'L',
            ]);
        }

        // Cek atau buat Dosen Pembimbing
        $dosenPembimbing = Dosen::where('nama', 'Dosen Pembimbing Default')->first();
        if (!$dosenPembimbing) {
            $dosenPembimbing = Dosen::create([
                'nama' => 'Dosen Pembimbing Default',
                'nuptk' => 'NUPTK003',
                'jenis_kelamin' => 'L',
            ]);
        }

        // Cek atau buat Sidang
        $sidang = Sidang::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('id_dosen_ketua', $dosenKetua->id_dosen)
            ->first();

        if (!$sidang) {
            $sidang = Sidang::create([
                'id_mahasiswa' => $mahasiswa->id_mahasiswa,
                'id_dosen_pembimbing' => $dosenPembimbing->id_dosen,
                'id_dosen_ketua' => $dosenKetua->id_dosen,
                'id_dosen_penguji' => $dosenPenguji->id_dosen,
                'tanggal_sidang' => Carbon::now()->format('Y-m-d'),
                'id_ruang_sidang' => $ruang->id_ruang_sidang,
                'id_waktu_sidang' => $slot->id_waktu_sidang,
                'status' => 'selesai',
            ]);
        }

        // Cek atau buat PenilaianSidang untuk Ketua
        $penilaianKetua = PenilaianSidang::where('id_sidang', $sidang->id_sidang)
            ->where('id_dosen', $dosenKetua->id_dosen)
            ->where('peran', 'ketua')
            ->first();

        if (!$penilaianKetua) {
            PenilaianSidang::create([
                'id_sidang' => $sidang->id_sidang,
                'id_dosen' => $dosenKetua->id_dosen,
                'peran' => 'ketua',
                'status' => 'selesai',
                'sistematika' => 17,
                'penguasaan' => 17,
                'kelayakan' => 18,
                'tingkat_kesulitan' => 18,
                'penyajian' => 16,
                'nilai_akhir' => 86,
                'nilai_huruf' => 'A',
                'keterangan' => 'lulus',
                'revisi' => false,
            ]);
        }

        // Cek atau buat PenilaianSidang untuk Penguji
        $penilaianPenguji = PenilaianSidang::where('id_sidang', $sidang->id_sidang)
            ->where('id_dosen', $dosenPenguji->id_dosen)
            ->where('peran', 'penguji')
            ->first();

        if (!$penilaianPenguji) {
            PenilaianSidang::create([
                'id_sidang' => $sidang->id_sidang,
                'id_dosen' => $dosenPenguji->id_dosen,
                'peran' => 'penguji',
                'status' => 'selesai',
                'sistematika' => 18,
                'penguasaan' => 18,
                'kelayakan' => 17,
                'tingkat_kesulitan' => 18,
                'penyajian' => 17,
                'nilai_akhir' => 88,
                'nilai_huruf' => 'A',
                'keterangan' => 'lulus',
                'revisi' => false,
            ]);
        }

        // Cek atau buat PenilaianSidang untuk Pembimbing
        $penilaianPembimbing = PenilaianSidang::where('id_sidang', $sidang->id_sidang)
            ->where('id_dosen', $dosenPembimbing->id_dosen)
            ->where('peran', 'pembimbing')
            ->first();

        if (!$penilaianPembimbing) {
            PenilaianSidang::create([
                'id_sidang' => $sidang->id_sidang,
                'id_dosen' => $dosenPembimbing->id_dosen,
                'peran' => 'pembimbing',
                'status' => 'selesai',
                'kedisiplinan' => 18,
                'etika' => 18,
                'keuletan' => 17,
                'penguasaan_materi' => 17,
                'nilai_akhir' => 88,
                'nilai_huruf' => 'A',
                'keterangan' => 'lulus',
                'revisi' => false,
            ]);
        }

        $this->command->info('Data ujian untuk mahasiswa Bekti Agung Nugroho berhasil ditambahkan!');
    }
}
