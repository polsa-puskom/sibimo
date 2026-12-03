<?php

namespace App\Http\Controllers\Akademik;

use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Sidang;
use App\Models\Mahasiswa;
use App\Models\BimbinganTA;
use App\Models\RuangSidang;
use App\Models\SlotWaktuSidang;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Services\WhatsappService;
use App\Services\PerpusWebhookService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PenjadwalanSidangController extends Controller
{
    // 🔹 INDEX: Tampilkan daftar mahasiswa & dropdown ruang/waktu
    public function index(Request $request)
    {
        $auth = Auth::user();
        $pegawai = $auth->pegawai;

        // Query bimbingan yang selesai dospem
        $query = BimbinganTA::with(['mahasiswa.prodi', 'pengajuanTA', 'dosen', 'mahasiswa.sidang'])
            ->where('is_selesai_dospem', true);

        // 🔍 Search NIM/Nama
        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('mahasiswa', function ($q2) use ($search) {
                $q2->where('nim', 'like', "%$search%")
                    ->orWhere('nama_mahasiswa', 'like', "%$search%");
            });
        }

        // 🎓 Filter Prodi
        if ($request->filled('prodi')) {
            $query->whereHas('mahasiswa', function ($q2) use ($request) {
                $q2->where('id_prodi', $request->prodi);
            });
        }

        // 📆 Filter Tahun Masuk
        if ($request->filled('tahun_masuk')) {
            $query->whereHas('mahasiswa', function ($q2) use ($request) {
                $q2->where('tahun_masuk', $request->tahun_masuk);
            });
        }

        // 📊 Urutkan berdasarkan status sidang
        $query->join('mahasiswa', 'bimbingan_ta.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->leftJoin('sidang', 'mahasiswa.id_mahasiswa', '=', 'sidang.id_mahasiswa')
            ->select('bimbingan_ta.*')
            ->orderByRaw("FIELD(sidang.status, 'belum_dijadwalkan', 'dijadwalkan', 'selesai')");

        // 🔃 Sort NIM ASC/DESC
        $order = in_array($request->order, ['asc', 'desc']) ? $request->order : 'asc';
        $query->orderBy('mahasiswa.nim', $order);

        $pengajuanList = $query->paginate(15)->withQueryString();

        // Data tambahan untuk dropdown
        $prodiList = Prodi::all();
        $dosenList = Dosen::all();
        $ruangList = RuangSidang::all();
        $slotWaktuList = SlotWaktuSidang::all();

        return view('content.akademik.PenjadwalanSidang.index', [
            'pengajuanList' => $pengajuanList,
            'prodi' => $prodiList,
            'dosenList' => $dosenList,
            'ruangList' => $ruangList,
            'slotWaktuList' => $slotWaktuList,
            'role' => 'akademik',
            'name' => $pegawai->nama_pegawai,
            'pegawaiLogin' => $pegawai,
            'search' => $request->q,
            'selectedProdi' => $request->prodi,
            'tahun_masuk' => $request->tahun_masuk,
            'order' => $order
        ]);
    }

    // 🔹 STORE: Simpan atau update jadwal sidang
    public function store(Request $request)
    {
        $request->validate([
            'id_mahasiswa' => 'required|exists:mahasiswa,id_mahasiswa',
            'id_dosen_pembimbing' => 'required|exists:dosen,id_dosen',
            'id_dosen_ketua' => 'required|exists:dosen,id_dosen',
            'id_dosen_penguji' => 'required|exists:dosen,id_dosen',
            'tanggal_sidang' => 'required|date',
            'id_ruang_sidang' => 'required|exists:ruang_sidang,id_ruang_sidang',
            'id_waktu_sidang' => 'required|exists:slot_waktu_sidang,id_waktu_sidang',
        ]);

        // 🔍 Cek apakah ada jadwal bentrok
        $bentrok = Sidang::where('tanggal_sidang', $request->tanggal_sidang)
            ->where('id_ruang_sidang', $request->id_ruang_sidang)
            ->where('id_waktu_sidang', $request->id_waktu_sidang)
            ->where('id_mahasiswa', '!=', $request->id_mahasiswa) // supaya update mahasiswa yg sama tidak kena bentrok
            ->exists();

        if ($bentrok) {
            return redirect()->back()->
                with('msg', 'Jadwal bentrok! Ruang dan waktu sidang sudah dipakai.');
        }

        // 🔍 Ambil slot waktu untuk notifikasi
        $slot = SlotWaktuSidang::findOrFail($request->id_waktu_sidang);
        $ruang = RuangSidang::findOrFail($request->id_ruang_sidang);

        // 🔹 Simpan atau update sidang
        $sidang = Sidang::updateOrCreate(
            ['id_mahasiswa' => $request->id_mahasiswa],
            [
                'id_dosen_pembimbing' => $request->id_dosen_pembimbing,
                'id_dosen_ketua' => $request->id_dosen_ketua,
                'id_dosen_penguji' => $request->id_dosen_penguji,
                'tanggal_sidang' => $request->tanggal_sidang,
                'id_ruang_sidang' => $request->id_ruang_sidang,
                'id_waktu_sidang' => $request->id_waktu_sidang,
                'status' => 'dijadwalkan',
            ]
        );

        // ================================
        // 📲 Kirim WhatsApp Notifikasi
        // ================================
        $mahasiswa = Mahasiswa::with('prodi')->find($request->id_mahasiswa);
        $namaMahasiswa = $mahasiswa->nama_mahasiswa;
        $nim = $mahasiswa->nim;
        $prodi = $mahasiswa->prodi->nama_prodi ?? '-';
        $noMahasiswa = $mahasiswa->no_telepon;

        $tanggal = Carbon::parse($request->tanggal_sidang)
            ->locale('id')
            ->translatedFormat('l, d F Y');
        $jam = $slot->jam_mulai . ' - ' . $slot->jam_selesai;

        if (filled($mahasiswa->nim)) {
            PerpusWebhookService::send(
                $mahasiswa->nim,
                'Jadwal sidang ditetapkan',
                "Sidang TA Anda dijadwalkan {$tanggal}, pukul {$jam} WIB, di {$ruang->nama_ruang}.",
                'sidang.scheduled',
                route('mahasiswa.bimbingan-ta.index'),
                [
                    'sidang_id' => $sidang->id_sidang,
                    'tanggal_sidang' => $request->tanggal_sidang,
                    'jam' => $jam,
                    'ruang' => $ruang->nama_ruang,
                    'recipient_role' => 'mahasiswa',
                ]
            );
        }

        // Notif ke Mahasiswa
        if ($noMahasiswa) {
            $pesanMhs = "🗓️ *Jadwal Ujian Tugas Akhir*\n\n" .
                "Halo *{$namaMahasiswa}*,\n" .
                "Jadwal Ujian Tugas Akhir kamu telah ditetapkan:\n\n" .
                "📅 Tanggal: *{$tanggal}*\n" .
                "⏰ Jam: *{$jam} WIB*\n" .
                "🏢 Ruang: *{$ruang->nama_ruang}*\n\n" .
                "Silakan hadir tepat waktu dan persiapkan diri dengan baik. Semangat!";
            WhatsappService::kirim($noMahasiswa, $pesanMhs);
        }

        // Notif ke Dosen
        $daftarDosen = [
            'Ketua Sidang' => $request->id_dosen_ketua,
            'Dosen Penguji' => $request->id_dosen_penguji,
            'Dosen Pembimbing' => $request->id_dosen_pembimbing,
        ];

        $sentToEmails = [];
        foreach ($daftarDosen as $peran => $id_dosen) {
            $dosen = Dosen::find($id_dosen);
            if ($dosen && filled($dosen->email) && ! in_array($dosen->email, $sentToEmails, true)) {
                $sentToEmails[] = $dosen->email;
                PerpusWebhookService::send(
                    $dosen->email,
                    'Penugasan sidang TA',
                    "Anda ditugaskan sebagai {$peran} pada sidang TA {$namaMahasiswa}, {$tanggal} pukul {$jam} WIB di {$ruang->nama_ruang}.",
                    'sidang.scheduled',
                    route('login'),
                    [
                        'sidang_id' => $sidang->id_sidang,
                        'tanggal_sidang' => $request->tanggal_sidang,
                        'jam' => $jam,
                        'ruang' => $ruang->nama_ruang,
                        'recipient_role' => 'dosen',
                        'sidang_role' => $peran,
                    ]
                );
            }

            if ($dosen && $dosen->no_telepon) {
                $pesanDosen =
                    "👨‍⚖️ *Penugasan Ujian Tugas Akhir*\n\n" .
                    "Yth. Bapak/Ibu {$dosen->nama},\n" .
                    "Anda ditunjuk sebagai *{$peran}* dalam sidang TA mahasiswa berikut:\n\n" .
                    "👤 Nama: *{$namaMahasiswa}*\n" .
                    "🆔 NIM: *{$nim}*\n" .
                    "🏫 Prodi: *{$prodi}*\n" .
                    "📅 Tanggal: *{$tanggal}*\n" .
                    "⏰ Jam: *{$jam} WIB*\n" .
                    "🏢 Ruang: *{$ruang->nama_ruang}*\n\n" .
                    "Silakan login ke sistem untuk informasi lebih lanjut.";
                WhatsappService::kirim($dosen->no_telepon, $pesanDosen);
            }
        }

        return redirect()->back()->with('success', '✅ Sidang berhasil dijadwalkan.');
    }

    // 🔹 SHOW: Detail sidang by mahasiswa
    public function show($id)
    {
        $sidang = Sidang::with(['mahasiswa', 'pembimbing', 'ketua', 'penguji', 'ruang', 'waktu'])
            ->where('id_mahasiswa', $id)
            ->firstOrFail();
        return response()->json($sidang);
    }

    // 🔹 CRUD Ruang Sidang
    public function storeRuang(Request $request)
    {
        $request->validate(['nama_ruang' => 'required|string|max:255']);
        RuangSidang::create(['nama_ruang' => $request->nama_ruang]);
        return back()->with('success', 'Ruang sidang berhasil ditambahkan');
    }
    public function updateRuang(Request $request, $id)
    {
        $request->validate(['nama_ruang' => 'required|string|max:255']);

        $ruang = RuangSidang::findOrFail($id);
        $ruang->update(['nama_ruang' => $request->nama_ruang]);

        return back()->with('success', 'Ruang sidang berhasil diperbarui');
    }
    public function deleteRuang($id)
    {
        RuangSidang::findOrFail($id)->delete();
        return back()->with('success', 'Ruang sidang berhasil dihapus');
    }

    // 🔹 CRUD Slot Waktu
    public function storeWaktu(Request $request)
    {
        $request->validate([
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai'
        ]);
        SlotWaktuSidang::create($request->only('jam_mulai', 'jam_selesai'));
        return back()->with('success', 'Slot waktu sidang berhasil ditambahkan');
    }

    public function updateWaktu(Request $request, $id)
    {
        $request->validate([
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai'
        ]);

        $waktu = SlotWaktuSidang::findOrFail($id);
        $waktu->update($request->only('jam_mulai', 'jam_selesai'));

        return back()->with('success', 'Slot waktu sidang berhasil diperbarui');
    }
    public function deleteWaktu($id)
    {
        SlotWaktuSidang::findOrFail($id)->delete();
        return back()->with('success', 'Slot waktu sidang berhasil dihapus');
    }
}
