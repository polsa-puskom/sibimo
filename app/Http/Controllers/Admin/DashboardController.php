<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Pegawai;


class DashboardController extends Controller
{
    public function index(): View
    {
        $auth = Auth::user();          // Ambil data dari tabel auth
        $admin = $auth->admin;         // Ambil relasi ke tabel admin


        // Hitung jumlah mahasiswa aktif dari hasil final
        $jumlahMahasiswa = Mahasiswa::count();

        // Dosen: total semua
        $jumlahDosen = Dosen::count();

        // Pegawai total
        $jumlahPegawai = Pegawai::count();
        return view('content.admin.dashboard', [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
            'jumlahMahasiswa' => $jumlahMahasiswa,
            'jumlahDosen' => $jumlahDosen,
            'jumlahPegawai' => $jumlahPegawai
        ]);
    }
}
