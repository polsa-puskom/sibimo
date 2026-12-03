@extends('layout.mahasiswa.riwayat-pkl-mahasiswa')
@section('content')

    <!-- Konten Utama -->
    <div class="main-content" id="mainContent">
        @php
            use App\Models\PengajuanPKL;
            use App\Models\PengajuanTA;
            use App\Models\BimbinganPkl;
            use App\Models\BimbinganTA;
            use App\Models\KontrolBimbingan;
            use App\Models\PenilaianSidang;
            use Illuminate\Support\Carbon;

            $tahun = auth()->user()->mahasiswa->tahun_masuk;
            $idProdi = auth()->user()->mahasiswa->id_prodi;

            // Cek status kontrol untuk PKL
            $kontrolPkl = KontrolBimbingan::where('jenis_bimbingan', 'pkl')
                ->where('id_prodi', $idProdi)
                ->where('tahun_masuk', $tahun)
                ->first();

            $aksesPeriodePkl =
                $kontrolPkl &&
                $kontrolPkl->status_akses &&
                Carbon::now()->between($kontrolPkl->tanggal_mulai, $kontrolPkl->tanggal_selesai);

            // Cek status kontrol untuk TA
            $kontrolTa = KontrolBimbingan::where('jenis_bimbingan', 'ta')
                ->where('id_prodi', $idProdi)
                ->where('tahun_masuk', $tahun)
                ->first();

            $aksesPeriodeTa =
                $kontrolTa &&
                $kontrolTa->status_akses &&
                Carbon::now()->between($kontrolTa->tanggal_mulai, $kontrolTa->tanggal_selesai);

            // Ambil pengajuan terbaru (apapun statusnya)
            $pengajuan = PengajuanPKL::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->latest()
                ->first();

            // Ambil pengajuan terbaru (apapun statusnya)
            $pengajuanTA = PengajuanTA::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->latest()
                ->first();

            // Ambil pengajuan yang sudah disetujui saja (untuk sidebar bimbingan PKL)
            $pengajuanApproved = PengajuanPKL::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->where('status', 'approved')
                ->latest()
                ->first();

            // Ambil pengajuan yang sudah disetujui saja (untuk sidebar bimbingan TA)
            $pengajuanTAApproved = PengajuanTA::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->where('status', 'approved')
                ->latest()
                ->first();

            // Sidebar hanya muncul jika akses_bimbingan TIDAK NULL
            $aksesBimbingan = $pengajuanApproved && $pengajuanApproved->akses_bimbingan !== null && $aksesPeriodePkl;

            // Sidebar hanya muncul jika akses_bimbingan TIDAK NULL
            $aksesBimbinganTA =
                $pengajuanTAApproved && $pengajuanTAApproved->akses_bimbingan !== null && $aksesPeriodeTa;

            $bimbingan = BimbinganPkl::where('id_mahasiswa', auth()->user()->id_mahasiswa)->first();

            $bimbinganTA = BimbinganTA::where('id_mahasiswa', auth()->user()->id_mahasiswa)->first();

            $penilaianRevisi = PenilaianSidang::whereHas('sidang', function ($q) {
                $q->where('id_mahasiswa', auth()->user()->id_mahasiswa);
            })
                ->where('revisi', true)
                ->first();
        @endphp
        <div class="dashboard-header mb-30">
            <h2>Riwayat Bimbingan PKL</h2>
            <p class="text-muted">Riwayat aktivitas bimbingan kamu.</p>
        </div>

        @if ($riwayat->isEmpty())
            <div class="dashboard-card-status fade-in">
                <div class="card-body status-card">
                    <div class="status-content">
                        <div class="status-icon status-default mb-3">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <p class="text-muted">Belum ada riwayat bimbingan.</p>
                    </div>
                </div>
            </div>
        @else
            <div class="dashboard-card-status fade-in">

                <div class="card-body">
                    @php
                        $bimbinganTerakhir = $pengajuan ? $pengajuan->bimbinganPkl()->latest()->first() : null;
                    @endphp

                    @if ($bimbinganTerakhir && $bimbinganTerakhir->status_fb === 'setujui')
                        <div class="text-end mb-3">
                            <a href="{{ route('mahasiswa.bimbingan-pkl.cetak') }}" target="_blank"
                                class="btn btn-primary-custom">
                                <i class="bi bi-printer me-1"></i> Cetak Riwayat Bimbingan
                            </a>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 15%;">Tanggal</th>
                                    <th>Materi</th>
                                    <th>Balasan</th>
                                    <th style="width: 15%;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riwayat as $i => $item)
                                    <tr>
                                        <td class="text-center">{{ $i + 1 }}</td>
                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d M Y') }}</td>
                                        <td>{{ $item->materi }}</td>
                                        <td>
                                            {{ $item->balasan ?? '-' }}
                                            @if ($item->file_balasan && $item->dosen)
                                                <br>
                                                <a href="{{ asset('storage/bimbingan/dospem/' . $item->dosen->id_dosen . '/' . $item->file_balasan) }}" target="_blank">Unduh file</a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($item->status == 'acc')
                                                <span class="status-badge approved">Acc</span>
                                            @elseif($item->status == 'revisi')
                                                <span class="status-badge rejected">Revisi</span>
                                            @else
                                                <span class="status-badge not-submitted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
