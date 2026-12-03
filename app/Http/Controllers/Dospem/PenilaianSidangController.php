<?php

namespace App\Http\Controllers\Dospem;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sidang;
use App\Models\PenilaianSidang;
use App\Models\PengajuanTA;
use App\Models\SkalaNilaiSidang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PenilaianSidangController extends Controller
{
    public function index($id_sidang)
    {
        $dosen = Auth::user()->dosen;

        if (!$dosen) {
            abort(403, 'Dosen tidak ditemukan.');
        }

        $sidang = Sidang::with(['mahasiswa.prodi', 'slotWaktu'])->findOrFail($id_sidang);

        // 🔹 Cek apakah dosen ini terlibat
        if (
            !in_array($dosen->id_dosen, [
                $sidang->id_dosen_pembimbing,
                $sidang->id_dosen_ketua,
                $sidang->id_dosen_penguji,
            ])
        ) {
            abort(403, 'Anda tidak memiliki akses untuk menilai sidang ini.');
        }

        $slotWaktu = $sidang->slotWaktu;
        if (!$slotWaktu) {
            return redirect()->route('dospem.ujian-ta.jadwal')
                ->with('error', 'Slot waktu sidang tidak ditemukan.');
        }

        $waktuMulai = Carbon::parse($sidang->tanggal_sidang . ' ' . $slotWaktu->jam_mulai);
        $waktuSelesai = Carbon::parse($sidang->tanggal_sidang . ' ' . $slotWaktu->jam_selesai);
        $sekarang = Carbon::now();
        if ($sekarang->lt($waktuMulai) || $sekarang->gte($waktuSelesai)) {
            return redirect()->route('dospem.ujian-ta.jadwal')
                ->with('error', 'Penilaian sidang hanya dapat diakses selama jadwal ujian berlangsung.');
        }

        // 🔹 Tentukan peran dosen
        if ($sidang->id_dosen_pembimbing == $dosen->id_dosen) {
            $peran = 'pembimbing';
        } elseif ($sidang->id_dosen_ketua == $dosen->id_dosen) {
            $peran = 'ketua';
        } elseif ($sidang->id_dosen_penguji == $dosen->id_dosen) {
            $peran = 'penguji';
        } else {
            $peran = null;
        }

        $penilaianList = PenilaianSidang::where('id_sidang', $sidang->id_sidang)->get();
        $penilaian = $penilaianList->firstWhere('id_dosen', $dosen->id_dosen);
        $semuaPenilaiMenilai = $this->allRequiredAssessmentsSubmitted($sidang, $penilaianList);
        $semuaRekomendasiTerkirim = $this->allRetryRecommendationsSubmitted($penilaianList);
        $hasilFinal = $this->calculateFinalResult($sidang, $penilaianList);
        $penilaianKetua = $penilaianList->firstWhere('peran', 'ketua');
        $rekomendasiBerbeda = $semuaRekomendasiTerkirim
            && $this->retryRecommendationsDisagree($penilaianList);
        $perluKeputusanKetua = $rekomendasiBerbeda
            && $penilaianKetua
            && $penilaianKetua->keputusan_ujian_ulang === null;
        $keputusanAkhir = $this->finalExamOutcome($penilaianList, $hasilFinal, $semuaRekomendasiTerkirim);
        $perluPilihRevisi = $peran === 'ketua'
            && $penilaianKetua
            && $semuaPenilaiMenilai
            && $semuaRekomendasiTerkirim
            && $hasilFinal
            && $keputusanAkhir === 'lulus'
            && $penilaianKetua->revisi === null;
        $perluAturBatasRevisi = $peran === 'ketua'
            && $penilaianKetua
            && $semuaPenilaiMenilai
            && $semuaRekomendasiTerkirim
            && $hasilFinal
            && $keputusanAkhir === 'lulus'
            && $penilaianKetua->revisi === true
            && !$penilaianKetua->batas_revisi;
        $perluPilihRevisiJudul = $peran === 'ketua'
            && $penilaianKetua
            && $semuaPenilaiMenilai
            && $semuaRekomendasiTerkirim
            && $hasilFinal
            && $keputusanAkhir === 'lulus'
            && $penilaianKetua->revisi_judul === null;
        $perluIsiJudulBaru = $peran === 'ketua'
            && $penilaianKetua
            && $keputusanAkhir === 'lulus'
            && $penilaianKetua->revisi_judul === true
            && blank($penilaianKetua->judul_baru);
        $sudahMenilai = $penilaian !== null
            && $penilaian->rekomendasi_ujian_ulang !== null
            && !$perluPilihRevisi
            && !$perluAturBatasRevisi
            && !$perluPilihRevisiJudul
            && !$perluIsiJudulBaru;
        $bolehSelesaikan = $semuaPenilaiMenilai
            && $semuaRekomendasiTerkirim
            && !$perluKeputusanKetua
            && $hasilFinal
            && $keputusanAkhir
            && $penilaianKetua
            && (
                $keputusanAkhir !== 'lulus'
                || (
                    $penilaianKetua->revisi_judul !== null
                    && ($penilaianKetua->revisi_judul === false || filled($penilaianKetua->judul_baru))
                    &&
                    $penilaianKetua->revisi !== null
                    && ($penilaianKetua->revisi === false || $penilaianKetua->batas_revisi)
                )
            );
        $alasanBelumSelesai = null;
        if (!$bolehSelesaikan) {
            if (!$semuaPenilaiMenilai) {
                $alasanBelumSelesai = 'Penilaian Ketua, Penguji, dan Pembimbing harus lengkap.';
            } elseif (!$semuaRekomendasiTerkirim) {
                $alasanBelumSelesai = 'Keputusan Lulus atau Ujian Ulang dari Ketua, Penguji, dan Pembimbing harus lengkap.';
            } elseif ($perluKeputusanKetua) {
                $alasanBelumSelesai = 'Keputusan para dosen berbeda. Ketua Sidang harus menetapkan hasil akhir.';
            } elseif (!$hasilFinal) {
                $alasanBelumSelesai = 'Nilai belum dapat dihitung. Periksa kembali kelengkapan nilai.';
            } elseif ($keputusanAkhir === 'lulus' && (!$penilaianKetua || $penilaianKetua->revisi === null)) {
                $alasanBelumSelesai = 'Pilih dan simpan status revisi terlebih dahulu.';
            } elseif ($keputusanAkhir === 'lulus' && $penilaianKetua->revisi === true && !$penilaianKetua->batas_revisi) {
                $alasanBelumSelesai = 'Tentukan batas waktu revisi terlebih dahulu.';
            } elseif ($keputusanAkhir === 'lulus' && (!$penilaianKetua || $penilaianKetua->revisi_judul === null)) {
                $alasanBelumSelesai = 'Pilih apakah judul Tugas Akhir perlu direvisi.';
            } elseif ($keputusanAkhir === 'lulus' && $penilaianKetua->revisi_judul === true && blank($penilaianKetua->judul_baru)) {
                $alasanBelumSelesai = 'Masukkan judul Tugas Akhir yang baru.';
            }
        }

        return view('content.dospem.penilaian.index', compact(
            'sidang',
            'dosen',
            'peran',
            'penilaian',
            'sudahMenilai',
            'semuaPenilaiMenilai',
            'semuaRekomendasiTerkirim',
            'rekomendasiBerbeda',
            'perluKeputusanKetua',
            'penilaianList',
            'keputusanAkhir',
            'hasilFinal',
            'perluPilihRevisi',
            'perluAturBatasRevisi',
            'perluPilihRevisiJudul',
            'perluIsiJudulBaru',
            'bolehSelesaikan',
            'alasanBelumSelesai'
        ));
    }

    public function store(Request $request, $id_sidang)
    {
        $dosen = Auth::user()->dosen;

        if (!$dosen) {
            abort(403, 'Dosen tidak ditemukan.');
        }

        $sidang = Sidang::findOrFail($id_sidang);
        if ($sidang->id_dosen_pembimbing == $dosen->id_dosen) {
            $peran = 'pembimbing';
        } elseif ($sidang->id_dosen_ketua == $dosen->id_dosen) {
            $peran = 'ketua';
        } elseif ($sidang->id_dosen_penguji == $dosen->id_dosen) {
            $peran = 'penguji';
        } else {
            abort(403, 'Anda tidak memiliki akses untuk menilai sidang ini.');
        }

        $errorWaktu = $this->penilaianWindowError($sidang);
        if ($errorWaktu !== null) {
            return redirect()->route('dospem.ujian-ta.jadwal')->with('error', $errorWaktu);
        }

        if ($request->boolean('simpan_keputusan_ujian_ulang')) {
            if ((int) $sidang->id_dosen_ketua !== (int) $dosen->id_dosen) {
                abort(403, 'Hanya Ketua Sidang yang dapat menetapkan keputusan akhir.');
            }

            $request->validate([
                'keputusan_ujian_ulang' => 'required|boolean',
            ]);

            $penilaianList = PenilaianSidang::where('id_sidang', $sidang->id_sidang)->get();
            if (
                !$this->allRequiredAssessmentsSubmitted($sidang, $penilaianList)
                || !$this->allRetryRecommendationsSubmitted($penilaianList)
                || !$this->retryRecommendationsDisagree($penilaianList)
            ) {
                return back()->with('error', 'Keputusan Ketua hanya diperlukan jika keputusan para dosen berbeda.');
            }

            $penilaianKetua = $penilaianList->firstWhere('peran', 'ketua');
            $penilaianKetua->update([
                'keputusan_ujian_ulang' => $request->boolean('keputusan_ujian_ulang'),
            ]);

            return back()->with('success', 'Keputusan akhir Ketua Sidang berhasil disimpan.');
        }

        $existing = PenilaianSidang::where('id_sidang', $sidang->id_sidang)
            ->where('id_dosen', $dosen->id_dosen)
            ->first();
        $semuaPenilaiMenilai = $this->allRequiredAssessmentsSubmitted($sidang);
        $hasilFinal = $this->calculateFinalResult($sidang);
        $bolehPerbaruiPenilaianKetua = $peran === 'ketua'
            && $existing
            && $semuaPenilaiMenilai
            && $hasilFinal
            && (
                $existing->revisi_judul === null
                || ($existing->revisi_judul === true && blank($existing->judul_baru))
                || $existing->rekomendasi_ujian_ulang === null
                || (
                    $hasilFinal['keterangan'] === 'lulus'
                    && (
                        $existing->revisi === null
                        || ($existing->revisi === true && !$existing->batas_revisi)
                    )
                )
            );

        if (
            $existing
            && !$bolehPerbaruiPenilaianKetua
            && $existing->rekomendasi_ujian_ulang !== null
        ) {
            return redirect()->back()->with('error', 'Anda sudah mengisi penilaian sidang ini.');
        }

        $bobot = $this->bobotPenilaian($peran);
        $rules = array_fill_keys(array_keys($bobot), 'required|integer|min:0|max:100');
        $rules['rekomendasi_ujian_ulang'] = 'required|boolean';
        if ($peran === 'ketua') {
            $rules['revisi'] = 'required|boolean';
            $rules['revisi_judul'] = 'required|boolean';
            $rules['judul_baru'] = 'required_if:revisi_judul,1|nullable|string|max:255';
            $rules['catatan_ketua'] = 'nullable|string';
            $rules['batas_revisi'] = 'required_if:revisi,1|nullable|date|after:now';
        } elseif ($peran === 'penguji') {
            $rules['catatan_penguji'] = 'nullable|string';
        } elseif ($peran === 'pembimbing') {
            $rules['catatan_pembimbing'] = 'nullable|string';
        }
        $request->validate($rules);

        $dataNilai = array_map('intval', $request->only(array_keys($bobot)));
        $dataUpdate = [
            'peran' => $peran,
            'status' => 'selesai',
            'revisi' => $peran === 'ketua' ? $request->boolean('revisi') : null,
            'revisi_judul' => $peran === 'ketua' ? $request->boolean('revisi_judul') : null,
            'rekomendasi_ujian_ulang' => $request->boolean('rekomendasi_ujian_ulang'),
            'keputusan_ujian_ulang' => $peran === 'ketua'
                ? $existing->keputusan_ujian_ulang ?? null
                : null,
            'judul_baru' => $peran === 'ketua' && $request->boolean('revisi_judul')
                ? trim($request->input('judul_baru'))
                : null,
            'batas_revisi' => $peran === 'ketua' && $request->boolean('revisi')
                ? $request->input('batas_revisi')
                : null,
        ] + $dataNilai;

        if ($peran === 'ketua') {
            $dataUpdate['catatan_ketua'] = $request->input('catatan_ketua');
        }

        if ($peran === 'penguji') {
            $dataUpdate['catatan_penguji'] = $request->input('catatan_penguji');
        }

        if ($peran === 'pembimbing') {
            $dataUpdate['catatan_pembimbing'] = $request->input('catatan_pembimbing');
        }

        if ($existing) {
            $existing->update($dataUpdate);
        } else {
            PenilaianSidang::create([
                'id_sidang' => $sidang->id_sidang,
                'id_dosen' => $dosen->id_dosen,
            ] + $dataUpdate);
        }

        $this->simpanHasilAkhir($sidang);

        return back()->with('success', 'Penilaian berhasil dikirim.');
    }


    public function selesaikanSidang($id)
    {
        $dosen = Auth::user()->dosen;
        if (!$dosen) {
            abort(403, 'Dosen tidak ditemukan.');
        }

        $sidang = Sidang::findOrFail($id);
        if ((int) $sidang->id_dosen_ketua !== (int) $dosen->id_dosen) {
            abort(403, 'Hanya Ketua Sidang yang dapat menyelesaikan sidang ini.');
        }

        $errorWaktu = $this->penilaianWindowError($sidang);
        if ($errorWaktu !== null) {
            return redirect()->route('dospem.ujian-ta.jadwal')->with('error', $errorWaktu);
        }

        $penilaianList = PenilaianSidang::where('id_sidang', $sidang->id_sidang)->get();
        if (!$this->allRequiredAssessmentsSubmitted($sidang, $penilaianList)) {
            return back()->with('error', 'Penilaian Ketua, Penguji, dan Pembimbing harus lengkap sebelum sidang diselesaikan.');
        }

        if (!$this->allRetryRecommendationsSubmitted($penilaianList)) {
            return back()->with('error', 'Keputusan Lulus atau Ujian Ulang dari seluruh dosen harus lengkap.');
        }

        $hasilFinal = $this->simpanHasilAkhir($sidang);
        if (!$hasilFinal) {
            return back()->with('error', 'Nilai akhir belum dapat dihitung. Periksa kembali kelengkapan nilai.');
        }

        $penilaianKetua = $penilaianList->firstWhere('peran', 'ketua');
        $hasilKeputusan = $this->finalExamOutcome($penilaianList, $hasilFinal, true);
        if ($hasilKeputusan === null) {
            return back()->with('error', 'Keputusan para dosen berbeda. Ketua Sidang harus menetapkan keputusan akhir terlebih dahulu.');
        }

        if ($hasilKeputusan === 'lulus' && (!$penilaianKetua || $penilaianKetua->revisi === null)) {
            return back()->with('error', 'Ketua Sidang harus memilih status revisi sebelum menyelesaikan sidang.');
        }

        if ($hasilKeputusan === 'lulus' && $penilaianKetua->revisi === true && !$penilaianKetua->batas_revisi) {
            return back()->with('error', 'Ketua Sidang harus menentukan batas waktu revisi sebelum menyelesaikan sidang.');
        }

        if ($hasilKeputusan === 'lulus' && $penilaianKetua->revisi_judul === null) {
            return back()->with('error', 'Ketua Sidang harus memilih status revisi judul sebelum menyelesaikan sidang.');
        }

        if ($hasilKeputusan === 'lulus' && $penilaianKetua->revisi_judul === true) {
            if (blank($penilaianKetua->judul_baru)) {
                return back()->with('error', 'Ketua Sidang harus memasukkan judul Tugas Akhir yang baru.');
            }

            $pengajuanTA = PengajuanTA::where('id_mahasiswa', $sidang->id_mahasiswa)
                ->where('status', 'approved')
                ->latest('id_pengajuanta')
                ->first();

            if (!$pengajuanTA) {
                return back()->with('error', 'Data pengajuan TA yang disetujui tidak ditemukan; judul belum diperbarui.');
            }

            $pengajuanTA->update(['judul_laporan' => trim($penilaianKetua->judul_baru)]);
        }

        $penilaianKetua->keterangan = $hasilKeputusan;
        if ($hasilKeputusan === 'ujian ulang') {
            $penilaianKetua->revisi = false;
            $sidang->status = 'belum_dijadwalkan';
            PenilaianSidang::where('id_sidang', $sidang->id_sidang)->delete();
        } else {
            $penilaianKetua->save();
            $sidang->status = 'selesai';
        }

        $sidang->save();
        return redirect()->route('dospem.ujian-ta.jadwal')->with('success', 'Sidang berhasil diselesaikan.');
    }

    private function penilaianWindowError(Sidang $sidang): ?string
    {
        $slotWaktu = $sidang->slotWaktu;
        if (!$slotWaktu) {
            return 'Slot waktu sidang tidak ditemukan.';
        }

        $waktuMulai = Carbon::parse($sidang->tanggal_sidang . ' ' . $slotWaktu->jam_mulai);
        $waktuSelesai = Carbon::parse($sidang->tanggal_sidang . ' ' . $slotWaktu->jam_selesai);
        $sekarang = Carbon::now();

        if ($sekarang->lt($waktuMulai) || $sekarang->gte($waktuSelesai)) {
            return 'Penilaian sidang hanya dapat diakses selama jadwal ujian berlangsung.';
        }

        return null;
    }

    private function allRequiredAssessmentsSubmitted(Sidang $sidang, ?Collection $penilaianList = null): bool
    {
        if ($penilaianList === null) {
            $penilaianList = PenilaianSidang::where('id_sidang', $sidang->id_sidang)->get();
        }

        $requiredAssessments = [
            'pembimbing' => $sidang->id_dosen_pembimbing,
            'ketua' => $sidang->id_dosen_ketua,
            'penguji' => $sidang->id_dosen_penguji,
        ];

        foreach ($requiredAssessments as $peran => $idDosen) {
            if (!$idDosen || !$penilaianList->contains(function ($penilaian) use ($peran, $idDosen) {
                return $penilaian->peran === $peran && (int) $penilaian->id_dosen === (int) $idDosen;
            })) {
                return false;
            }
        }

        return true;
    }

    private function allRetryRecommendationsSubmitted(Collection $penilaianList): bool
    {
        $requiredRoles = ['pembimbing', 'ketua', 'penguji'];

        foreach ($requiredRoles as $peran) {
            $penilaian = $penilaianList->firstWhere('peran', $peran);
            if (!$penilaian || $penilaian->rekomendasi_ujian_ulang === null) {
                return false;
            }
        }

        return true;
    }

    private function retryRecommendationsDisagree(Collection $penilaianList): bool
    {
        return $penilaianList
            ->whereIn('peran', ['pembimbing', 'ketua', 'penguji'])
            ->pluck('rekomendasi_ujian_ulang')
            ->unique()
            ->count() > 1;
    }

    private function finalExamOutcome(
        Collection $penilaianList,
        ?array $hasilNilai,
        bool $rekomendasiLengkap
    ): ?string {
        if (!$hasilNilai || !$rekomendasiLengkap) {
            return null;
        }

        if (!$this->retryRecommendationsDisagree($penilaianList)) {
            $rekomendasiKetua = $penilaianList->firstWhere('peran', 'ketua')->rekomendasi_ujian_ulang;
            return $rekomendasiKetua ? 'ujian ulang' : $hasilNilai['keterangan'];
        }

        $penilaianKetua = $penilaianList->firstWhere('peran', 'ketua');
        if (!$penilaianKetua || $penilaianKetua->keputusan_ujian_ulang === null) {
            return null;
        }

        return $penilaianKetua->keputusan_ujian_ulang ? 'ujian ulang' : 'lulus';
    }

    private function calculateFinalResult(Sidang $sidang, ?Collection $penilaianList = null): ?array
    {
        if ($penilaianList === null) {
            $penilaianList = PenilaianSidang::where('id_sidang', $sidang->id_sidang)->get();
        }

        if (!$this->allRequiredAssessmentsSubmitted($sidang, $penilaianList)) {
            return null;
        }

        $penilaianByRole = $penilaianList->keyBy('peran');
        $nilaiKetua = $this->hitungNilai($penilaianByRole->get('ketua'), $this->bobotPenilaian('ketua'));
        $nilaiPenguji = $this->hitungNilai($penilaianByRole->get('penguji'), $this->bobotPenilaian('penguji'));
        $nilaiPembimbing = $this->hitungNilai($penilaianByRole->get('pembimbing'), $this->bobotPenilaian('pembimbing'));

        if ($nilaiKetua === null || $nilaiPenguji === null || $nilaiPembimbing === null) {
            return null;
        }

        $nilaiAkhir = round(((($nilaiKetua + $nilaiPenguji) / 2) * 0.8) + ($nilaiPembimbing * 0.2), 1);
        $skalaNilai = SkalaNilaiSidang::untukNilai($nilaiAkhir);
        if (!$skalaNilai) {
            return null;
        }

        return [
            'nilai_akhir' => $nilaiAkhir,
            'nilai_huruf' => $skalaNilai->nilai_huruf,
            'keterangan' => $skalaNilai->keterangan,
        ];
    }

    private function simpanHasilAkhir(Sidang $sidang): ?array
    {
        $hasilFinal = $this->calculateFinalResult($sidang);
        if ($hasilFinal === null) {
            return null;
        }

        $penilaianKetua = PenilaianSidang::where('id_sidang', $sidang->id_sidang)
            ->where('peran', 'ketua')
            ->first();
        if (!$penilaianKetua) {
            return null;
        }

        $penilaianKetua->fill($hasilFinal);
        $penilaianKetua->save();

        return $hasilFinal;
    }

    private function bobotPenilaian(string $peran): array
    {
        if ($peran === 'pembimbing') {
            return [
                'kedisiplinan' => 0.2,
                'etika' => 0.2,
                'keuletan' => 0.2,
                'penguasaan_materi' => 0.4,
            ];
        }

        return [
            'sistematika' => 0.1,
            'penguasaan' => 0.4,
            'kelayakan' => 0.15,
            'tingkat_kesulitan' => 0.2,
            'penyajian' => 0.15,
        ];
    }

    private function hitungNilai(?PenilaianSidang $penilaian, array $bobot): ?float
    {
        if (!$penilaian) {
            return null;
        }

        $total = 0.0;
        foreach ($bobot as $kriteria => $bobotKriteria) {
            if ($penilaian->{$kriteria} === null) {
                return null;
            }
            $total += (float) $penilaian->{$kriteria} * $bobotKriteria;
        }

        return $total;
    }
}
