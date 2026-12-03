<?php

namespace App\Http\Controllers\Kaprodi;

use App\Models\Dosen;
use App\Models\Kaprodi;
use App\Models\Pegawai;
use App\Models\DosenRole;
use App\Models\Mahasiswa;
use App\Models\PengajuanPKL;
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


class PengajuanPKLController extends Controller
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

        // 🔍 Ambil tahun masuk terbaru dari tabel kontrol_bimbingan
        $tahunTerbaru = KontrolBimbingan::where('jenis_bimbingan', 'pkl')
            ->where('id_prodi', $id_prodi)
            ->orderByDesc('tahun_masuk')
            ->value('tahun_masuk');

        // 🔍 Ambil input filter tahun masuk (kalau ada), default ke tahun terbaru
        $filterTahun = $request->query('tahun_masuk', $tahunTerbaru);

        // 🔍 Search input nama/nim
        $search = $request->query('search');

        // 🔍 Query pengajuan berdasarkan prodi dan tahun masuk
        $query = PengajuanPKL::with(['mahasiswa', 'dosen', 'bimbinganPkl'])
            ->whereHas('mahasiswa', function ($q) use ($id_prodi, $filterTahun) {
                $q->where('id_prodi', $id_prodi);

                if ($filterTahun) {
                    $q->where('tahun_masuk', $filterTahun);
                }
            });

        if ($search) {
            $query->whereHas('mahasiswa', function ($q) use ($search) {
                $q->where('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // 🔃 Sorting tetap
        $query->orderByRaw("FIELD(status, 'pending', 'rejected', 'approved')")
            ->latest('updated_at');

        $pengajuan = $query->paginate(10)->withQueryString();

        $dosenSemua = Dosen::all();

        return view('content.kaprodi.pengajuanpkl.index', compact(
            'pengajuan',
            'dosenSemua',
            'filterTahun'
        ), [
            'role' => 'kaprodi',
            'name' => $dosen->nama,
            'dosenLogin' => $dosen,
            'search' => $search
        ]);
    }


    public function setDospem(Request $request, $id)
    {
        $request->validate([
            'id_dosen' => 'required|exists:dosen,id_dosen'
        ]);

        $pengajuan = PengajuanPKL::findOrFail($id);
        $pengajuan->id_dosen = $request->id_dosen;
        $pengajuan->save();

        return redirect()->route('kaprodi.pengajuan-pkl.index')->with('success', 'Dosen pembimbing berhasil ditetapkan');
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

        $pengajuan = PengajuanPKL::with(['mahasiswa.prodi', 'dosen'])->findOrFail($id);

        if (!$pengajuan->mahasiswa || $pengajuan->mahasiswa->id_prodi != $kaprodi->id_prodi) {
            abort(403);
        }

        if ($pengajuan->status !== 'approved' || !$pengajuan->dosen) {
            return redirect()->route('kaprodi.pengajuan-pkl.index')
                ->with('error', 'Pratinjau surat tugas hanya tersedia untuk pengajuan yang disetujui dan memiliki pembimbing.');
        }

        $tahunAkademikMulai = now()->month >= 7 ? now()->year : now()->year - 1;

        return view('content.kaprodi.surat_tugas.preview', [
            'jenis' => 'PKL',
            'pengajuan' => $pengajuan,
            'role' => 'kaprodi',
            'name' => $dosenLogin->nama,
            'dosenLogin' => $dosenLogin,
            'tahunAkademik' => $tahunAkademikMulai . '/' . ($tahunAkademikMulai + 1),
            'tanggalSurat' => ($pengajuan->surat_tugas_sent_at ?? now())->locale('id')->translatedFormat('j F Y'),
            'backgroundImage' => asset('images/surat-tugas/pkl-background.jpeg'),
            'signatureImage' => asset('images/surat-tugas/ttd-direktur.png'),
            'sealImage' => asset('images/surat-tugas/cap-polsa.png'),
            'kirimRoute' => route('kaprodi.pengajuan-pkl.kirim-surat-tugas', $pengajuan->id_pengajuanpkl),
            'downloadRoute' => route('kaprodi.pengajuan-pkl.surat-tugas.download', $pengajuan->id_pengajuanpkl),
            'indexRoute' => route('kaprodi.pengajuan-pkl.index'),
            'pembimbingIdLabel' => 'NUPTK',
            'pembimbingId' => $pengajuan->dosen->nuptk ?: '[NUPTK belum tersedia]',
            'penandatanganIdLabel' => 'NUPTK',
            'penandatanganId' => '9038753654130153',
            'penandatanganJabatan' => 'Direktur',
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

        $pengajuan = PengajuanPKL::with(['mahasiswa.prodi', 'dosen'])->findOrFail($id);

        if (!$pengajuan->mahasiswa || $pengajuan->mahasiswa->id_prodi != $kaprodi->id_prodi) {
            abort(403);
        }

        if ($pengajuan->status !== 'approved' || !$pengajuan->dosen) {
            return redirect()->route('kaprodi.pengajuan-pkl.index')
                ->with('error', 'Surat tugas hanya dapat diunduh untuk pengajuan yang sudah disetujui dan memiliki pembimbing.');
        }

        if ($pengajuan->surat_tugas_sent_at) {
            if (!$pengajuan->surat_tugas_nomor) {
                return redirect()->route('kaprodi.pengajuan-pkl.surat-tugas.preview', $id)
                    ->with('error', 'Nomor surat belum tercatat sehingga PDF tidak dapat diunduh.');
            }
        } else {
            $validated = $request->validate([
                'surat_tugas_nomor' => 'required|string|max:100',
            ]);
            $pengajuan->surat_tugas_nomor = trim($validated['surat_tugas_nomor']);
        }

        $tahunAkademikMulai = now()->month >= 7 ? now()->year : now()->year - 1;
        $pdf = Pdf::loadView('content.kaprodi.surat_tugas.preview', [
            'jenis' => 'PKL',
            'pengajuan' => $pengajuan,
            'role' => 'kaprodi',
            'name' => $dosenLogin->nama,
            'dosenLogin' => $dosenLogin,
            'tahunAkademik' => $tahunAkademikMulai . '/' . ($tahunAkademikMulai + 1),
            'tanggalSurat' => ($pengajuan->surat_tugas_sent_at ?? now())->locale('id')->translatedFormat('j F Y'),
            'backgroundImage' => public_path('images/surat-tugas/pkl-background.jpeg'),
            'signatureImage' => public_path('images/surat-tugas/ttd-direktur.png'),
            'sealImage' => public_path('images/surat-tugas/cap-polsa.png'),
            'kirimRoute' => route('kaprodi.pengajuan-pkl.kirim-surat-tugas', $pengajuan->id_pengajuanpkl),
            'downloadRoute' => route('kaprodi.pengajuan-pkl.surat-tugas.download', $pengajuan->id_pengajuanpkl),
            'indexRoute' => route('kaprodi.pengajuan-pkl.index'),
            'pembimbingIdLabel' => 'NUPTK',
            'pembimbingId' => $pengajuan->dosen->nuptk ?: '[NUPTK belum tersedia]',
            'penandatanganIdLabel' => 'NUPTK',
            'penandatanganId' => '9038753654130153',
            'penandatanganJabatan' => 'Direktur',
            'jabatanTandaTangan' => 'Direktur',
            'downloadMode' => true,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('surat-tugas-pkl-' . $pengajuan->id_pengajuanpkl . '.pdf');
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

        $pengajuan = PengajuanPKL::with(['mahasiswa', 'dosen'])->findOrFail($id);

        if (!$pengajuan->mahasiswa || $pengajuan->mahasiswa->id_prodi != $kaprodi->id_prodi) {
            abort(403);
        }

        if ($pengajuan->status !== 'approved' || !$pengajuan->dosen) {
            return redirect()->route('kaprodi.pengajuan-pkl.index')
                ->with('error', 'Surat tugas hanya dapat dikirim untuk pengajuan yang sudah disetujui dan memiliki pembimbing.');
        }

        if ($pengajuan->surat_tugas_sent_at) {
            return redirect()->route('kaprodi.pengajuan-pkl.index')
                ->with('success', 'Surat tugas sudah ada di menu dosen pembimbing.');
        }

        $validated = $request->validate([
            'surat_tugas_nomor' => 'required|string|max:100',
        ]);

        $pengajuan->surat_tugas_nomor = trim($validated['surat_tugas_nomor']);
        $pengajuan->surat_tugas_sent_at = now();
        $pengajuan->save();

        return redirect()->route('kaprodi.pengajuan-pkl.index')
            ->with('success', "Surat tugas dikirim ke menu {$pengajuan->dosen->nama}.");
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

        $pengajuan = PengajuanPKL::with(['mahasiswa', 'dosen'])->findOrFail($id);

        if (!$pengajuan->mahasiswa || $pengajuan->mahasiswa->id_prodi != $kaprodi->id_prodi) {
            abort(403);
        }

        if ($pengajuan->status !== 'approved' || !$pengajuan->dosen || !$pengajuan->surat_tugas_sent_at) {
            return redirect()->route('kaprodi.pengajuan-pkl.surat-tugas.preview', $id)
                ->with('error', 'Nomor surat hanya dapat dicatat untuk surat tugas yang sudah dikirim.');
        }

        if ($pengajuan->surat_tugas_nomor) {
            return redirect()->route('kaprodi.pengajuan-pkl.surat-tugas.preview', $id)
                ->with('error', 'Nomor surat sudah tercatat dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'surat_tugas_nomor' => 'required|string|max:100',
        ]);

        $pengajuan->surat_tugas_nomor = trim($validated['surat_tugas_nomor']);
        $pengajuan->save();

        return redirect()->route('kaprodi.pengajuan-pkl.surat-tugas.preview', $id)
            ->with('success', 'Nomor surat berhasil dicatat.');
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'id_dosen' => 'required|exists:dosen,id_dosen',
        ]);

        $pengajuan = PengajuanPKL::findOrFail($id);
        $pengajuan->status = 'approved';
        $mahasiswa = $pengajuan->mahasiswa;
        $pengajuan->id_dosen = $request->id_dosen;
        $pengajuan->save();

        if (filled($mahasiswa->nim)) {
            PerpusWebhookService::send(
                $mahasiswa->nim,
                'Pengajuan PKL disetujui',
                "Pengajuan PKL Anda dengan judul {$pengajuan->judul_laporan} telah disetujui.",
                'pengajuan.pkl.approved',
                route('mahasiswa.pengajuan-pkl.index'),
                ['pengajuan_id' => $pengajuan->id_pengajuanpkl, 'status' => 'approved']
            );
        }

        $academicRecipients = DB::table('pegawai')
            ->join('auth', 'auth.id_pegawai', '=', 'pegawai.id_pegawai')
            ->where('auth.role', 'akademik')
            ->whereNotNull('pegawai.email')
            ->select('pegawai.email')
            ->get();

        foreach ($academicRecipients as $recipient) {
            if (filled($recipient->email)) {
                PerpusWebhookService::send(
                    $recipient->email,
                    'Pengajuan PKL disetujui',
                    "Pengajuan PKL atas nama {$mahasiswa->nama_mahasiswa} telah disetujui oleh Kaprodi.",
                    'pengajuan.pkl.approved',
                    route('akademik.akses-bimbingan-pkl.index'),
                    ['pengajuan_id' => $pengajuan->id_pengajuanpkl, 'status' => 'approved', 'recipient_role' => 'akademik']
                );
            }
        }

        $dospem = $pengajuan->dosen;
        if (
            $dospem
            && DosenRole::where('id_dosen', $dospem->id_dosen)->where('role', 'dospem')->exists()
            && filled($dospem->email)
        ) {
            PerpusWebhookService::send(
                $dospem->email,
                'Tugas pembimbing PKL',
                "Mahasiswa {$mahasiswa->nama_mahasiswa} telah ditetapkan sebagai bimbingan PKL Anda.",
                'pengajuan.pkl.approved',
                route('dospem.bimbingan-pkl.index'),
                ['pengajuan_id' => $pengajuan->id_pengajuanpkl, 'status' => 'approved', 'recipient_role' => 'dospem']
            );
        }

        if (!WhatsappService::enabled()) {
            return redirect()->route('kaprodi.pengajuan-pkl.index')
                ->with('success', 'Pengajuan berhasil disetujui. Notifikasi WhatsApp sementara dinonaktifkan.');
        }

        $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
        $nomor_mahasiswa = $mahasiswa->no_telepon;
        $judul = $pengajuan->judul_laporan;
        $notificationFailed = false;

        if ($pengajuan->status === 'approved') {
            // 💬 Pesan untuk mahasiswa (kreatif)
            $pesanMahasiswa = "🎉 Pengajuan PKL Disetujui!\n"
                . "\n"
                . "Selamat *{$nama_mahasiswa}*,\n"
                . "Pengajuan PKL kamu dengan judul:\n"
                . "📄 *{$judul}*\n"
                . "telah disetujui oleh Kaprodi ✅\n"
                . "\n"
                . "Silakan cek sistem untuk melanjutkan ke tahap bimbingan. Semangat!";
            if (!WhatsappService::kirim($nomor_mahasiswa, $pesanMahasiswa)) {
                $notificationFailed = true;
            }

            // 💬 Pesan ke semua pegawai dengan role akademik
            $akademikList = DB::table('pegawai')
                ->join('auth', 'auth.id_pegawai', '=', 'pegawai.id_pegawai')
                ->where('auth.role', 'akademik')
                ->select('pegawai.nama_pegawai', 'pegawai.no_telepon')
                ->get();

            foreach ($akademikList as $akademik) {
                if ($akademik->no_telepon) {
                    $nama_akademik = $akademik->nama_pegawai;
                    $pesanAkademik = "📢 Notifikasi Akademik\n"
                        . "\n"
                        . "Yth. {$nama_akademik},\n"
                        . "Pengajuan PKL atas nama *{$nama_mahasiswa}* telah disetujui oleh Kaprodi.\n"
                        . "\n"
                        . "Silakan berikan akses bimbingan kepada mahasiswa melalui sistem.";
                    if (!WhatsappService::kirim($akademik->no_telepon, $pesanAkademik)) {
                        $notificationFailed = true;
                    }
                }
            }

            $dospem = $pengajuan->dosen;
            if ($dospem) {
                // Cek apakah dosen ini benar punya role 'dospem'
                $isDospem = DosenRole::where('id_dosen', $dospem->id_dosen)
                    ->where('role', 'dospem')
                    ->exists();

                if ($isDospem && $dospem->no_telepon) {
                    $nama_dospem = $dospem->nama;

                    $pesanDospem = "👨‍🏫 Tugas Pembimbing PKL\n"
                        . "\n"
                        . "Yth. Bapak/Ibu {$nama_dospem},\n"
                        . "Mahasiswa *{$nama_mahasiswa}* telah ditetapkan sebagai bimbingan Anda untuk bimbingan laporan PKL.\n"
                        . "\n"
                        . "Silakan login ke sistem untuk memulai proses pembimbingan.\n"
                        . "📚 Semangat membimbing!";

                    if (!WhatsappService::kirim($dospem->no_telepon, $pesanDospem)) {
                        $notificationFailed = true;
                    }
                }
            }
        }

        if ($notificationFailed) {
            return redirect()->route('kaprodi.pengajuan-pkl.index')
                ->with('warning', 'Pengajuan berhasil disetujui, tetapi notifikasi WhatsApp gagal dikirim. Periksa konfigurasi WhatsApp.');
        }

        return redirect()->route('kaprodi.pengajuan-pkl.index')->with('success', 'Pengajuan berhasil disetujui');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_reject' => 'required|string|max:1000'
        ]);

        $pengajuan = PengajuanPKL::findOrFail($id);
        $pengajuan->status = 'rejected';
        $mahasiswa = $pengajuan->mahasiswa;
        $pengajuan->alasan_reject = $request->alasan_reject;
        $pengajuan->save();

        $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
        $nomor_mahasiswa = $mahasiswa->no_telepon;
        $judul = $pengajuan->judul_laporan;

        if ($pengajuan->status === 'rejected') {
            if (filled($mahasiswa->nim)) {
                PerpusWebhookService::send(
                    $mahasiswa->nim,
                    'Pengajuan PKL perlu revisi',
                    "Pengajuan PKL Anda dengan judul {$judul} ditolak. Silakan cek SIBIMO untuk detailnya.",
                    'pengajuan.pkl.rejected',
                    route('mahasiswa.pengajuan-pkl.index'),
                    ['pengajuan_id' => $pengajuan->id_pengajuanpkl, 'status' => 'rejected']
                );
            }

            // 💬 Pesan untuk mahasiswa (kreatif)
            $pesanMahasiswa = "📝 Pengajuan PKL Perlu Revisi\n"
                . "\n"
                . "Hai *{$nama_mahasiswa}*,\n"
                . "Pengajuan PKL kamu dengan judul:\n"
                . "📄 *{$judul}*\n"
                . "perlu direvisi oleh Kaprodi.\n"
                . "\n"
                . "Silakan perbaiki pengajuan sesuai alasan revisi dan ajukan kembali ya. Tetap semangat!";

            WhatsappService::kirim($nomor_mahasiswa, $pesanMahasiswa);
        }

        return redirect()->route('kaprodi.pengajuan-pkl.index')->with('success', 'Revisi pengajuan berhasil dikirim');
    }

}

