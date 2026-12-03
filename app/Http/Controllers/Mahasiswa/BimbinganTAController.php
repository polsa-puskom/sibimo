<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Models\Kaprodi;
use App\Models\Mahasiswa;
use App\Models\BimbinganTA;
use App\Models\PengajuanTA;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\WhatsappService;
use App\Services\PerpusWebhookService;
use App\Models\RiwayatBimbinganTA;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BimbinganTAController extends Controller
{
    public function index()
    {
        $auth = Auth::user();
        $mahasiswa = $auth->mahasiswa;
        $pengajuanTA = PengajuanTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest()
            ->first();

        if (!$pengajuanTA || !$pengajuanTA->akses_bimbingan) {
            return redirect()->route('mahasiswa.bimbingan-ta.dibatasi');
        }

        $bimbinganTA = BimbinganTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->latest('tanggal_bimbingan')
            ->first();

        return view('content.mahasiswa.bimbinganta.index', [
            'mahasiswa' => $mahasiswa,
            'pengajuan' => $pengajuanTA,
            'bimbingan' => $bimbinganTA,
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
        ]);
    }

    public function dibatasi()
    {
        $mahasiswa = Auth::user();
        $pengajuanTA = PengajuanTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest()
            ->first();

        if ($pengajuanTA && $pengajuanTA->akses_bimbingan) {
            return redirect()->route('mahasiswa.bimbingan-ta.index');
        }

        return view('errors.504', compact('mahasiswa'));
    }

    public function store(Request $request)
    {
        $auth = Auth::user();
        $mahasiswa = Mahasiswa::where('id_mahasiswa', $auth->id_mahasiswa)->first();
        $pengajuanTA = PengajuanTA::where('id_mahasiswa', auth()->user()->mahasiswa->id_mahasiswa)->first();

        if ($pengajuanTA->bimbinganTA()->where('is_selesai_dospem', true)->exists()) {
            return redirect()->back()->with('error', 'Bimbingan telah selesai. Tidak dapat mengirimkan lagi.');
        }

        $request->validate([
            'materi' => 'required|string',
            'catatan' => 'nullable|string',
            'file' => 'nullable|mimes:pdf,doc,docx|max:15360',
        ]);

        $pengajuanTA = PengajuanTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->first();

        if (!$pengajuanTA || !$pengajuanTA->akses_bimbingan || !$pengajuanTA->dosen) {
            return back()->with('error', 'Bimbingan tidak tersedia.');
        }

        $fileName = null;
        $nim = $mahasiswa->nim ?? Str::slug($mahasiswa->nama_mahasiswa); // fallback kalau nim kosong

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext = $file->getClientOriginalExtension();
            $fileName = "bimbingan_{$nim}." . $ext;
            $directory = "bimbinganTA/mahasiswa/{$nim}";

            if (Storage::disk('public')->exists("$directory/$fileName")) {
                Storage::disk('public')->delete("$directory/$fileName");
            }

            Storage::disk('public')->putFileAs($directory, $file, $fileName);
        }

        BimbinganTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->delete();

        $bimbingan = BimbinganTA::create([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'id_dosen' => $pengajuanTA->dosen->id_dosen,
            'id_pengajuanta' => $pengajuanTA->id_pengajuanta,
            'materi' => $request->materi,
            'catatan' => $request->catatan,
            'file' => $fileName,
            'tanggal_bimbingan' => now()->toDateString(),
            'status' => 'pending',
        ]);

        // Ambil data dospem
        $dospem = $pengajuanTA->dosen;

        if ($dospem && filled($dospem->email)) {
            PerpusWebhookService::send(
                $dospem->email,
                'Bimbingan TA baru',
                "{$mahasiswa->nama_mahasiswa} mengirimkan bimbingan TA untuk ditinjau.",
                'bimbingan.ta.submitted',
                route('dospem.bimbingan-ta.index'),
                ['bimbingan_id' => $bimbingan->id_bimbinganta, 'nim' => $mahasiswa->nim]
            );
        }

        if ($dospem && $dospem->no_telepon) {
            $nama_dosen = $dospem->nama;
            $no_telepon = $dospem->no_telepon;
            $nama_mahasiswa = $mahasiswa->nama_mahasiswa;

            // 💬 Pesan WhatsApp ke dospem
            $pesanDosen = "📩 *Bimbingan Baru Masuk*\n\n" .
                "Yth. Bapak/Ibu {$nama_dosen},\n" .
                "Mahasiswa bimbingan Anda *{$nama_mahasiswa}* baru saja mengirimkan bimbingan TA melalui sistem.\n\n" .
                "Silakan login ke sistem untuk meninjau dan memberikan tanggapan.";

            WhatsappService::kirim($no_telepon, $pesanDosen);
        }
        return back()->with('success', 'Bimbingan berhasil dikirim dan sedang menunggu review dosen.');
    }

    public function riwayatTA()
    {
        $auth = Auth::user();
        $mahasiswa = Mahasiswa::where('id_mahasiswa', $auth->id_mahasiswa)->firstOrFail();

        $riwayatTA = BimbinganTA::with(['dosen'])
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->whereNotNull('balasan')
            ->orderBy('tanggal_bimbingan', 'asc')
            ->get();

        return view('content.mahasiswa.bimbinganta.riwayat', [
            'mahasiswa' => $mahasiswa,
            'riwayatTA' => $riwayatTA,
            'role' => 'mahasiswa',
            'name' => $mahasiswa->nama_mahasiswa,
        ]);
    }

    public function cetakRiwayatTA()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $pengajuanTA = PengajuanTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest()
            ->first();

        $dospem = $pengajuanTA->dosen ?? null;
        $kaprodi = $mahasiswa->prodi->kaprodi->dosen ?? null;

        $riwayatTA = RiwayatBimbinganTA::with(['dosen'])
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->orderBy('tanggal_bimbingan', 'asc')
            ->orderBy('id_riwayat_bimbinganta')
            ->get();

        $data = [
            'mahasiswa' => $mahasiswa,
            'dospem' => $dospem,
            'kaprodi' => $kaprodi,
            'pengajuanTA' => $pengajuanTA,
            'riwayatTA' => $riwayatTA,
        ];

        // Konfigurasi PDF dengan Imagick
        $pdf = PDF::loadView('content.mahasiswa.bimbinganta.cetak', $data)
            ->setPaper('f4', 'portrait');
        $namafile = $mahasiswa->nama_mahasiswa;
        return $pdf->download($namafile . ' riwayatTA.pdf');
    }

    public function cetakFormSidang()
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $pengajuanTA = $mahasiswa->pengajuanTA;

        if (!$pengajuanTA) {
            return back()->with('error', 'Data pengajuan TA tidak ditemukan.');
        }

        $pengajuanTA = PengajuanTA::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'approved')
            ->latest()
            ->first();

        $dospem = $pengajuanTA->dosen ?? null;
        $kaprodi = $mahasiswa->prodi->kaprodi->dosen ?? null;

        $data = [
            'mahasiswa' => $mahasiswa,
            'pengajuanTA' => $pengajuanTA,
            'dospem' => $dospem,
            'kaprodi' => $kaprodi,
        ];

        $pdf = Pdf::loadView('content.mahasiswa.bimbinganta.FormSidang', $data)->setPaper('F4', 'portrait');
        return $pdf->download('form-pendaftaran-sidang.pdf');
    }
}
