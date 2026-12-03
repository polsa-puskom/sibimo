<?php

namespace App\Http\Controllers\Dospem;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\RevisiTA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RevisiTAController extends Controller
{
    public function index()
    {
        $dosen = $this->authenticatedDosen();
        $latestRevisionIds = RevisiTA::query()
            ->selectRaw('MAX(id_revisi_ta)')
            ->groupBy('id_sidang');

        $revisions = RevisiTA::with(['mahasiswa', 'sidang.penilaianSidang'])
            ->whereIn('id_revisi_ta', $latestRevisionIds)
            ->whereHas('sidang', function ($query) use ($dosen) {
                $query->where('status', 'selesai')
                    ->where(function ($query) use ($dosen) {
                        $query->where('id_dosen_ketua', $dosen->id_dosen)
                            ->orWhere('id_dosen_penguji', $dosen->id_dosen)
                            ->orWhere('id_dosen_pembimbing', $dosen->id_dosen);
                    })
                    ->whereHas('penilaianSidang', function ($query) {
                        $query->where('peran', 'ketua')->where('revisi', true);
                    });
            })
            ->latest('id_revisi_ta')
            ->get();

        $revisiList = $revisions->filter(function (RevisiTA $revisi) use ($dosen) {
            return $this->reviewerItems($revisi, $dosen) !== [];
        })->unique('id_mahasiswa')->values();

        return view('content.dospem.revisita.index', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'revisiList' => $revisiList,
        ]);
    }

    public function show($id)
    {
        $dosen = $this->authenticatedDosen();
        $revisi = RevisiTA::with(['mahasiswa', 'sidang.penilaianSidang'])->findOrFail($id);

        abort_unless($this->isLatestRevision($revisi), 404);
        abort_unless($this->isRevisionSidang($revisi), 404);

        $reviewItems = $this->reviewerItems($revisi, $dosen);
        abort_unless($reviewItems, 404, 'Tidak ada berkas revisi untuk mahasiswa ini.');

        return view('content.dospem.revisita.show', [
            'role' => 'dospem',
            'name' => $dosen->nama,
            'revisi' => $revisi,
            'reviewItems' => $reviewItems,
        ]);
    }

    public function review(Request $request, $id)
    {
        $validated = $request->validate([
            'peran' => 'required|in:ketua,penguji,pembimbing',
            'aksi' => 'required|in:acc,revisi',
            'catatan' => 'required_if:aksi,revisi|nullable|string|max:2000',
        ]);

        $dosen = $this->authenticatedDosen();
        $revisi = RevisiTA::with(['mahasiswa', 'sidang.penilaianSidang'])->findOrFail($id);
        abort_unless($this->isLatestRevision($revisi), 404);
        abort_unless($this->isRevisionSidang($revisi), 404);

        $peran = $validated['peran'];
        $reviewItems = $this->reviewerItems($revisi, $dosen);
        abort_unless(
            isset($reviewItems[$peran]) && $reviewItems[$peran]['status'] === 'pending',
            403,
            'Revisi untuk peran ini sudah diproses atau menunggu unggahan baru.'
        );

        $revisi->update([
            'status_' . $peran => $validated['aksi'],
            'catatan_' . $peran => $validated['catatan'] ?? null,
        ]);
        $revisi->refresh()->load(['mahasiswa', 'sidang.penilaianSidang']);

        $message = 'Keputusan revisi berhasil disimpan.';
        if (collect($this->reviewerItems($revisi, $dosen))->contains('status', 'pending')) {
            return redirect()
                ->route('dosen.revisi-ta.show', $revisi->id_revisi_ta)
                ->with('success', $message);
        }

        return redirect()->route('dosen.revisi-ta.index')->with('success', $message);
    }

    private function authenticatedDosen(): Dosen
    {
        $dosen = Auth::user()->dosen;
        if (!$dosen) {
            abort(403, 'Data dosen tidak ditemukan.');
        }

        return $dosen;
    }

    private function isLatestRevision(RevisiTA $revisi): bool
    {
        $latestId = RevisiTA::where('id_sidang', $revisi->id_sidang)->max('id_revisi_ta');

        return (int) $latestId === (int) $revisi->id_revisi_ta;
    }

    private function isRevisionSidang(RevisiTA $revisi): bool
    {
        return $revisi->sidang
            && $revisi->sidang->status === 'selesai'
            && $revisi->sidang->penilaianSidang->contains(function ($penilaian) {
                return $penilaian->peran === 'ketua' && $penilaian->revisi;
            });
    }

    private function reviewerItems(RevisiTA $revisi, Dosen $dosen): array
    {
        $roleColumns = [
            'penguji' => 'id_dosen_penguji',
            'ketua' => 'id_dosen_ketua',
            'pembimbing' => 'id_dosen_pembimbing',
        ];
        $penilaianByRole = $revisi->sidang->penilaianSidang->keyBy('peran');
        $roles = [];

        foreach ($roleColumns as $peran => $idColumn) {
            $file = $revisi->{'file_revisi_' . $peran} ?: $revisi->file_revisi;
            if (
                (int) $revisi->sidang->{$idColumn} !== (int) $dosen->id_dosen
                || !$file
            ) {
                continue;
            }

            $catatan = $revisi->{'catatan_' . $peran};
            if (!$catatan) {
                $penilaian = $penilaianByRole->get($peran);
                $catatan = $penilaian?->{'catatan_' . $peran};
            }

            $roles[$peran] = [
                'label' => [
                    'penguji' => 'Dosen Penguji',
                    'ketua' => 'Ketua Sidang',
                    'pembimbing' => 'Dosen Pembimbing',
                ][$peran],
                'file' => $file,
                'catatan' => $catatan,
                'status' => $revisi->{'status_' . $peran},
            ];
        }

        return $roles;
    }
}
