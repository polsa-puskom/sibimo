<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Dosen;
use Illuminate\View\View;
use App\Models\AksesBimbinganManual;
use App\Models\KontrolBimbingan;
use App\Models\Mahasiswa;
use App\Models\PengajuanPKL;
use App\Models\PengajuanTA;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        $auth = Auth::user();          // Ambil data dari tabel auth
        $dosen = $auth->dosen;         // Ambil relasi ke tabel admin
        $idProdi = $dosen->kaprodi->id_prodi;
        $now = Carbon::now();

        // Pastikan data dosen ditemukan
        if (!$dosen) {
            abort(404, 'kaprodi tidak ditemukan');
        }
        // --- 1. Mahasiswa aktif dari GLOBAL: semua jenis_bimbingan ---
        $tahunAktifGlobal = KontrolBimbingan::where('status_akses', true)
            ->where('id_prodi', $idProdi)
            ->where('tanggal_mulai', '<=', $now)
            ->where('tanggal_selesai', '>=', $now)
            ->pluck('tahun_masuk');
        info('tahun aktif global', $tahunAktifGlobal->toArray());   // ← debug

        $mahasiswaGlobal = Mahasiswa::where('id_prodi', $idProdi)
            ->whereIn('tahun_masuk', $tahunAktifGlobal)
            ->pluck('id_mahasiswa');
        info('mhs global', $mahasiswaGlobal->toArray());

        // --- 2. Mahasiswa aktif dari MANUAL: semua jenis_bimbingan ---
        $mahasiswaManual = AksesBimbinganManual::whereHas('mahasiswa', fn($q) => $q->where('id_prodi', $idProdi))
            ->pluck('id_mahasiswa');
        info('mhs manual', $mahasiswaManual->toArray());

        // Gabungkan untuk final mahasiswa aktif
        $idMahasiswaAktif = $mahasiswaGlobal->merge($mahasiswaManual)->unique();

        // --- 3. Mahasiswa bimbingan aktif (card pertama) ---
        $jumlahMahasiswaAktif = $idMahasiswaAktif->count();

        // --- 4. Pengajuan PKL (berdasarkan jenis_bimbingan = 'pkl') ---
        $tahunPKL = KontrolBimbingan::where('status_akses', true)
            ->where('id_prodi', $idProdi)
            ->where('jenis_bimbingan', 'pkl')
            ->where('tanggal_mulai', '<=', $now)
            ->where('tanggal_selesai', '>=', $now)
            ->pluck('tahun_masuk');

        $mahasiswaGlobalPKL = Mahasiswa::where('id_prodi', $idProdi)
            ->whereIn('tahun_masuk', $tahunPKL)
            ->pluck('id_mahasiswa');

        $mahasiswaManualPKL = AksesBimbinganManual::where('jenis_bimbingan', 'pkl')
            ->whereHas('mahasiswa', fn($q) => $q->where('id_prodi', $idProdi))
            ->pluck('id_mahasiswa');

        $idMahasiswaPKL = $mahasiswaGlobalPKL->merge($mahasiswaManualPKL)->unique();

        $jumlahPengajuanPKL = PengajuanPKL::whereIn('id_mahasiswa', $idMahasiswaPKL)->count();

        // --- 5. Pengajuan TA (berdasarkan jenis_bimbingan = 'ta') ---
        $tahunTA = KontrolBimbingan::where('status_akses', true)
            ->where('id_prodi', $idProdi)
            ->where('jenis_bimbingan', 'ta')
            ->where('tanggal_mulai', '<=', $now)
            ->where('tanggal_selesai', '>=', $now)
            ->pluck('tahun_masuk');

        $mahasiswaGlobalTA = Mahasiswa::where('id_prodi', $idProdi)
            ->whereIn('tahun_masuk', $tahunTA)
            ->pluck('id_mahasiswa');

        $mahasiswaManualTA = AksesBimbinganManual::where('jenis_bimbingan', 'ta')
            ->whereHas('mahasiswa', fn($q) => $q->where('id_prodi', $idProdi))
            ->pluck('id_mahasiswa');

        $idMahasiswaTA = $mahasiswaGlobalTA->merge($mahasiswaManualTA)->unique();

        $jumlahPengajuanTA = PengajuanTA::whereIn('id_mahasiswa', $idMahasiswaTA)->count();

        return view('content.kaprodi.dashboard', [
            'role' => 'kaprodi',
            'name' => $dosen->nama,
            'dosenLogin' => $dosen,
            'jumlahMahasiswaAktif' => $jumlahMahasiswaAktif,
            'jumlahPengajuanPKL' => $jumlahPengajuanPKL,
            'jumlahPengajuanTA' => $jumlahPengajuanTA
        ]);
    }
}
