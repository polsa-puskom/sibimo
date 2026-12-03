<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\SkalaNilaiSidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SkalaNilaiSidangController extends Controller
{
    public function index()
    {
        $pegawai = Auth::user()->pegawai;
        $ranges = collect(old(
            'ranges',
            SkalaNilaiSidang::query()->orderByDesc('nilai_min')->get()->toArray()
        ));

        return view('content.akademik.skala-nilai-sidang.index', [
            'ranges' => $ranges,
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'ranges' => 'required|array|min:2|max:20',
            'ranges.*.nilai_min' => 'required|numeric|between:0,100',
            'ranges.*.nilai_huruf' => 'required|string|max:10',
            'ranges.*.keterangan' => 'required|in:lulus,ujian ulang',
        ]);

        $ranges = collect($validated['ranges']);
        $thresholds = $ranges->map(fn($range) => number_format((float) $range['nilai_min'], 2, '.', ''));
        $grades = $ranges->map(fn($range) => strtolower(trim($range['nilai_huruf'])));

        if (!$thresholds->contains('0.00')) {
            throw ValidationException::withMessages([
                'ranges' => 'Rentang nilai harus dimulai dari batas minimum 0.',
            ]);
        }

        if ($thresholds->unique()->count() !== $thresholds->count()) {
            throw ValidationException::withMessages([
                'ranges' => 'Setiap rentang harus memiliki batas minimum yang berbeda.',
            ]);
        }

        if ($grades->unique()->count() !== $grades->count()) {
            throw ValidationException::withMessages([
                'ranges' => 'Setiap rentang harus memiliki nilai huruf yang berbeda.',
            ]);
        }

        DB::transaction(function () use ($ranges) {
            SkalaNilaiSidang::query()->delete();

            foreach ($ranges as $range) {
                SkalaNilaiSidang::create([
                    'nilai_min' => number_format((float) $range['nilai_min'], 2, '.', ''),
                    'nilai_huruf' => trim($range['nilai_huruf']),
                    'keterangan' => $range['keterangan'],
                ]);
            }
        });

        return redirect()
            ->route('akademik.skala-nilai-sidang.index')
            ->with('success', 'Pengaturan rentang nilai berhasil disimpan.');
    }
}
