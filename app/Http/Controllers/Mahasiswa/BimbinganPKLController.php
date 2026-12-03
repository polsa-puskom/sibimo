<?php

namespace App\Http\Controllers\Mahasiswa;

use Carbon\Carbon;
use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Kaprodi;
use BaconQrCode\Writer;
use App\Models\Mahasiswa;
use Illuminate\Support\Str;
use App\Models\BimbinganPkl;
use App\Models\PengajuanPKL;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\WhatsappService;
use App\Services\PerpusWebhookService;
use App\Models\RiwayatBimbinganPKL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use BaconQrCode\Renderer\ImageRenderer;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;

class BimbinganPKLController extends Controller
{
    public function index()
    {
        $auth = Auth::user();
        $mahasiswa = $auth->mahasiswa;

        $pengajuan = PengajuanPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest()
            ->first();

        if (!$pengajuan || !$pengajuan->akses_bimbingan) {
            return redirect()->route('mahasiswa.bimbingan-pkl.dibatasi');
        }

        $bimbinganSelesai = $pengajuan->bimbinganPkl()
            ->where('is_selesai_dospem', true)
            ->latest('id_bimbinganpkl')
            ->first();
        $bimbingan = $bimbinganSelesai ?? $pengajuan->bimbinganPkl()
            ->latest('id_bimbinganpkl')
            ->first();

        return view('content.mahasiswa.bimbinganpkl.index', [
            'mahasiswa' => $mahasiswa,
            'pengajuan' => $pengajuan,
            'bimbingan' => $bimbingan,
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
        ]);
    }
    public function dibatasi()
    {
        $mahasiswa = Auth::user();
        $pengajuan = PengajuanPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest()
            ->first();

        if ($pengajuan && $pengajuan->akses_bimbingan) {
            return redirect()->route('mahasiswa.bimbingan-pkl.index');
        }

        return view('errors.501', compact('mahasiswa'));
    }

    public function fullBab()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuan = PengajuanPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest('id_pengajuanpkl')
            ->firstOrFail();

        $bimbingan = $pengajuan->bimbinganPkl()
            ->with(['dosen', 'kaprodi.dosen'])
            ->where('is_selesai_dospem', true)
            ->latest('id_bimbinganpkl')
            ->firstOrFail();

