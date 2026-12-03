<?php

namespace App\Http\Controllers\Akademik;

use App\Exports\RekapUjianSidangExport;
use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class RekapUjianSidangController extends Controller
{
    public function index()
    {
        $pegawai = Auth::user()->pegawai;

        return view('content.akademik.rekap-ujian-sidang.index', [
            'dosenList' => $this->rekapDosen(),
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
        ]);
    }

    public function export()
    {
        return Excel::download(
            new RekapUjianSidangExport($this->rekapDosen()),
            'rekap-ujian-sidang-ta.xlsx'
        );
    }

    private function rekapDosen()
    {
        return Dosen::query()
            ->withCount([
                'Pembimbing as jumlah_pembimbing',
                'Penguji as jumlah_penguji',
                'Ketua as jumlah_ketua',
            ])
            ->orderBy('nama')
            ->get();
    }
}
