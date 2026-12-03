<?php

namespace App\Http\Controllers\Perpustakaan;

use App\Http\Controllers\Controller;
use App\Models\DistribusiPKL;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $auth = Auth::user();          // Ambil data dari tabel auth
        $pegawai = $auth->pegawai;         // Ambil relasi ke tabel admin

        if (!$pegawai) {
            abort(404, 'Pegawai tidak ditemukan');
        }

        // Hitung jumlah mahasiswa aktif dari hasil final
        $jumlahMahasiswa = Mahasiswa::count();

        // Hitung jumlah mahasiswa aktif dari hasil final
        $jumlahDistribusi = DistribusiPKL::count();
        return view('content.perpustakaan.dashboard', [
            'role' => 'perpustakaan',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
            'jumlahMahasiswa' => $jumlahMahasiswa,
            'jumlahDistribusi' => $jumlahDistribusi
        ]);
    }
}
