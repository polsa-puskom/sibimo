<?php

namespace App\Http\Controllers\Akademik;

use App\Exports\DaftarWisudawanExport;
use App\Http\Controllers\Controller;
use App\Models\RevisiTA;
use App\Models\Sidang;
use App\Services\WisudawanQuery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class DaftarWisudawanController extends Controller
{
    public function index(WisudawanQuery $wisudawanQuery)
    {
        $pegawai = Auth::user()->pegawai;
        $wisudawan = $wisudawanQuery->get();

        return view('content.akademik.daftar-wisudawan.index', [
            'wisudawanPerProdi' => $wisudawan->groupBy('nama_prodi'),
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
        ]);
    }

    public function export(WisudawanQuery $wisudawanQuery)
    {
        return Excel::download(
            new DaftarWisudawanExport($wisudawanQuery->get()),
            'daftar-wisudawan.xlsx'
        );
    }

    public function lihatBerkas(int $idMahasiswa, string $jenis)
    {
        $field = match ($jenis) {
            'lembar-pengesahan' => 'file_lembar_pengesahan',
            'lembar-persetujuan' => 'file_lembar_persetujuan',
            default => abort(404),
        };

        $sidang = Sidang::query()
            ->where('id_mahasiswa', $idMahasiswa)
            ->where('status', 'selesai')
            ->whereHas('penilaianSidang', fn ($query) => $query
                ->where('peran', 'ketua')
                ->where('revisi', true))
            ->latest('id_sidang')
            ->firstOrFail();

        $revisi = RevisiTA::where('id_sidang', $sidang->id_sidang)
            ->where('id_mahasiswa', $idMahasiswa)
            ->latest('id_revisi_ta')
            ->firstOrFail();

        abort_unless(
            $revisi->status_ketua === 'acc'
                && $revisi->status_penguji === 'acc'
                && $revisi->status_pembimbing === 'acc',
            404
        );

        $path = $revisi->{$field};
        abort_unless($path, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);

        $fullPath = $disk->path($path);
        $mimeType = $disk->mimeType($path);
        abort_unless(is_file($fullPath) && in_array($mimeType, ['application/pdf', 'image/jpeg'], true), 404);

        $namaFile = $jenis === 'lembar-pengesahan' ? 'Lembar_Pengesahan' : 'Lembar_Persetujuan';
        $extension = pathinfo($path, PATHINFO_EXTENSION);

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => "inline; filename=\"{$namaFile}.{$extension}\"",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
