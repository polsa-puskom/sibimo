<?php

namespace App\Http\Controllers\Kaprodi;

use App\Models\Dosen;
use App\Models\Kaprodi;
use App\Models\DosenRole;
use App\Models\Mahasiswa;
use App\Models\PengajuanTA;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\KontrolBimbingan;
use App\Services\WhatsappService;
use App\Services\PerpusWebhookService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AksesBimbinganManual;
use Illuminate\Support\Facades\Auth;

class PengajuanTAController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $dosen = $auth->dosen;

        if (!$dosen) {
            abort(403, 'Dosen tidak ditemukan');
        }

        $kaprodi = Kaprodi::where('id_dosen', $dosen->id_dosen)->first();

        if (!$kaprodi) {
            abort(403, 'Anda bukan kaprodi');
        }

        $id_prodi = $kaprodi->id_prodi;

        // 🔍 Ambil tahun masuk terbaru dari KontrolBimbingan untuk default filter
        $tahunTerbaru = KontrolBimbingan::where('jenis_bimbingan', 'ta')
            ->where('id_prodi', $id_prodi)
            ->max('tahun_masuk');

        // Ambil filter dari request, jika kosong pakai default tahun terbaru
        $tahunMasuk = $request->query('tahun_masuk', $tahunTerbaru);

        // 🔍 Ambil search dari request
        $search = $request->query('search');

        // 🔍 Query utama untuk semua mahasiswa yang mengajukan TA
        $query = PengajuanTA::with(['mahasiswa', 'dosen', 'bimbinganTA'])
            ->whereHas('mahasiswa', function ($q) use ($id_prodi, $tahunMasuk) {
                $q->where('id_prodi', $id_prodi);

                // Terapkan filter tahun masuk jika ada
                if ($tahunMasuk) {
                    $q->where('tahun_masuk', $tahunMasuk);
                }
            });

        // 🔍 Jika ada pencarian nama/nim
        if ($search) {
            $query->whereHas('mahasiswa', function ($q) use ($search) {
                $q->where('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // 🔃 Sorting berdasarkan status dan updated_at
        $query->orderByRaw("FIELD(status, 'pending', 'rejected', 'approved')")
            ->latest('updated_at');

        // 🔍 Pagination
        $pengajuanTA = $query->paginate(10)->withQueryString();

        // 🔍 Ambil semua dosen
        $dosenSemua = Dosen::all();

        return view('content.kaprodi.pengajuanta.index', compact('pengajuanTA', 'dosenSemua'), [
            'role' => 'kaprodi',
            'name' => $dosen->nama,
            'dosenLogin' => $dosen,
            'search' => $search,
            'tahunMasuk' => $tahunMasuk
        ]);
    }


    public function setDospem(Request $request, $id)
    {
        $request->validate([
            'id_dosen' => 'required|exists:dosen,id_dosen'
        ]);

        $pengajuanTA = PengajuanTA::findOrFail($id);
        $pengajuanTA->id_dosen = $request->id_dosen;
        $pengajuanTA->save();

        return redirect()->route('kaprodi.pengajuan-ta.index')->with('success', 'Dosen pembimbing berhasil ditetapkan');
    }

    public function previewSuratTugas($id)
    {
        $dosenLogin = Auth::user()->dosen;
        $kaprodi = $dosenLogin
            ? Kaprodi::where('id_dosen', $dosenLogin->id_dosen)->first()
            : null;

        if (!$kaprodi) {
            abort(403, 'Anda bukan kaprodi');
        }

        $pengajuanTA = PengajuanTA::with(['mahasiswa.prodi', 'dosen'])->findOrFail($id);

        if (!$pengajuanTA->mahasiswa || $pengajuanTA->mahasiswa->id_prodi != $kaprodi->id_prodi) {
            abort(403);
        }

        if ($pengajuanTA->status !== 'approved' || !$pengajuanTA->dosen) {
            return redirect()->route('kaprodi.pengajuan-ta.index')
                ->with('error', 'Pratinjau surat tugas hanya tersedia untuk pengajuan yang disetujui dan memiliki pembimbing.');
        }

        $tahunAkademikMulai = now()->month >= 7 ? now()->year : now()->year - 1;

        return view('content.kaprodi.surat_tugas.preview', [
            'jenis' => 'TA',
            'pengajuan' => $pengajuanTA,
            'role' => 'kaprodi',
            'name' => $dosenLogin->nama,
            'dosenLogin' => $dosenLogin,
            'tahunAkademik' => $tahunAkademikMulai . '/' . ($tahunAkademikMulai + 1),
            'tanggalSurat' => ($pengajuanTA->surat_tugas_sent_at ?? now())->locale('id')->translatedFormat('j F Y'),
            'backgroundImage' => asset('images/surat-tugas/ta-background.jpeg'),
            'signatureImage' => asset('images/surat-tugas/ttd-direktur.png'),
            'sealImage' => asset('images/surat-tugas/cap-polsa.png'),
            'kirimRoute' => route('kaprodi.pengajuan-ta.kirim-surat-tugas', $pengajuanTA->id_pengajuanta),
            'downloadRoute' => route('kaprodi.pengajuan-ta.surat-tugas.download', $pengajuanTA->id_pengajuanta),
            'indexRoute' => route('kaprodi.pengajuan-ta.index'),
            'pembimbingIdLabel' => 'NIDN',
            'pembimbingId' => '[NIDN belum tercatat pada data dosen]',
            'penandatanganIdLabel' => 'NIDN',
            'penandatanganId' => '0606077503',
            'penandatanganJabatan' => 'Dosen Politeknik Sawunggalih Aji',
            'jabatanTandaTangan' => 'Direktur',
            'downloadMode' => false,
        ]);
    }

    public function downloadSuratTugas(Request $request, $id)
    {
        $dosenLogin = Auth::user()->dosen;
        $kaprodi = $dosenLogin
            ? Kaprodi::where('id_dosen', $dosenLogin->id_dosen)->first()
            : null;

        if (!$kaprodi) {
            abort(403, 'Anda bukan kaprodi');
        }

        $pengajuanTA = PengajuanTA::with(['mahasiswa.prodi', 'dosen'])->findOrFail($id);

        if (!$pengajuanTA->mahasiswa || $pengajuanTA->mahasiswa->id_prodi != $kaprodi->id_prodi) {
            abort(403);
        }

        if ($pengajuanTA->status !== 'approved' || !$pengajuanTA->dosen) {
            return redirect()->route('kaprodi.pengajuan-ta.index')
                ->with('error', 'Surat tugas hanya dapat diunduh untuk pengajuan yang sudah disetujui dan memiliki pembimbing.');
        }

        if ($pengajuanTA->surat_tugas_sent_at) {
            if (!$pengajuanTA->surat_tugas_nomor) {
                return redirect()->route('kaprodi.pengajuan-ta.surat-tugas.preview', $id)
                    ->with('error', 'Nomor surat belum tercatat sehingga PDF tidak dapat diunduh.');
            }
        } else {
            $validated = $request->validate([
                'surat_tugas_nomor' => 'required|string|max:100',
            ]);
            $pengajuanTA->surat_tugas_nomor = trim($validated['surat_tugas_nomor']);
        }

        $tahunAkademikMulai = now()->month >= 7 ? now()->year : now()->year - 1;
        $pdf = Pdf::loadView('content.kaprodi.surat_tugas.preview', [
            'jenis' => 'TA',
            'pengajuan' => $pengajuanTA,
            'role' => 'kaprodi',
            'name' => $dosenLogin->nama,
            'dosenLogin' => $dosenLogin,
            'tahunAkademik' => $tahunAkademikMulai . '/' . ($tahunAkademikMulai + 1),
            'tanggalSurat' => ($pengajuanTA->surat_tugas_sent_at ?? now())->locale('id')->translatedFormat('j F Y'),
            'backgroundImage' => public_path('images/surat-tugas/ta-background.jpeg'),
            'signatureImage' => public_path('images/surat-tugas/ttd-direktur.png'),
            'sealImage' => public_path('images/surat-tugas/cap-polsa.png'),
            'kirimRoute' => route('kaprodi.pengajuan-ta.kirim-surat-tugas', $pengajuanTA->id_pengajuanta),
            'downloadRoute' => route('kaprodi.pengajuan-ta.surat-tugas.download', $pengajuanTA->id_pengajuanta),
            'indexRoute' => route('kaprodi.pengajuan-ta.index'),
            'pembimbingIdLabel' => 'NIDN',
            'pembimbingId' => '[NIDN belum tercatat pada data dosen]',
            'penandatanganIdLabel' => 'NIDN',
            'penandatanganId' => '0606077503',
            'penandatanganJabatan' => 'Dosen Politeknik Sawunggalih Aji',
            'jabatanTandaTangan' => 'Direktur',
            'downloadMode' => true,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('surat-tugas-ta-' . $pengajuanTA->id_pengajuanta . '.pdf');
    }

    public function kirimSuratTugas(Request $request, $id)
    {
        $dosenLogin = Auth::user()->dosen;
        $kaprodi = $dosenLogin
            ? Kaprodi::where('id_dosen', $dosenLogin->id_dosen)->first()
            : null;

        if (!$kaprodi) {
            abort(403, 'Anda bukan kaprodi');
        }

        $pengajuanTA = PengajuanTA::with(['mahasiswa', 'dosen'])->findOrFail($id);

        if (!$pengajuanTA->mahasiswa || $pengajuanTA->mahasiswa->id_prodi != $kaprodi->id_prodi) {
            abort(403);
        }

        if ($pengajuanTA->status !== 'approved' || !$pengajuanTA->dosen) {
            return redirect()->route('kaprodi.pengajuan-ta.index')
                ->with('error', 'Surat tugas hanya dapat dikirim untuk pengajuan yang sudah disetujui dan memiliki pembimbing.');
        }

        if ($pengajuanTA->surat_tugas_sent_at) {
            return redirect()->route('kaprodi.pengajuan-ta.index')
                ->with('success', 'Surat tugas sudah ada di menu dosen pembimbing.');
        }

        $validated = $request->validate([
            'surat_tugas_nomor' => 'required|string|max:100',
        ]);

        $pengajuanTA->surat_tugas_nomor = trim($validated['surat_tugas_nomor']);
        $pengajuanTA->surat_tugas_sent_at = now();
        $pengajuanTA->save();

        return redirect()->route('kaprodi.pengajuan-ta.index')
            ->with('success', "Surat tugas dikirim ke menu {$pengajuanTA->dosen->nama}.");
    }

    public function setNomorSuratTugas(Request $request, $id)
    {
        $dosenLogin = Auth::user()->dosen;
        $kaprodi = $dosenLogin
            ? Kaprodi::where('id_dosen', $dosenLogin->id_dosen)->first()
            : null;

        if (!$kaprodi) {
            abort(403, 'Anda bukan kaprodi');
        }

        $pengajuanTA = PengajuanTA::with(['mahasiswa', 'dosen'])->findOrFail($id);

        if (!$pengajuanTA->mahasiswa || $pengajuanTA->mahasiswa->id_prodi != $kaprodi->id_prodi) {
            abort(403);
        }

        if ($pengajuanTA->status !== 'approved' || !$pengajuanTA->dosen || !$pengajuanTA->surat_tugas_sent_at) {
            return redirect()->route('kaprodi.pengajuan-ta.surat-tugas.preview', $id)
                ->with('error', 'Nomor surat hanya dapat dicatat untuk surat tugas yang sudah dikirim.');
        }

        if ($pengajuanTA->surat_tugas_nomor) {
            return redirect()->route('kaprodi.pengajuan-ta.surat-tugas.preview', $id)
                ->with('error', 'Nomor surat sudah tercatat dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'surat_tugas_nomor' => 'required|string|max:100',
        ]);

        $pengajuanTA->surat_tugas_nomor = trim($validated['surat_tugas_nomor']);
        $pengajuanTA->save();

        return redirect()->route('kaprodi.pengajuan-ta.surat-tugas.preview', $id)
            ->with('success', 'Nomor surat berhasil dicatat.');
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'id_dosen' => 'required|exists:dosen,id_dosen',
        ]);

        $pengajuanTA = PengajuanTA::findOrFail($id);
        $pengajuanTA->status = 'approved';
        $mahasiswa = $pengajuanTA->mahasiswa;
        $pengajuanTA->id_dosen = $request->id_dosen;
        $pengajuanTA->save();

        $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
        $nomor_mahasiswa = $mahasiswa->no_telepon;
        $judul = $pengajuanTA->judul_laporan;

        if ($pengajuanTA->status === 'approved') {
            if (filled($mahasiswa->nim)) {
                PerpusWebhookService::send(
                    $mahasiswa->nim,
                    'Pengajuan TA disetujui',
                    "Pengajuan TA Anda dengan judul {$judul} telah disetujui.",
                    'pengajuan.ta.approved',
                    route('mahasiswa.pengajuan-ta.index'),
                    ['pengajuan_id' => $pengajuanTA->id_pengajuanta, 'status' => 'approved']
                );
            }

            // 💬 Pesan untuk mahasiswa (kreatif)
            $pesanMahasiswa = "🎉 Pengajuan TA Disetujui!\n"
                . "\n"
                . "Selamat *{$nama_mahasiswa}*,\n"
                . "Pengajuan TA kamu dengan judul:\n"
                . "📄 *{$judul}*\n"
                . "telah disetujui oleh Kaprodi ✅\n"
                . "\n"
                . "Silakan cek sistem untuk melanjutkan ke tahap bimbingan. Semangat!";
            WhatsappService::kirim($nomor_mahasiswa, $pesanMahasiswa);

            // 💬 Pesan ke semua pegawai dengan role akademik
            $akademikList = DB::table('pegawai')
                ->join('auth', 'auth.id_pegawai', '=', 'pegawai.id_pegawai')
                ->where('auth.role', 'akademik')
                ->select('pegawai.nama_pegawai', 'pegawai.no_telepon', 'pegawai.email')
                ->get();

            foreach ($akademikList as $akademik) {
                if (filled($akademik->email)) {
                    PerpusWebhookService::send(
                        $akademik->email,
                        'Pengajuan TA disetujui',
                        "Pengajuan TA atas nama {$nama_mahasiswa} telah disetujui oleh Kaprodi.",
                        'pengajuan.ta.approved',
                        route('akademik.akses-bimbingan-ta.index'),
                        ['pengajuan_id' => $pengajuanTA->id_pengajuanta, 'status' => 'approved', 'recipient_role' => 'akademik']
                    );
                }

                if ($akademik->no_telepon) {
                    $nama_akademik = $akademik->nama_pegawai;
                    $pesanAkademik = "📢 Notifikasi Akademik\n"
                        . "\n"
                        . "Yth. {$nama_akademik},\n"
                        . "Pengajuan TA atas nama *{$nama_mahasiswa}* telah disetujui oleh Kaprodi.\n"
                        . "\n"
                        . "Silakan berikan akses bimbingan kepada mahasiswa melalui sistem.";
                    WhatsappService::kirim($akademik->no_telepon, $pesanAkademik);
                }
            }

            $dospem = $pengajuanTA->dosen;
            if ($dospem) {
                // Cek apakah dosen ini benar punya role 'dospem'
                $isDospem = DosenRole::where('id_dosen', $dospem->id_dosen)
                    ->where('role', 'dospem')
                    ->exists();

                if ($isDospem && filled($dospem->email)) {
                    PerpusWebhookService::send(
                        $dospem->email,
                        'Tugas pembimbing TA',
                        "Mahasiswa {$nama_mahasiswa} telah ditetapkan sebagai bimbingan TA Anda.",
                        'pengajuan.ta.approved',
                        route('dospem.bimbingan-ta.index'),
                        ['pengajuan_id' => $pengajuanTA->id_pengajuanta, 'status' => 'approved', 'recipient_role' => 'dospem']
                    );
                }

                if ($isDospem && $dospem->no_telepon) {
                    $nama_dospem = $dospem->nama;

                    $pesanDospem = "👨‍🏫 Tugas Pembimbing TA\n"
                        . "\n"
                        . "Yth. Bapak/Ibu {$nama_dospem},\n"
                        . "Mahasiswa *{$nama_mahasiswa}* telah ditetapkan sebagai bimbingan Anda untuk bimbingan laporan TA.\n"
                        . "\n"
                        . "Silakan login ke sistem untuk memulai proses pembimbingan.\n"
                        . "📚 Semangat membimbing!";

                    WhatsappService::kirim($dospem->no_telepon, $pesanDospem);
                }
            }
        }

        return redirect()->route('kaprodi.pengajuan-ta.index')->with('success', 'Pengajuan berhasil disetujui');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_reject' => 'required|string|max:1000'
        ]);

        $pengajuanTA = PengajuanTA::findOrFail($id);
        $pengajuanTA->status = 'rejected';
        $mahasiswa = $pengajuanTA->mahasiswa;
        $pengajuanTA->alasan_reject = $request->alasan_reject;
        $pengajuanTA->save();

        $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
        $nomor_mahasiswa = $mahasiswa->no_telepon;
        $judul = $pengajuanTA->judul_laporan;

        if ($pengajuanTA->status === 'rejected') {
            if (filled($mahasiswa->nim)) {
                PerpusWebhookService::send(
                    $mahasiswa->nim,
                    'Pengajuan TA ditolak',
                    "Pengajuan TA Anda dengan judul {$judul} ditolak. Silakan cek SIBIMO untuk detailnya.",
                    'pengajuan.ta.rejected',
                    route('mahasiswa.pengajuan-ta.index'),
                    ['pengajuan_id' => $pengajuanTA->id_pengajuanta, 'status' => 'rejected']
                );
            }

            // 💬 Pesan untuk mahasiswa (kreatif)
            $pesanMahasiswa = "⛔ Pengajuan TA Ditolak\n"
                . "\n"
                . "Hai *{$nama_mahasiswa}*,\n"
                . "Pengajuan TA kamu dengan judul:\n"
                . "📄 *{$judul}*\n"
                . "ditolak oleh Kaprodi.\n"
                . "\n"
                . "Silakan lakukan revisi judul atau lokasi dan ajukan kembali ya. Tetap semangat!";

            WhatsappService::kirim($nomor_mahasiswa, $pesanMahasiswa);
        }

        return redirect()->route('kaprodi.pengajuan-ta.index')->with('success', 'Pengajuan berhasil ditolak');
    }
}
