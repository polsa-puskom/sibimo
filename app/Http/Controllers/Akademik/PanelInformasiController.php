<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FilePublik;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class PanelInformasiController extends Controller
{
    public function index()
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        $informasi = FilePublik::where('type', 'informasi')->latest()->first();
        $panduanTa = FilePublik::where('type', 'panduan_ta')->latest()->first();
        $panduanPkl = FilePublik::where('type', 'panduan_pkl')->latest()->first();
        $panduanGabungan = FilePublik::where('type', 'panduan')->latest()->first();

        return view('content.akademik.panelinfo.index', [
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
            'informasi' => $informasi,
            'panduanTa' => $panduanTa,
            'panduanPkl' => $panduanPkl,
            'panduanGabungan' => $panduanGabungan,
        ]);
    }

    public function upload(Request $request, $type)
    {
        abort_unless(in_array($type, ['informasi', 'panduan_ta', 'panduan_pkl'], true), 404);

        $maxSize = $type === 'informasi' ? 2048 : 10240;
        $fileTypes = $type === 'informasi' ? 'jpg,jpeg' : 'pdf';
        $request->validate([
            'file' => "required|file|mimes:{$fileTypes}|max:{$maxSize}",
        ]);

        $extension = $type === 'informasi' ? 'jpg' : 'pdf';
        $filename = $type . '-file.' . $extension;
        $directory = "uploads/akademik/$type";
        $path = "{$directory}/{$filename}";
        $disk = Storage::disk('public');

        $existing = FilePublik::where('type', $type)->latest()->first();
        if (!$disk->putFileAs($directory, $request->file('file'), $filename)) {
            throw new RuntimeException('Gagal menyimpan file pada penyimpanan publik.');
        }

        if ($existing) {
            $existing->update(['file_path' => $path]);
        } else {
            FilePublik::create([
                'type' => $type,
                'file_path' => $path,
            ]);
        }

        return back()->with('success', 'File berhasil diunggah.');
    }
}
