<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\RevisiTA;
use App\Models\PenilaianSidang;
use App\Models\Sidang;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use RuntimeException;

class RevisiTAController extends Controller
{
    public function index()
    {
        $mahasiswa = $this->mahasiswaLogin();
        $sidang = $this->sidangDenganRevisi($mahasiswa);

        if (!$sidang) {
            return redirect()->route('mahasiswa.dashboard.index')->with('error', 'Data revisi sidang tidak ditemukan.');
        }

        $revisiTerakhir = $this->revisiTerakhir($sidang);
        $penilaianByRole = $sidang->penilaianSidang->keyBy('peran');
        $batasRevisi = optional($penilaianByRole->get('ketua'))->batas_revisi;
        $deadlinePassed = $batasRevisi && now()->greaterThan($batasRevisi);
        $roles = ['penguji', 'ketua', 'pembimbing'];
        $reviewers = [];

        foreach ($roles as $peran) {
            $catatanField = 'catatan_' . $peran;
            $statusField = 'status_' . $peran;
            $fileField = 'file_revisi_' . $peran;
            $penilaian = $penilaianByRole->get($peran);
            $catatan = $revisiTerakhir?->{$catatanField};

            if (!$catatan) {
                $catatan = $penilaian?->{$catatanField};
            }

            $fileRevisi = $revisiTerakhir?->{$fileField} ?: $revisiTerakhir?->file_revisi;
            $reviewers[$peran] = [
                'label' => match ($peran) {
                    'penguji' => 'Dosen Penguji',
                    'ketua' => 'Ketua Sidang',
                    default => 'Pembimbing',
                },
                'catatan' => $catatan,
                'status' => $revisiTerakhir?->{$statusField} ?? 'pending',
                'file' => $fileRevisi,
            ];
        }

        $rolesNeedUpload = $revisiTerakhir
            ? array_keys(array_filter($reviewers, fn($reviewer) => $reviewer['status'] === 'revisi'))
            : $roles;
        $wisudaReady = $this->semuaReviewerAcc($revisiTerakhir);

        return view('content.mahasiswa.revisita.index', compact(
            'sidang',
            'mahasiswa',
            'revisiTerakhir',
            'reviewers',
            'rolesNeedUpload',
            'batasRevisi',
            'deadlinePassed',
            'wisudaReady'
        ), [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
        ]);
    }

    public function store(Request $request)
    {
        $mahasiswa = $this->mahasiswaLogin();
        $sidang = $this->sidangDenganRevisi($mahasiswa);

        if (!$sidang) {
            return redirect()->route('mahasiswa.dashboard.index')->with('error', 'Data revisi sidang tidak ditemukan.');
        }

        $penilaianKetua = $sidang->penilaianSidang->firstWhere('peran', 'ketua');
        $batasRevisi = $penilaianKetua?->batas_revisi;
        if ($batasRevisi && now()->greaterThan($batasRevisi)) {
            return back()->with('error', 'Batas waktu revisi telah lewat. Pengunggahan berkas sudah ditutup.');
        }

        $revisiTerakhir = $this->revisiTerakhir($sidang);
        if ($this->semuaReviewerAcc($revisiTerakhir)) {
            return redirect()->route('mahasiswa.pendaftaran-wisuda.index');
        }

        $roles = ['penguji', 'ketua', 'pembimbing'];
        $rolesNeedUpload = $revisiTerakhir
            ? array_values(array_filter($roles, fn($peran) => $revisiTerakhir->{'status_' . $peran} === 'revisi'))
            : $roles;

        if (!$rolesNeedUpload) {
            return back()->with('error', 'Tidak ada berkas revisi yang perlu diunggah. Menunggu pemeriksaan dosen.');
        }

        $rules = [];
        foreach ($roles as $peran) {
            $rules['file_revisi_' . $peran] = in_array($peran, $rolesNeedUpload, true)
                ? 'required|file|mimes:pdf,doc,docx|max:15360'
                : 'prohibited';
        }
        $request->validate($rules);

        $nim = $mahasiswa->nim ?? Str::slug($mahasiswa->nama_mahasiswa);
        $directory = "RevisiTA/mahasiswa/{$nim}";
        $data = [
            'id_sidang' => $sidang->id_sidang,
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'file_revisi' => null,
        ];

        foreach ($roles as $peran) {
            $statusField = 'status_' . $peran;
            $fileField = 'file_revisi_' . $peran;
            $catatanField = 'catatan_' . $peran;

            $data[$statusField] = $revisiTerakhir?->{$statusField} ?? 'pending';
            $data[$fileField] = $revisiTerakhir?->{$fileField} ?: $revisiTerakhir?->file_revisi;
            $data[$catatanField] = $revisiTerakhir?->{$catatanField};

            if (in_array($peran, $rolesNeedUpload, true)) {
                $data[$statusField] = 'pending';
                $file = $request->file($fileField);
                $namaFile = "revisi-ta_{$peran}_{$nim}_" . Str::uuid() . '.' . $file->getClientOriginalExtension();
                if (!Storage::disk('public')->putFileAs($directory, $file, $namaFile)) {
                    throw new RuntimeException("Gagal menyimpan berkas revisi untuk {$peran}.");
                }
                $data[$fileField] = $namaFile;
            }
        }

        RevisiTA::create($data);

        return back()->with('success', 'Berkas revisi berhasil dikirim kepada dosen yang meminta revisi.');
    }

    public function pendaftaranWisuda()
    {
        $mahasiswa = $this->mahasiswaLogin();
        $sidang = $this->sidangDenganRevisi($mahasiswa);
        $revisiTerakhir = $sidang ? $this->revisiTerakhir($sidang) : null;

        abort_unless($this->semuaReviewerAcc($revisiTerakhir), 403, 'Pendaftaran wisuda tersedia setelah semua dosen ACC.');

        return view('content.mahasiswa.revisita.wisuda', [
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
            'mahasiswa' => $mahasiswa,
            'revisiTerakhir' => $revisiTerakhir,
        ]);
    }

