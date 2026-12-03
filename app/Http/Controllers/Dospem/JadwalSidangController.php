<?php

namespace App\Http\Controllers\Dospem;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Sidang;

class JadwalSidangController extends Controller
{
    public function jadwalSidang(): View
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;

        if (!$dosen) {
            abort(403, 'Dosen tidak ditemukan');
        }

        // Ambil semua sidang yang melibatkan dosen sebagai pembimbing, ketua, atau penguji
        $jadwalSidang = Sidang::with(['mahasiswa.prodi', 'mahasiswa.pengajuanTA', 'slotWaktu'])
            ->where(function ($query) use ($dosen) {
                $query->where('id_dosen_pembimbing', $dosen->id_dosen)
                    ->orWhere('id_dosen_ketua', $dosen->id_dosen)
                    ->orWhere('id_dosen_penguji', $dosen->id_dosen);
            })
            ->where('status', 'dijadwalkan')
            ->orderBy('tanggal_sidang')
            ->get()
            ->sortBy(function ($sidang) {
                return $sidang->slotWaktu ? $sidang->slotWaktu->jam_mulai : '99:99';
            });

        return view('content.dospem.JadwalSIdang.index', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'dosen' => $dosen,
            'jadwalSidang' => $jadwalSidang
        ]);
    }
}