        return view('content.mahasiswa.bimbinganpkl.fullbab', [
            'mahasiswa' => $mahasiswa,
            'pengajuan' => $pengajuan,
            'bimbingan' => $bimbingan,
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
        ]);
    }

    public function store(Request $request)
    {
        $auth = Auth::user();
        $mahasiswa = Mahasiswa::where('id_mahasiswa', $auth->id_mahasiswa)->firstOrFail();
        $pengajuan = PengajuanPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest('id_pengajuanpkl')
            ->first();

        if (!$pengajuan || !$pengajuan->akses_bimbingan || !$pengajuan->dosen) {
            return back()->with('error', 'Bimbingan tidak tersedia.');
        }

        if ($pengajuan->bimbinganPkl()->where('is_selesai_dospem', true)->exists()) {
            return back()->with('error', 'Bimbingan telah selesai. Silakan ajukan Full BAB ke Kaprodi.');
        }

        $request->validate([
            'materi' => 'required|string',
            'catatan' => 'nullable|string',
            'file' => 'nullable|mimes:pdf,doc,docx|max:15360',
        ]);

        $fileName = null;
        $nim = $mahasiswa->nim ?? Str::slug($mahasiswa->nama_mahasiswa); // fallback kalau nim kosong

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext = $file->getClientOriginalExtension();
            $fileName = "bimbingan_{$nim}." . $ext;
            $directory = "bimbingan/mahasiswa/{$nim}";

            if (Storage::disk('public')->exists("$directory/$fileName")) {
                Storage::disk('public')->delete("$directory/$fileName");
            }

            Storage::disk('public')->putFileAs($directory, $file, $fileName);
        }

        BimbinganPkl::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'pending')
            ->delete();

        $bimbingan = BimbinganPkl::create([
            'id_pengajuanpkl' => $pengajuan->id_pengajuanpkl,
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'id_dosen' => $pengajuan->dosen->id_dosen,
            'materi' => $request->materi,
            'catatan' => $request->catatan,
            'file' => $fileName,
            'tanggal_bimbingan' => now()->toDateString(),
            'status' => 'pending',
        ]);

        // Ambil data dospem
        $dospem = $pengajuan->dosen;

        if ($dospem && filled($dospem->email)) {
            PerpusWebhookService::send(
                $dospem->email,
                'Bimbingan PKL baru',
                "{$mahasiswa->nama_mahasiswa} mengirimkan bimbingan PKL untuk ditinjau.",
                'bimbingan.pkl.submitted',
                route('dospem.bimbingan-pkl.index'),
                ['bimbingan_id' => $bimbingan->id_bimbinganpkl, 'nim' => $mahasiswa->nim]
            );
        }

        if ($dospem && $dospem->no_telepon) {
            $nama_dosen = $dospem->nama;
            $no_telepon = $dospem->no_telepon;
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;

            // 💬 Pesan WhatsApp ke dospem
            $pesanDosen = "📩 *Bimbingan Baru Masuk*\n\n" .
                "Yth. Bapak/Ibu {$nama_dosen},\n" .
                "Mahasiswa bimbingan Anda *{$nama_mahasiswa}* baru saja mengirimkan bimbingan PKL melalui sistem.\n\n" .
                "Silakan login ke sistem untuk meninjau dan memberikan tanggapan.";

            WhatsappService::kirim($no_telepon, $pesanDosen);
        }

        return back()->with('success', 'Bimbingan berhasil dikirim dan sedang menunggu review dosen.');
    }

    public function riwayatpkl()
    {
        $auth = Auth::user();
        $mahasiswa = Mahasiswa::where('id_mahasiswa', $auth->id_mahasiswa)->firstOrFail();

        $riwayat = BimbinganPkl::with(['dosen'])
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->whereNotNull('balasan')
            ->orderBy('tanggal_bimbingan', 'asc')
            ->get();

        return view('content.mahasiswa.bimbinganpkl.riwayat', [
            'mahasiswa' => $mahasiswa,
            'riwayat' => $riwayat,
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
        ]);
    }

    public function kirimFullBab(Request $request)
    {
        $request->validate([
            'file_fb' => 'required|mimes:pdf,doc,docx|max:15360',
            'note' => 'nullable|string|max:1000'
        ]);

        $mahasiswa = auth()->user()->mahasiswa;

        // Pastikan ada pengajuan
        $pengajuan = PengajuanPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest('id_pengajuanpkl')
            ->first();
        if (!$pengajuan) {
            return back()->with('error', 'Pengajuan PKL tidak ditemukan.');
        }

        // ✅ Ambil kaprodi berdasarkan prodi mahasiswa
        $kaprodi = Kaprodi::where('id_prodi', $mahasiswa->id_prodi)->firstOrFail();

        // Cek apakah dospem sudah menyelesaikan bimbingan
        $bimbinganTerakhir = $pengajuan->bimbinganPkl()
            ->where('is_selesai_dospem', true)
            ->latest('id_bimbinganpkl')
            ->first();

        if (!$bimbinganTerakhir) {
            return back()->with('error', 'Bimbingan dengan dospem belum selesai.');
        }

        if ($bimbinganTerakhir->status_fb === 'setujui') {
            return back()->with('error', 'Full BAB PKL sudah disetujui Kaprodi.');
        }

        if ($bimbinganTerakhir->file_fb && $bimbinganTerakhir->status_fb !== 'tolak') {
            return back()->with('error', 'Full BAB PKL masih dalam proses review Kaprodi.');
        }

        // Penamaan file
        $nim = $mahasiswa->nim ?? Str::slug($mahasiswa->nama_mahasiswa);
        $namefile = "fullbab_{$nim}." . $request->file('file_fb')->getClientOriginalExtension();
        $direktori = "fullbabpkl/mahasiswa/{$nim}";

        // Hapus file lama jika ada
        if (Storage::disk('public')->exists("$direktori/$namefile")) {
            Storage::disk('public')->delete("$direktori/$namefile");
        }

        // Simpan file baru
        Storage::disk('public')->putFileAs($direktori, $request->file('file_fb'), $namefile);

        // Simpan ke DB (tipe data khusus full bab)
        $bimbinganTerakhir->update([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'id_pengajuanpkl' => $pengajuan->id_pengajuanpkl,
            'id_dosen' => $pengajuan->id_dosen,
            'id_kaprodi' => $kaprodi->id_kaprodi,
            'file_fb' => $namefile,
            'note' => $request->note,
            'status_fb' => 'pending',
        ]);
        if ($kaprodi && $kaprodi->dosen && $kaprodi->dosen->no_telepon) {
            $nama_kaprodi = $kaprodi->dosen->nama;
            $nomor_kaprodi = $kaprodi->dosen->no_telepon;
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;
            $nama_prodi = Prodi::find($mahasiswa->id_prodi)?->nama_prodi ?? 'Prodi Tidak Diketahui';

            $pesan = "📚 *Bimbingan Full Bab PKL*\n\n" .
                "Yth. Bapak/Ibu {$nama_kaprodi},\n" .
                "Mahasiswa *{$nama_mahasiswa}* telah mengirimkan dokumen *PKL Full Bab* melalui sistem.\n\n" .
                "Silakan tinjau segera.\n" .
                "(Kaprodi {$nama_prodi})";

            WhatsappService::kirim($nomor_kaprodi, $pesan);
        }
        return back()->with('success', 'Full Bab berhasil dikirim ke kaprodi. Menunggu review.');
    }

    public function cetakRiwayat()
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $pengajuan = PengajuanPKL::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest('id_pengajuanpkl')
            ->first();

        if (!$pengajuan) {
            abort(403, 'Kartu bimbingan tersedia setelah pengajuan PKL disetujui.');
        }

        $bimbinganTerakhir = $pengajuan->bimbinganPkl()
            ->latest('id_bimbinganpkl')
            ->first();

        if (!$bimbinganTerakhir || ($bimbinganTerakhir->status !== 'acc' && !$bimbinganTerakhir->is_selesai_dospem)) {
            abort(403, 'Kartu bimbingan tersedia setelah mendapat ACC dosen pembimbing.');
        }

        $bimbingan = $pengajuan->bimbinganPkl()->orderBy('tanggal_bimbingan')->get();
        $fullbab = $pengajuan->bimbinganPkl()
            ->whereNotNull('file_fb')
            ->where('status_fb', 'setujui')
            ->latest('id_bimbinganpkl')
            ->first();

        $dospem = $pengajuan->dosen ?? null;
        $kaprodi = $mahasiswa->prodi->kaprodi->dosen ?? null;

        $riwayat = RiwayatBimbinganPKL::with(['dosen'])
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->orderBy('tanggal_bimbingan', 'asc')
            ->get();

        // // Generate QR code dengan Imagick
        // // Generate QR Code dengan GD
        // $qrDospem = $this->generateQrSvg($dospem->nama ?? 'Dosen Pembimbing');
        // $qrKaprodi = $this->generateQrSvg($kaprodi->nama ?? 'Kaprodi');

        $data = [
            'mahasiswa' => $mahasiswa,
            'bimbingan' => $bimbingan,
            'fullbab' => $fullbab,
            'dospem' => $dospem,
            'kaprodi' => $kaprodi,
            'pengajuan' => $pengajuan,
            'riwayat' => $riwayat,
            'bimbinganSelesai' => (bool) $bimbinganTerakhir->is_selesai_dospem,
            // 'qrDospem' => $qrDospem,
            // 'qrKaprodi' => $qrKaprodi,
        ];

        // Konfigurasi PDF dengan Imagick
        $pdf = PDF::loadView('content.mahasiswa.bimbinganpkl.cetak', $data)
            ->setPaper('f4', 'portrait');
        $namafile = $mahasiswa->nama_mahasiswa;
        return $pdf->download($namafile . ' riwayat.pdf');
    }
    // private function generateQrSvg($text)
    // {
    //     $renderer = new ImageRenderer(
    //         new RendererStyle(400),
    //         new SvgImageBackEnd()
    //     );

    //     $writer = new Writer($renderer);
    //     $svg = $writer->writeString($text);

    //     // Konversi ke base64 image
    //     return 'data:image/svg+xml;base64,' . base64_encode($svg);
    // }

}