    public function uploadBerkasWisuda(Request $request, string $jenis)
    {
        $mahasiswa = $this->mahasiswaLogin();
        $revisi = $this->revisiWisudaLogin($mahasiswa);
        $fileField = $this->fieldBerkasWisuda($jenis);

        $validated = $request->validate([
            'berkas' => 'required|file|mimes:jpg,jpeg,pdf|max:10048',
        ]);

        $file = $validated['berkas'];
        $newPath = $file->store("pendaftaran-wisuda/{$mahasiswa->id_mahasiswa}", 'local');
        if ($newPath === false) {
            throw new RuntimeException('Berkas pendaftaran wisuda gagal disimpan.');
        }

        $oldPath = $revisi->{$fileField};
        $revisi->update([$fileField => $newPath]);

        if ($oldPath && $oldPath !== $newPath && Storage::disk('local')->exists($oldPath)) {
            if (!Storage::disk('local')->delete($oldPath)) {
                throw new RuntimeException('Berkas baru tersimpan, tetapi berkas lama gagal dihapus.');
            }
        }

        $namaDokumen = $jenis === 'lembar-pengesahan' ? 'Lembar Pengesahan' : 'Lembar Persetujuan';

        return back()->with('success', "{$namaDokumen} berhasil diunggah.");
    }

    public function lihatBerkasWisuda(string $jenis)
    {
        $revisi = $this->revisiWisudaLogin($this->mahasiswaLogin());
        $path = $revisi->{$this->fieldBerkasWisuda($jenis)};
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

    private function mahasiswaLogin(): Mahasiswa
    {
        $mahasiswa = Auth::user()->mahasiswa;
        if (!$mahasiswa) {
            abort(403, 'Data mahasiswa tidak ditemukan.');
        }

        return $mahasiswa;
    }

    private function sidangDenganRevisi(Mahasiswa $mahasiswa): ?Sidang
    {
        return Sidang::with('penilaianSidang')
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'selesai')
            ->whereHas('penilaianSidang', fn($query) => $query
                ->where('peran', 'ketua')
                ->where('revisi', true))
            ->latest('id_sidang')
            ->first();
    }

    private function revisiTerakhir(Sidang $sidang): ?RevisiTA
    {
        return RevisiTA::where('id_sidang', $sidang->id_sidang)
            ->where('id_mahasiswa', $sidang->id_mahasiswa)
            ->latest('id_revisi_ta')
            ->first();
    }

    private function semuaReviewerAcc(?RevisiTA $revisi): bool
    {
        return $revisi
            && $revisi->status_ketua === 'acc'
            && $revisi->status_penguji === 'acc'
            && $revisi->status_pembimbing === 'acc';
    }

    private function revisiWisudaLogin(Mahasiswa $mahasiswa): RevisiTA
    {
        $sidang = $this->sidangDenganRevisi($mahasiswa);
        $revisi = $sidang ? $this->revisiTerakhir($sidang) : null;

        abort_unless($this->semuaReviewerAcc($revisi), 403, 'Pendaftaran wisuda tersedia setelah semua dosen ACC.');

        return $revisi;
    }

    private function fieldBerkasWisuda(string $jenis): string
    {
        return match ($jenis) {
            'lembar-pengesahan' => 'file_lembar_pengesahan',
            'lembar-persetujuan' => 'file_lembar_persetujuan',
            default => abort(404),
        };
    }

    private function mahasiswaWisuda(): Mahasiswa
    {
        $mahasiswa = $this->mahasiswaLogin();
        $sidang = $this->sidangDenganRevisi($mahasiswa);
        $revisiTerakhir = $sidang ? $this->revisiTerakhir($sidang) : null;

        abort_unless($this->semuaReviewerAcc($revisiTerakhir), 403, 'Dokumen wisuda belum dapat diakses.');

        return $mahasiswa;
    }

    public function downloadBiodataIjazah()
    {
        $mahasiswa = $this->mahasiswaWisuda();
        $judul = $mahasiswa->pengajuanTA->last()->judul_laporan ?? '-';

        $pdf = Pdf::loadView('content.mahasiswa.DokumenPendaftaranWisuda.biodata-ijazah', compact('mahasiswa', 'judul'))->setPaper('a4');
        return $pdf->download('Blanko_Biodata_Ijazah.pdf');
    }

    public function downloadKelengkapanWisuda()
    {
        $mahasiswa = $this->mahasiswaWisuda();
        $tanggalSidangLulus = Sidang::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'selesai')
            ->latest('id_sidang')
            ->value('tanggal_sidang');
        $tahunLulus = $tanggalSidangLulus
            ? \Carbon\Carbon::parse($tanggalSidangLulus)->format('Y')
            : '-';

        $pdf = Pdf::loadView(
            'content.mahasiswa.DokumenPendaftaranWisuda.kelengkapan-wisuda',
            compact('mahasiswa', 'tahunLulus')
        )->setPaper('a4');
        return $pdf->download('Daftar_Kelengkapan_Wisuda.pdf');
    }

    public function downloadBebasAdministrasi()
    {
        $mahasiswa = $this->mahasiswaWisuda();
        $judul = $mahasiswa->pengajuanTA->last()->judul_laporan ?? '-';

        $pdf = Pdf::loadView('content.mahasiswa.DokumenPendaftaranWisuda.bebas-administrasi', compact('mahasiswa', 'judul'))->setPaper('a4');
        return $pdf->download('Form_Bebas_Administrasi.pdf');
    }

}
