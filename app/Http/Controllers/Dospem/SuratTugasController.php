<?php

namespace App\Http\Controllers\Dospem;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPKL;
use App\Models\PengajuanTA;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class SuratTugasController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosen;

        if (!$dosen) {
            abort(403, 'Dosen tidak ditemukan');
        }

        $suratTugasPKL = PengajuanPKL::with('mahasiswa')
            ->where('id_dosen', $dosen->id_dosen)
            ->where('status', 'approved')
            ->whereNotNull('surat_tugas_sent_at')
            ->latest('surat_tugas_sent_at')
            ->paginate(10, ['*'], 'page_pkl');

        $suratTugasTA = PengajuanTA::with('mahasiswa')
            ->where('id_dosen', $dosen->id_dosen)
            ->where('status', 'approved')
            ->whereNotNull('surat_tugas_sent_at')
            ->latest('surat_tugas_sent_at')
            ->paginate(10, ['*'], 'page_ta');

        return view('content.dospem.surat_tugas.index', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'suratTugasPKL' => $suratTugasPKL,
            'suratTugasTA' => $suratTugasTA,
        ]);
    }

    public function lihatPKL($id)
    {
        return $this->suratTugasPdf('PKL', $id)->stream('surat-tugas-pkl-' . $id . '.pdf');
    }

    public function downloadPKL($id)
    {
        return $this->suratTugasPdf('PKL', $id)->download('surat-tugas-pkl-' . $id . '.pdf');
    }

    public function lihatTA($id)
    {
        return $this->suratTugasPdf('TA', $id)->stream('surat-tugas-ta-' . $id . '.pdf');
    }

    public function downloadTA($id)
    {
        return $this->suratTugasPdf('TA', $id)->download('surat-tugas-ta-' . $id . '.pdf');
    }

    private function suratTugasPdf(string $jenis, $id)
    {
        $dosen = Auth::user()->dosen;

        if (!$dosen) {
            abort(403, 'Dosen tidak ditemukan');
        }

        if ($jenis === 'PKL') {
            $pengajuan = PengajuanPKL::with(['mahasiswa.prodi', 'dosen'])->findOrFail($id);
        } else {
            $pengajuan = PengajuanTA::with(['mahasiswa.prodi', 'dosen'])->findOrFail($id);
        }

        abort_unless(
            $pengajuan->id_dosen == $dosen->id_dosen
                && $pengajuan->status === 'approved'
                && $pengajuan->surat_tugas_sent_at
                && trim((string) $pengajuan->surat_tugas_nomor) !== '',
            404
        );

        if ($jenis === 'PKL') {
            $background = 'pkl-background.jpeg';
            $pembimbingIdLabel = 'NUPTK';
            $pembimbingId = $pengajuan->dosen->nuptk ?: '[NUPTK belum tersedia]';
            $penandatanganIdLabel = 'NUPTK';
            $penandatanganId = '9038753654130153';
            $penandatanganJabatan = 'Direktur';
        } else {
            $pengajuan = PengajuanTA::with(['mahasiswa.prodi', 'dosen'])->findOrFail($id);
            $background = 'ta-background.jpeg';
            $pembimbingIdLabel = 'NIDN';
            $pembimbingId = '[NIDN belum tercatat pada data dosen]';
            $penandatanganIdLabel = 'NIDN';
            $penandatanganId = '0606077503';
            $penandatanganJabatan = 'Dosen Politeknik Sawunggalih Aji';
        }

        $tahunAkademikMulai = now()->month >= 7 ? now()->year : now()->year - 1;
        $data = [
            'jenis' => $jenis,
            'pengajuan' => $pengajuan,
            'role' => 'dospem',
            'name' => $dosen->nama,
            'dosenLogin' => $dosen,
            'tahunAkademik' => $tahunAkademikMulai . '/' . ($tahunAkademikMulai + 1),
            'tanggalSurat' => $pengajuan->surat_tugas_sent_at->locale('id')->translatedFormat('j F Y'),
            'backgroundImage' => public_path('images/surat-tugas/' . $background),
            'signatureImage' => public_path('images/surat-tugas/ttd-direktur.png'),
            'sealImage' => public_path('images/surat-tugas/cap-polsa.png'),
            'kirimRoute' => '#',
            'downloadRoute' => '#',
            'indexRoute' => route('dospem.surat-tugas.index'),
            'pembimbingIdLabel' => $pembimbingIdLabel,
            'pembimbingId' => $pembimbingId,
            'penandatanganIdLabel' => $penandatanganIdLabel,
            'penandatanganId' => $penandatanganId,
            'penandatanganJabatan' => $penandatanganJabatan,
            'jabatanTandaTangan' => 'Direktur',
            'downloadMode' => true,
        ];

        return Pdf::loadView('content.kaprodi.surat_tugas.preview', $data)
            ->setPaper('a4', 'portrait');
    }
}
