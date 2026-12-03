<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\FilePublik;
use Illuminate\Support\Facades\Storage;

class PanduanController extends Controller
{
    public function pkl()
    {
        return $this->show('pkl');
    }

    public function ta()
    {
        return $this->show('ta');
    }

    public function filePkl()
    {
        return $this->stream('pkl');
    }

    public function fileTa()
    {
        return $this->stream('ta');
    }

    private function show(string $jenis)
    {
        $panduan = $this->findGuide($jenis);
        $isPanduanGabungan = $panduan && $panduan->type === 'panduan';

        return view('content.mahasiswa.panduan.index', [
            'role' => 'mahasiswa',
            'name' => auth()->user()->mahasiswa->nama_mahasiswa,
            'jenis' => $jenis,
            'panduan' => $panduan,
            'isPanduanGabungan' => $isPanduanGabungan,
            'fileRoute' => route('mahasiswa.panduan-' . $jenis . '.file'),
        ]);
    }

    private function stream(string $jenis)
    {
        $panduan = $this->findGuide($jenis);
        abort_unless($panduan, 404, 'Panduan belum diunggah.');

        foreach (['public', 'local'] as $disk) {
            $storage = Storage::disk($disk);
            if ($storage->exists($panduan->file_path)) {
                return response()->file($storage->path($panduan->file_path), [
                    'Content-Type' => 'application/pdf',
                ]);
            }
        }

        abort(404, 'File panduan tidak ditemukan.');
    }

    private function findGuide(string $jenis): ?FilePublik
    {
        $panduan = FilePublik::where('type', 'panduan_' . $jenis)->latest()->first();

        return $panduan ?: FilePublik::where('type', 'panduan')->latest()->first();
    }
}
